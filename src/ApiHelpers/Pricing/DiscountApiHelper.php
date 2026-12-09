<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\ApiHelpers\Pricing;

use AvonezImsClient\AvonezImsClient\ApiHelpers\ApiHelper;
use AvonezImsClient\AvonezImsClient\Data\Pricing\Discount;
use AvonezImsClient\AvonezImsClient\Support\DeleteResult;
use AvonezImsClient\AvonezImsClient\Support\Paginated;
use AvonezImsClient\AvonezImsClient\Support\Query;
use DateTimeInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\LazyCollection;

/**
 * Discounts: money off.
 *
 * `application` decides how it is had: `automatic` comes off by itself,
 * `code` has to be quoted on the sale in its `discount_codes`.
 *
 * For a percentage discount send `value_type: percent` and `percent_value`. For
 * a fixed one send `value_type: amount` and a `rules` entry per currency.
 *
 * `attachments` works as a tax's does. `customer_ids` narrows it to particular
 * customers; leave it off for one anybody may have.
 *
 * Filters this endpoint understands:
 *
 * - `application` — `automatic` or `code`.
 * - `code` — The code a sale would quote.
 * - `is_active` — Only active.
 * - `is_exclusive` — Only those that allow no other discount alongside them.
 */
final class DiscountApiHelper extends ApiHelper
{
    private const string PATH = 'discounts';

    /**
     * One page of records.
     *
     * @param  array<string, mixed>|Query  $query
     * @return Paginated<Discount>
     */
    public function list(array|Query $query = []): Paginated
    {
        return $this->page(self::PATH, $query, Discount::from(...));
    }

    /**
     * Every record in one answer. Right for a reference list; for
     * anything that grows, use `lazy()`.
     *
     * @param  array<string, mixed>|Query  $query
     * @return Collection<int, Discount>
     */
    public function all(array|Query $query = []): Collection
    {
        return $this->collectAll(self::PATH, $query, Discount::from(...));
    }

    /**
     * Every record, a page at a time, fetched only as you walk it.
     *
     * @param  array<string, mixed>|Query  $query
     * @return LazyCollection<int, Discount>
     */
    public function lazy(array|Query $query = []): LazyCollection
    {
        return $this->walk(self::PATH, $query, Discount::from(...));
    }

    /**
     * Walk every record, a page at a time, handing each to the
     * callback.
     *
     * @param  callable(Discount): mixed  $callback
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
     * @return LazyCollection<int, Discount>
     */
    public function since(DateTimeInterface|string $timestamp, array|Query $query = []): LazyCollection
    {
        return $this->lazy(Query::make($query)->updatedSince($timestamp));
    }

    /**
     * Partial match on name or code.
     *
     * @param  array<string, mixed>|Query  $query
     * @return Paginated<Discount>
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
    public function find(int|string $id, array|Query $query = []): ?Discount
    {
        return $this->one(self::PATH.'/'.$this->key($id), $query, Discount::from(...));
    }

    /**
     * Record a new one.
     *
     * @param  array<string, mixed>  $payload
     */
    public function create(array $payload): ?Discount
    {
        return $this->write('POST', self::PATH, $payload, Discount::from(...));
    }

    /**
     * Amend one. Only the fields you send are changed.
     *
     * Sending `rules`, `attachments` or `customer_ids` replaces them
     * outright. Nothing already sold is re-priced.
     *
     * @param  array<string, mixed>  $payload
     */
    public function update(int|string $id, array $payload): ?Discount
    {
        return $this->write('PUT', self::PATH.'/'.$this->key($id), $payload, Discount::from(...));
    }

    /**
     * Withdraw one.
     *
     * Soft. Sales that already had it keep it, and its redemptions
     * still count in the reports.
     */
    public function delete(int|string $id): ?DeleteResult
    {
        return $this->remove(self::PATH.'/'.$this->key($id));
    }

    /**
     * Bring a withdrawn one back.
     */
    public function restore(int|string $id): ?Discount
    {
        return $this->write('POST', self::PATH.'/'.$this->key($id).'/restore', [], Discount::from(...));
    }

    /**
     * The discount a customer just quoted a code for.
     *
     * @param  array<string, mixed>|Query  $query
     */
    public function findByCode(string $code, array|Query $query = []): ?Discount
    {
        return $this->list(Query::make($query)->filter('code', $code)->perPage(1))->first();
    }
}
