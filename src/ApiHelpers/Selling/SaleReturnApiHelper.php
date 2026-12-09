<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\ApiHelpers\Selling;

use AvonezImsClient\AvonezImsClient\ApiHelpers\ApiHelper;
use AvonezImsClient\AvonezImsClient\Data\Selling\SaleReturn;
use AvonezImsClient\AvonezImsClient\Support\Paginated;
use AvonezImsClient\AvonezImsClient\Support\Query;
use DateTimeInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\LazyCollection;

/**
 * Sale returns, read across every sale.
 *
 * A return is recorded against the sale it came off — use
 * `AvonezImsClient::sales()->recordReturn()` for that. This is for reading
 * them: what came back over a span, from one customer, or off one sale.
 *
 * Returning is not voiding. The sale stands, and both documents read on the
 * record.
 */
final class SaleReturnApiHelper extends ApiHelper
{
    private const string PATH = 'sale-returns';

    /**
     * One page of returns.
     *
     * Filters: `sale_id`, `customer_id`, `currency`. Narrow by date with
     * `from()` and `until()`. Relations to `include()`: `saleReturnItems`,
     * `customer`, `sale`, `payments`.
     *
     * @param  array<string, mixed>|Query  $query
     * @return Paginated<SaleReturn>
     */
    public function list(array|Query $query = []): Paginated
    {
        return $this->page(self::PATH, $query, SaleReturn::from(...));
    }

    /**
     * Every return in one answer.
     *
     * @param  array<string, mixed>|Query  $query
     * @return Collection<int, SaleReturn>
     */
    public function all(array|Query $query = []): Collection
    {
        return $this->collectAll(self::PATH, $query, SaleReturn::from(...));
    }

    /**
     * Every return, a page at a time, fetched only as you walk it.
     *
     * @param  array<string, mixed>|Query  $query
     * @return LazyCollection<int, SaleReturn>
     */
    public function lazy(array|Query $query = []): LazyCollection
    {
        return $this->walk(self::PATH, $query, SaleReturn::from(...));
    }

    /**
     * Walk every return, handing each to the callback.
     *
     * @param  callable(SaleReturn): mixed  $callback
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
    public function find(int|string $id, array|Query $query = []): ?SaleReturn
    {
        return $this->one(self::PATH.'/'.$this->key($id), $query, SaleReturn::from(...));
    }

    /**
     * What has come back off one sale.
     *
     * @param  array<string, mixed>|Query  $query
     * @return Collection<int, SaleReturn>
     */
    public function forSale(int|string $saleId, array|Query $query = []): Collection
    {
        return $this->all(Query::make($query)->filter('sale_id', $saleId));
    }

    /**
     * What one customer has brought back.
     *
     * @param  array<string, mixed>|Query  $query
     * @return Paginated<SaleReturn>
     */
    public function forCustomer(int|string $customerId, array|Query $query = []): Paginated
    {
        return $this->list(Query::make($query)->filter('customer_id', $customerId));
    }

    /**
     * The returns of one span of days.
     *
     * @param  array<string, mixed>|Query  $query
     * @return Paginated<SaleReturn>
     */
    public function between(
        DateTimeInterface|string $from,
        DateTimeInterface|string $until,
        array|Query $query = [],
    ): Paginated {
        return $this->list(Query::make($query)->from($from)->until($until));
    }
}
