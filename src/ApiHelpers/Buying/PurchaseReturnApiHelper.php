<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\ApiHelpers\Buying;

use AvonezImsClient\AvonezImsClient\ApiHelpers\ApiHelper;
use AvonezImsClient\AvonezImsClient\Data\Buying\PurchaseReturn;
use AvonezImsClient\AvonezImsClient\Support\Paginated;
use AvonezImsClient\AvonezImsClient\Support\Query;
use DateTimeInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\LazyCollection;

/**
 * Purchase returns, read across every purchase.
 *
 * A return is recorded against the purchase it came off — use
 * `AvonezImsClient::purchases()->recordReturn()` for that. This is for
 * reading them: what went back over a span, to one supplier, or off one
 * purchase.
 *
 * Returning is not voiding. The purchase stands, and both documents read on
 * the record.
 */
final class PurchaseReturnApiHelper extends ApiHelper
{
    private const string PATH = 'purchase-returns';

    /**
     * One page of returns.
     *
     * Filters: `purchase_id`, `supplier_id`, `currency`. Narrow by date with
     * `from()` and `until()`. Relations to `include()`: `purchaseReturnItems`,
     * `supplier`, `purchase`, `payments`.
     *
     * @param  array<string, mixed>|Query  $query
     * @return Paginated<PurchaseReturn>
     */
    public function list(array|Query $query = []): Paginated
    {
        return $this->page(self::PATH, $query, PurchaseReturn::from(...));
    }

    /**
     * Every return in one answer.
     *
     * @param  array<string, mixed>|Query  $query
     * @return Collection<int, PurchaseReturn>
     */
    public function all(array|Query $query = []): Collection
    {
        return $this->collectAll(self::PATH, $query, PurchaseReturn::from(...));
    }

    /**
     * Every return, a page at a time, fetched only as you walk it.
     *
     * @param  array<string, mixed>|Query  $query
     * @return LazyCollection<int, PurchaseReturn>
     */
    public function lazy(array|Query $query = []): LazyCollection
    {
        return $this->walk(self::PATH, $query, PurchaseReturn::from(...));
    }

    /**
     * Walk every return, handing each to the callback.
     *
     * @param  callable(PurchaseReturn): mixed  $callback
     * @param  array<string, mixed>|Query  $query
     */
    public function each(callable $callback, array|Query $query = []): void
    {
        $this->lazy($query)->each($callback);
    }

    /**
     * One return by its id.
     *
     * @param  array<string, mixed>|Query  $query
     */
    public function find(int|string $id, array|Query $query = []): ?PurchaseReturn
    {
        return $this->one(self::PATH.'/'.$this->key($id), $query, PurchaseReturn::from(...));
    }

    /**
     * What has gone back off one purchase.
     *
     * @param  array<string, mixed>|Query  $query
     * @return Collection<int, PurchaseReturn>
     */
    public function forPurchase(int|string $purchaseId, array|Query $query = []): Collection
    {
        return $this->all(Query::make($query)->filter('purchase_id', $purchaseId));
    }

    /**
     * What has gone back to one supplier.
     *
     * @param  array<string, mixed>|Query  $query
     * @return Paginated<PurchaseReturn>
     */
    public function forSupplier(int|string $supplierId, array|Query $query = []): Paginated
    {
        return $this->list(Query::make($query)->filter('supplier_id', $supplierId));
    }

    /**
     * The returns of one span of days.
     *
     * @param  array<string, mixed>|Query  $query
     * @return Paginated<PurchaseReturn>
     */
    public function between(
        DateTimeInterface|string $from,
        DateTimeInterface|string $until,
        array|Query $query = [],
    ): Paginated {
        return $this->list(Query::make($query)->from($from)->until($until));
    }
}
