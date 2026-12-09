<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\ApiHelpers\Storage;

use AvonezImsClient\AvonezImsClient\ApiHelpers\ApiHelper;
use AvonezImsClient\AvonezImsClient\Data\Storage\InventoryLocation;
use AvonezImsClient\AvonezImsClient\Support\DeleteResult;
use AvonezImsClient\AvonezImsClient\Support\Paginated;
use AvonezImsClient\AvonezImsClient\Support\Query;
use DateTimeInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\LazyCollection;

/**
 * Shelves: the places inside a storage area a batch sits.
 *
 * A batch with no shelf is unallocated, which is an honest state rather than
 * an error — stock arrives before anybody puts it away, and it can be put away
 * later with the inventory helper's `relocate()`.
 *
 * Filters this endpoint understands:
 *
 * - `storage_area_id` — Only one area's shelves.
 * - `is_active` — Only active.
 *
 * Relations you may `include()`: `storageArea`.
 */
final class InventoryLocationApiHelper extends ApiHelper
{
    private const string PATH = 'inventory-locations';

    /**
     * One page of records.
     *
     * @param  array<string, mixed>|Query  $query
     * @return Paginated<InventoryLocation>
     */
    public function list(array|Query $query = []): Paginated
    {
        return $this->page(self::PATH, $query, InventoryLocation::from(...));
    }

    /**
     * Every record in one answer. Right for a reference list; for
     * anything that grows, use `lazy()`.
     *
     * @param  array<string, mixed>|Query  $query
     * @return Collection<int, InventoryLocation>
     */
    public function all(array|Query $query = []): Collection
    {
        return $this->collectAll(self::PATH, $query, InventoryLocation::from(...));
    }

    /**
     * Every record, a page at a time, fetched only as you walk it.
     *
     * @param  array<string, mixed>|Query  $query
     * @return LazyCollection<int, InventoryLocation>
     */
    public function lazy(array|Query $query = []): LazyCollection
    {
        return $this->walk(self::PATH, $query, InventoryLocation::from(...));
    }

    /**
     * Walk every record, a page at a time, handing each to the
     * callback.
     *
     * @param  callable(InventoryLocation): mixed  $callback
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
     * @return LazyCollection<int, InventoryLocation>
     */
    public function since(DateTimeInterface|string $timestamp, array|Query $query = []): LazyCollection
    {
        return $this->lazy(Query::make($query)->updatedSince($timestamp));
    }

    /**
     * One record by its IMS id.
     *
     * @param  array<string, mixed>|Query  $query
     */
    public function find(int|string $id, array|Query $query = []): ?InventoryLocation
    {
        return $this->one(self::PATH.'/'.$this->key($id), $query, InventoryLocation::from(...));
    }

    /**
     * One record by the id your own system knows it by, which IMS
     * addresses as `ext:` and your id.
     *
     * @param  array<string, mixed>|Query  $query
     */
    public function findByExternalId(string $externalId, array|Query $query = []): ?InventoryLocation
    {
        return $this->one(self::PATH.'/'.$this->externalKey($externalId), $query, InventoryLocation::from(...));
    }

    /**
     * Record a new one.
     *
     * Sending an `external_id` this business already has amends that
     * record instead of creating a second one, and IMS answers 200
     * rather than 201 — so a sync can be run twice without making
     * duplicates.
     *
     * @param  array<string, mixed>  $payload
     */
    public function create(array $payload): ?InventoryLocation
    {
        return $this->write('POST', self::PATH, $payload, InventoryLocation::from(...));
    }

    /**
     * Amend one. Only the fields you send are changed.
     *
     * @param  array<string, mixed>  $payload
     */
    public function update(int|string $id, array $payload): ?InventoryLocation
    {
        return $this->write('PUT', self::PATH.'/'.$this->key($id), $payload, InventoryLocation::from(...));
    }

    /**
     * Withdraw one.
     *
     * Soft. Batches already on it are not moved: they become
     * unallocated, which is the same state as stock nobody has put
     * away yet.
     */
    public function delete(int|string $id): ?DeleteResult
    {
        return $this->remove(self::PATH.'/'.$this->key($id));
    }

    /**
     * Bring a withdrawn one back.
     */
    public function restore(int|string $id): ?InventoryLocation
    {
        return $this->write('POST', self::PATH.'/'.$this->key($id).'/restore', [], InventoryLocation::from(...));
    }

    /**
     * Every shelf in one storage area.
     *
     * @param  array<string, mixed>|Query  $query
     * @return Collection<int, InventoryLocation>
     */
    public function inArea(int|string $storageAreaId, array|Query $query = []): Collection
    {
        return $this->all(Query::make($query)->filter('storage_area_id', $storageAreaId));
    }
}
