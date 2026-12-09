<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\ApiHelpers\Transfers;

use AvonezImsClient\AvonezImsClient\ApiHelpers\ApiHelper;
use AvonezImsClient\AvonezImsClient\Data\Transfers\InventoryTransfer;
use AvonezImsClient\AvonezImsClient\Enums\TransferStatus;
use AvonezImsClient\AvonezImsClient\Support\DeleteResult;
use AvonezImsClient\AvonezImsClient\Support\Paginated;
use AvonezImsClient\AvonezImsClient\Support\Query;
use Illuminate\Support\Collection;
use Illuminate\Support\LazyCollection;

/**
 * Moving stock between branches.
 *
 * A transfer has two legs, and the point of the two is that the stock is
 * accounted for at exactly one place at every moment:
 *
 * - `dispatch()` takes each line out of the batch it names at the source
 *   branch.
 * - `receive()` opens a fresh batch at the destination branch — carrying the
 *   source batch's supplier, cost and expiry — and takes the same quantity
 *   in.
 *
 * Between them the stock is at neither branch, which is deliberate: nothing
 * should be able to sell what is on a lorry.
 *
 * A transfer is built as a draft, which is the only state its lines can be
 * changed in. Dispatching is refused unless every source batch still holds
 * what its line says to move — something else may have sold it in the
 * meantime. Cancelling a draft simply closes it; cancelling a dispatched
 * transfer puts the stock back into the batches it left, so a transfer called
 * off mid-journey never loses what it was carrying. A received transfer is
 * history and cannot be cancelled.
 *
 * ```php
 * $transfers = AvonezImsClient::transfers();
 *
 * $transfer = $transfers->create(
 *     sourceBranchId: 2,
 *     destinationBranchId: 3,
 *     items: [['source_inventory_id' => 318, 'quantity' => 12]],
 *     note: 'Weekly top-up for the new shop.',
 * );
 *
 * $transfers->dispatch($transfer->id);   // leaves the source branch
 * $transfers->receive($transfer->id);    // arrives at the destination
 * ```
 *
 * A transfer belongs to two branches at once, so a branch in scope narrows
 * the list to the transfers that branch is either end of, rather than owning
 * them.
 */
final class TransferApiHelper extends ApiHelper
{
    private const string PATH = 'transfers';

    /**
     * One page of transfers.
     *
     * With a branch in scope, the transfers that branch is sending or
     * receiving. With none, every transfer in the business.
     *
     * Filters: `status`, `source_branch_id`, `destination_branch_id`.
     * Relations to `include()`: `items`, `sourceBranch`,
     * `destinationBranch`.
     *
     * @param  array<string, mixed>|Query  $query
     * @return Paginated<InventoryTransfer>
     */
    public function list(array|Query $query = []): Paginated
    {
        return $this->page(self::PATH, $query, InventoryTransfer::from(...));
    }

    /**
     * Every transfer in one answer.
     *
     * @param  array<string, mixed>|Query  $query
     * @return Collection<int, InventoryTransfer>
     */
    public function all(array|Query $query = []): Collection
    {
        return $this->collectAll(self::PATH, $query, InventoryTransfer::from(...));
    }

    /**
     * Every transfer, a page at a time, fetched only as you walk it.
     *
     * @param  array<string, mixed>|Query  $query
     * @return LazyCollection<int, InventoryTransfer>
     */
    public function lazy(array|Query $query = []): LazyCollection
    {
        return $this->walk(self::PATH, $query, InventoryTransfer::from(...));
    }

    /**
     * Walk every transfer, handing each to the callback.
     *
     * @param  callable(InventoryTransfer): mixed  $callback
     * @param  array<string, mixed>|Query  $query
     */
    public function each(callable $callback, array|Query $query = []): void
    {
        $this->lazy($query)->each($callback);
    }

    /**
     * One transfer by its id.
     *
     * @param  array<string, mixed>|Query  $query
     */
    public function find(int|string $id, array|Query $query = []): ?InventoryTransfer
    {
        return $this->one(self::PATH.'/'.$this->key($id), $query, InventoryTransfer::from(...));
    }

