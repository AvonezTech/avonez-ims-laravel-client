<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\ApiHelpers\Pricing;

use AvonezImsClient\AvonezImsClient\ApiHelpers\ApiHelper;
use AvonezImsClient\AvonezImsClient\Data\Pricing\Charge;
use AvonezImsClient\AvonezImsClient\Support\DeleteResult;
use AvonezImsClient\AvonezImsClient\Support\Paginated;
use AvonezImsClient\AvonezImsClient\Support\Query;
use DateTimeInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\LazyCollection;

/**
 * Charges: money the business keeps.
 *
 * That is the whole difference between a charge and a tax — a tax is handed
 * over to the government, a charge is revenue. `applies_to` says whether it is
 * made on sales, on purchases, or on both.
 *
 * `rates` and `attachments` work exactly as a tax's do.
 *
 * Filters this endpoint understands:
 *
 * - `is_active` — Only active.
 * - `code` — Exact match on the code.
 */
final class ChargeApiHelper extends ApiHelper
{
    private const string PATH = 'charges';

    /**
     * One page of records.
     *
     * @param  array<string, mixed>|Query  $query
     * @return Paginated<Charge>
     */
    public function list(array|Query $query = []): Paginated
    {
        return $this->page(self::PATH, $query, Charge::from(...));
    }

    /**
     * Every record in one answer. Right for a reference list; for
     * anything that grows, use `lazy()`.
     *
     * @param  array<string, mixed>|Query  $query
     * @return Collection<int, Charge>
     */
    public function all(array|Query $query = []): Collection
    {
        return $this->collectAll(self::PATH, $query, Charge::from(...));
    }

    /**
     * Every record, a page at a time, fetched only as you walk it.
     *
     * @param  array<string, mixed>|Query  $query
     * @return LazyCollection<int, Charge>
     */
    public function lazy(array|Query $query = []): LazyCollection
    {
        return $this->walk(self::PATH, $query, Charge::from(...));
    }

    /**
     * Walk every record, a page at a time, handing each to the
     * callback.
     *
     * @param  callable(Charge): mixed  $callback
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
     * @return LazyCollection<int, Charge>
     */
    public function since(DateTimeInterface|string $timestamp, array|Query $query = []): LazyCollection
    {
        return $this->lazy(Query::make($query)->updatedSince($timestamp));
    }

    /**
     * Partial match on name or code.
     *
     * @param  array<string, mixed>|Query  $query
     * @return Paginated<Charge>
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
    public function find(int|string $id, array|Query $query = []): ?Charge
    {
        return $this->one(self::PATH.'/'.$this->key($id), $query, Charge::from(...));
    }

    /**
     * Record a new one.
     *
     * @param  array<string, mixed>  $payload
     */
    public function create(array $payload): ?Charge
    {
        return $this->write('POST', self::PATH, $payload, Charge::from(...));
    }

    /**
     * Amend one. Only the fields you send are changed.
     *
     * Sending `rates` or `attachments` replaces them outright. Nothing
     * already sold is re-priced.
     *
     * @param  array<string, mixed>  $payload
     */
    public function update(int|string $id, array $payload): ?Charge
    {
        return $this->write('PUT', self::PATH.'/'.$this->key($id), $payload, Charge::from(...));
    }

    /**
     * Withdraw one.
     *
     * Soft, and documents already charged keep their charge.
     */
    public function delete(int|string $id): ?DeleteResult
    {
        return $this->remove(self::PATH.'/'.$this->key($id));
    }

    /**
     * Bring a withdrawn one back.
     */
    public function restore(int|string $id): ?Charge
    {
        return $this->write('POST', self::PATH.'/'.$this->key($id).'/restore', [], Charge::from(...));
    }
}
