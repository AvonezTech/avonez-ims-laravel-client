<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\ApiHelpers\Pricing;

use AvonezImsClient\AvonezImsClient\ApiHelpers\ApiHelper;
use AvonezImsClient\AvonezImsClient\Data\Pricing\Tax;
use AvonezImsClient\AvonezImsClient\Support\DeleteResult;
use AvonezImsClient\AvonezImsClient\Support\Paginated;
use AvonezImsClient\AvonezImsClient\Support\Query;
use DateTimeInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\LazyCollection;

/**
 * Taxes: what is collected for the government and handed over as it stands.
 *
 * A tax is never counted as revenue — money the business keeps is a charge.
 * It is applied last, on the amount after discounts and charges, and taxes
 * always stack.
 *
 * `rates` is the whole of what it charges: one entry per currency, each either
 * a percentage or a fixed amount. A currency you leave out is a currency the
 * tax does not touch.
 *
 * `attachments` is where it is charged, and the distinction matters. Attached
 * to a catalogue level — a product, a variant, a brand, a category, a type or a
 * batch — it is charged on the lines it reaches; attached to the organisation
 * or a branch it is charged once on the whole bill. Something attached both
 * ways reaches the lines and leaves the bill alone, so it is never charged
 * twice.
 *
 * ```php
 * AvonezImsClient::taxes()->create([
 *     'name' => 'VAT',
 *     'order' => 1,
 *     'rates' => [
 *         ['currency' => 'USD', 'type' => AdjustmentType::Percent, 'value' => 13],
 *     ],
 *     'attachments' => [
 *         ['type' => AttachmentType::Organization, 'id' => 1],
 *     ],
 * ]);
 * ```
 *
 * Filters this endpoint understands:
 *
 * - `is_active` — Only active.
 * - `code` — Exact match on the code.
 */
final class TaxApiHelper extends ApiHelper
{
    private const string PATH = 'taxes';

    /**
     * One page of records.
     *
     * @param  array<string, mixed>|Query  $query
     * @return Paginated<Tax>
     */
    public function list(array|Query $query = []): Paginated
    {
        return $this->page(self::PATH, $query, Tax::from(...));
    }

    /**
     * Every record in one answer. Right for a reference list; for
     * anything that grows, use `lazy()`.
     *
     * @param  array<string, mixed>|Query  $query
     * @return Collection<int, Tax>
     */
    public function all(array|Query $query = []): Collection
    {
        return $this->collectAll(self::PATH, $query, Tax::from(...));
    }

    /**
     * Every record, a page at a time, fetched only as you walk it.
     *
     * @param  array<string, mixed>|Query  $query
     * @return LazyCollection<int, Tax>
     */
    public function lazy(array|Query $query = []): LazyCollection
    {
        return $this->walk(self::PATH, $query, Tax::from(...));
    }

    /**
     * Walk every record, a page at a time, handing each to the
     * callback.
     *
     * @param  callable(Tax): mixed  $callback
     * @param  array<string, mixed>|Query  $query
     */
    public function each(callable $callback, array|Query $query = []): void
    {
        $this->lazy($query)->each($callback);
    }

    /**
     * Only what has changed since then — this is how a sync is
     * built. Keep the timestamp of the last run and pass it back.
     *
     * @param  array<string, mixed>|Query  $query
     * @return LazyCollection<int, Tax>
     */
    public function since(DateTimeInterface|string $timestamp, array|Query $query = []): LazyCollection
    {
        return $this->lazy(Query::make($query)->updatedSince($timestamp));
    }

    /**
     * Partial match on name or code.
     *
     * @param  array<string, mixed>|Query  $query
     * @return Paginated<Tax>
     */
    public function search(string $term, array|Query $query = []): Paginated
    {
        return $this->list(Query::make($query)->search($term));
    }

    /**
     * One record by its IMS id.
     *
     * @param  array<string, mixed>|Query  $query
     */
    public function find(int|string $id, array|Query $query = []): ?Tax
    {
        return $this->one(self::PATH.'/'.$this->key($id), $query, Tax::from(...));
    }

    /**
     * Record a new one.
     *
     * @param  array<string, mixed>  $payload
     */
    public function create(array $payload): ?Tax
    {
        return $this->write('POST', self::PATH, $payload, Tax::from(...));
    }

    /**
     * Amend one. Only the fields you send are changed.
     *
     * Sending `rates` or `attachments` replaces them outright. A change
     * here does not re-price anything already sold: a document keeps
     * the money it was charged, which is what makes last month's
     * figures stay still.
     *
     * @param  array<string, mixed>  $payload
     */
    public function update(int|string $id, array $payload): ?Tax
    {
        return $this->write('PUT', self::PATH.'/'.$this->key($id), $payload, Tax::from(...));
    }

    /**
     * Withdraw one.
     *
     * Soft, and documents already taxed keep their tax.
     */
    public function delete(int|string $id): ?DeleteResult
    {
        return $this->remove(self::PATH.'/'.$this->key($id));
    }

    /**
     * Bring a withdrawn one back.
     */
    public function restore(int|string $id): ?Tax
    {
        return $this->write('POST', self::PATH.'/'.$this->key($id).'/restore', [], Tax::from(...));
    }
}
