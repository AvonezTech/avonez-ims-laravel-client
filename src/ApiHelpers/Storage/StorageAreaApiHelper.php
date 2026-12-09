<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\ApiHelpers\Storage;

use AvonezImsClient\AvonezImsClient\ApiHelpers\ApiHelper;
use AvonezImsClient\AvonezImsClient\Data\Storage\StorageArea;
use AvonezImsClient\AvonezImsClient\Support\DeleteResult;
use AvonezImsClient\AvonezImsClient\Support\Paginated;
use AvonezImsClient\AvonezImsClient\Support\Query;
use DateTimeInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\LazyCollection;

/**
 * Storage areas: a store room, a cold room, a shop floor.
 *
 * An area belongs to a branch and holds the shelves a batch actually sits on.
 * How many a business may have is a limit on its plan, so creating one is
 * refused once it has as many as it has bought.
 *
 * Filters this endpoint understands:
 *
 * - `is_active` — Only active.
 * - `code` — Exact match on the code.
 *
 * Relations you may `include()`: `locations`.
 */
final class StorageAreaApiHelper extends ApiHelper
{
    private const string PATH = 'storage-areas';

    /**
     * One page of records.
     *
     * @param  array<string, mixed>|Query  $query
     * @return Paginated<StorageArea>
     */
    public function list(array|Query $query = []): Paginated
    {
        return $this->page(self::PATH, $query, StorageArea::from(...));
    }

    /**
     * Every record in one answer. Right for a reference list; for
     * anything that grows, use `lazy()`.
     *
     * @param  array<string, mixed>|Query  $query
     * @return Collection<int, StorageArea>
     */
    public function all(array|Query $query = []): Collection
    {
        return $this->collectAll(self::PATH, $query, StorageArea::from(...));
    }

    /**
     * Every record, a page at a time, fetched only as you walk it.
     *
     * @param  array<string, mixed>|Query  $query
     * @return LazyCollection<int, StorageArea>
     */
    public function lazy(array|Query $query = []): LazyCollection
    {
        return $this->walk(self::PATH, $query, StorageArea::from(...));
    }

    /**
     * Walk every record, a page at a time, handing each to the
     * callback.
     *
     * @param  callable(StorageArea): mixed  $callback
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
     * @return LazyCollection<int, StorageArea>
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
    public function find(int|string $id, array|Query $query = []): ?StorageArea
    {
        return $this->one(self::PATH.'/'.$this->key($id), $query, StorageArea::from(...));
    }

    /**
     * One record by the id your own system knows it by, which IMS
     * addresses as `ext:` and your id.
     *
     * @param  array<string, mixed>|Query  $query
     */
    public function findByExternalId(string $externalId, array|Query $query = []): ?StorageArea
    {
        return $this->one(self::PATH.'/'.$this->externalKey($externalId), $query, StorageArea::from(...));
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
    public function create(array $payload): ?StorageArea
    {
        return $this->write('POST', self::PATH, $payload, StorageArea::from(...));
    }

    /**
     * Amend one. Only the fields you send are changed.
     *
     * @param  array<string, mixed>  $payload
     */
    public function update(int|string $id, array $payload): ?StorageArea
    {
        return $this->write('PUT', self::PATH.'/'.$this->key($id), $payload, StorageArea::from(...));
    }

    /**
     * Withdraw one.
     *
     * Soft: the row stays, so history pointing at it still reads, and
     * `restore()` brings it back.
     */
    public function delete(int|string $id): ?DeleteResult
    {
        return $this->remove(self::PATH.'/'.$this->key($id));
    }

    /**
     * Bring a withdrawn one back.
     */
    public function restore(int|string $id): ?StorageArea
    {
        return $this->write('POST', self::PATH.'/'.$this->key($id).'/restore', [], StorageArea::from(...));
    }
}