    /**
     * One transfer with its lines and both branches on it.
     */
    public function findWithEverything(int|string $id): ?InventoryTransfer
    {
        return $this->find($id, Query::make()->include('items', 'sourceBranch', 'destinationBranch'));
    }

    /**
     * The transfers at one status.
     *
     * @param  array<string, mixed>|Query  $query
     * @return Paginated<InventoryTransfer>
     */
    public function withStatus(TransferStatus|string $status, array|Query $query = []): Paginated
    {
        return $this->list(Query::make($query)->filter('status', $status));
    }

    /**
     * The transfers still being built, which are the only ones that can be
     * changed.
     *
     * @param  array<string, mixed>|Query  $query
     * @return Paginated<InventoryTransfer>
     */
    public function drafts(array|Query $query = []): Paginated
    {
        return $this->withStatus(TransferStatus::Draft, $query);
    }

    /**
     * The stock currently on a lorry: out of one branch and not yet into the
     * other.
     *
     * @param  array<string, mixed>|Query  $query
     * @return Paginated<InventoryTransfer>
     */
    public function inTransit(array|Query $query = []): Paginated
    {
        return $this->withStatus(TransferStatus::Dispatched, $query);
    }

    // -----------------------------------------------------------------
    // Writing
    // -----------------------------------------------------------------

    /**
     * Start a transfer, as a draft. Nothing moves yet.
     *
     * A line names the batch it is taking from, with `source_inventory_id` —
     * which batch is leaving is not a thing to guess at for a transfer,
     * because the cost and the expiry travel with it. The product, the
     * variant and the unit are taken from that batch rather than asked for
     * again.
     *
     * @param  list<array<string, mixed>>  $items  One entry per line, each with `source_inventory_id` and `quantity`.
     */
    public function create(
        int|string $sourceBranchId,
        int|string $destinationBranchId,
        array $items,
        ?string $note = null,
    ): ?InventoryTransfer {
        $payload = [
            'source_branch_id' => $sourceBranchId,
            'destination_branch_id' => $destinationBranchId,
            'items' => $items,
        ];

        if ($note !== null) {
            $payload['note'] = $note;
        }

        return $this->write('POST', self::PATH, $payload, InventoryTransfer::from(...));
    }

    /**
     * Amend a transfer. Only a draft can be amended, and sending `items`
     * replaces the lines.
     *
     * @param  array<string, mixed>  $payload
     */
    public function update(int|string $id, array $payload): ?InventoryTransfer
    {
        return $this->write('PUT', self::PATH.'/'.$this->key($id), $payload, InventoryTransfer::from(...));
    }

    /**
     * Delete a transfer. Only a draft — once stock has moved the transfer is
     * the record of that movement, so `cancel()` it instead.
     */
    public function delete(int|string $id): ?DeleteResult
    {
        return $this->remove(self::PATH.'/'.$this->key($id));
    }

    /**
     * Send it: take every line out of its source batch and mark the transfer
     * dispatched.
     *
     * Refused unless it is still a draft with lines, and unless every source
     * batch still holds what its line says to move.
     */
    public function dispatch(int|string $id): ?InventoryTransfer
    {
        return $this->write(
            'POST',
            self::PATH.'/'.$this->key($id).'/dispatch',
            [],
            InventoryTransfer::from(...),
        );
    }

    /**
     * Receive it: open a batch at the destination for every line and take its
     * quantity in.
     *
     * The new batch carries the source batch's supplier, cost and expiry, so
     * first-expired-first-out still works on the stock when it is sold at the
     * other end. Refused unless the transfer is in transit.
     */
    public function receive(int|string $id): ?InventoryTransfer
    {
        return $this->write(
            'POST',
            self::PATH.'/'.$this->key($id).'/receive',
            [],
            InventoryTransfer::from(...),
        );
    }

    /**
     * Call it off.
     *
     * A draft simply becomes cancelled. A dispatched transfer also puts the
     * stock it was carrying back into the source batches it left. A received
     * transfer is history and cannot be cancelled — send the stock back as
     * another transfer.
     */
    public function cancel(int|string $id): ?InventoryTransfer
    {
        return $this->write(
            'POST',
            self::PATH.'/'.$this->key($id).'/cancel',
            [],
            InventoryTransfer::from(...),
        );
    }
}
