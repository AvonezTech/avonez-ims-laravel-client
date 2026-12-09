<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\ApiHelpers\Stock;

use AvonezImsClient\AvonezImsClient\ApiHelpers\ApiHelper;
use AvonezImsClient\AvonezImsClient\Data\Stock\LowStockItem;
use AvonezImsClient\AvonezImsClient\Data\Stock\StockLevel;
use AvonezImsClient\AvonezImsClient\Support\Paginated;
use AvonezImsClient\AvonezImsClient\Support\Query;
use DateTimeInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\LazyCollection;

/**
 * Stock as a business reads it: how much there is.
 *
 * The batch helper answers "which batches are there"; this answers "how much
 * is there". One row per product, and per variant where the product sells in
 * variants, because that is where the stock of such a product is kept.
 *
 * A total across batches is only honest where the batches can be added up.
 * Where a product declares a base unit, every batch is read in it. Where it
 * does not and the batches disagree, the row says so — `isMixed` true,
 * `quantity` null — rather than adding litres to pieces.
 *
 * With a branch in scope, stock is read at that branch. Without one, across
 * the whole business.
 *
 * ```php
 * // What one shop is holding.
 * $levels = AvonezImsClient::forBranch(2)->stock()->levels(
 *     Query::make()->filter('in_stock', true)
 * );
 *
 * // What to reorder, across the business.
 * foreach (AvonezImsClient::stock()->low() as $item) {
 *     $item->shortfall;   // how far below its reorder level it has fallen
 * }
 *
 * // What is about to go off.
 * $expiring = AvonezImsClient::stock()->expiringBefore('2027-01-31');
 * ```
 */
final class StockApiHelper extends ApiHelper
{
    private const string PATH = 'stock';

    /**
     * One page of stock levels.
     *
     * A pairing whose batches are all empty still reads, at nothing — pass
     * `filter[in_stock]=true` for only what there is something of.
     *
     * @param  array<string, mixed>|Query  $query
     * @return Paginated<StockLevel>
     */
    public function levels(array|Query $query = []): Paginated
    {
        return $this->page(self::PATH, $query, StockLevel::from(...));
    }

    /**
     * Every stock level, a page at a time, fetched only as you walk it.
     *
     * @param  array<string, mixed>|Query  $query
     * @return LazyCollection<int, StockLevel>
     */
    public function lazy(array|Query $query = []): LazyCollection
    {
        return $this->walk(self::PATH, $query, StockLevel::from(...));
    }

    /**
     * Every stock level in one answer.
     *
     * @param  array<string, mixed>|Query  $query
     * @return Collection<int, StockLevel>
     */
    public function all(array|Query $query = []): Collection
    {
        return $this->collectAll(self::PATH, $query, StockLevel::from(...));
    }

    /**
     * Only the pairings with a batch still holding something.
     *
     * @param  array<string, mixed>|Query  $query
     * @return Paginated<StockLevel>
     */
    public function inStock(array|Query $query = []): Paginated
    {
        return $this->levels(Query::make($query)->filter('in_stock', true));
    }

    /**
     * How much there is of one product. Pass a variant where the product
     * sells in variants, because that is where its stock is kept.
     *
     * @param  array<string, mixed>|Query  $query
     */
    public function forProduct(
        int|string $productId,
        int|string|null $productVariantId = null,
        array|Query $query = [],
    ): ?StockLevel {
        $query = Query::make($query)->filter('product_id', $productId)->perPage(1);

        if ($productVariantId !== null) {
            $query = $query->filter('product_variant_id', $productVariantId);
        }

        return $this->levels($query)->first();
    }

    /**
     * Only the pairings with a batch going off before a date.
     *
     * @param  array<string, mixed>|Query  $query
     * @return Paginated<StockLevel>
     */
    public function expiringBefore(DateTimeInterface|string $date, array|Query $query = []): Paginated
    {
        return $this->levels(Query::make($query)->filter('expiring_before', $date));
    }

    /**
     * What has fallen to its reorder level or below, out of stock first.
     *
     * Only active items of a type kept in stock are watched, and only those
     * with a reorder level — their own, or for a variant its product's. The
     * whole list is worked out in one pass, so it is never paginated.
     *
     * @param  array<string, mixed>|Query  $query
     * @return Collection<int, LowStockItem>
     */
    public function low(array|Query $query = []): Collection
    {
        return $this->collect(self::PATH.'/low', $query, LowStockItem::from(...));
    }

    /**
     * What has fallen below its reorder level, in one category.
     *
     * @param  array<string, mixed>|Query  $query
     * @return Collection<int, LowStockItem>
     */
    public function lowInCategory(int|string $categoryId, array|Query $query = []): Collection
    {
        return $this->low(Query::make($query)->filter('category_id', $categoryId));
    }

    /**
     * What has run out altogether.
     *
     * @return Collection<int, LowStockItem>
     */
    public function outOfStock(): Collection
    {
        return $this->low()
            ->filter(static fn (LowStockItem $item): bool => $item->isOutOfStock)
            ->values();
    }
}
