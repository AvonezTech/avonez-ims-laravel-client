<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Data\StockTakes;

use AvonezImsClient\AvonezImsClient\Data\Catalogue\Product;
use AvonezImsClient\AvonezImsClient\Data\Catalogue\ProductVariant;
use AvonezImsClient\AvonezImsClient\Data\Stock\Inventory;
use AvonezImsClient\AvonezImsClient\Support\Cast;
use AvonezImsClient\AvonezImsClient\Support\Concerns\HasRawPayload;
use Carbon\CarbonImmutable;

/**
 * One batch on a stock take, and what was found in it.
 *
 * A `countedQuantity` of null is not a count of zero — it is a line nobody has
 * counted, and posting the take leaves it alone.
 *
 * Before the take is posted `expectedQuantity` is null: what the books say is
 * read off the batch itself, because it is still moving. It is written here at
 * the moment of posting, which is the figure the count was actually judged
 * against.
 */
final readonly class StockTakeLine
{
    use HasRawPayload;

    /**
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public readonly int $id,
        public readonly ?int $stockTakeId,
        public readonly ?int $inventoryId,
        public readonly ?int $productId,
        public readonly ?int $productVariantId,
        public readonly ?string $expectedQuantity,
        public readonly ?string $countedQuantity,
        public readonly ?string $difference,
        public readonly ?string $measurementUnit,
        public readonly ?string $measurementUnitSymbol,
        public readonly ?int $inventoryLogId,
        public readonly ?string $note,
        public readonly ?Inventory $inventory,
        public readonly ?Product $product,
        public readonly ?ProductVariant $productVariant,
        public readonly ?CarbonImmutable $createdAt,
        public readonly ?CarbonImmutable $updatedAt,
        public readonly array $raw = [],
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function from(array $data): self
    {
        return new self(
            id: Cast::requiredInt($data, 'id'),
            stockTakeId: Cast::int($data, 'stock_take_id'),
            inventoryId: Cast::int($data, 'inventory_id'),
            productId: Cast::int($data, 'product_id'),
            productVariantId: Cast::int($data, 'product_variant_id'),
            expectedQuantity: Cast::string($data, 'expected_quantity'),
            countedQuantity: Cast::string($data, 'counted_quantity'),
            difference: Cast::string($data, 'difference'),
            measurementUnit: Cast::string($data, 'measurement_unit'),
            measurementUnitSymbol: Cast::string($data, 'measurement_unit_symbol'),
            inventoryLogId: Cast::int($data, 'inventory_log_id'),
            note: Cast::string($data, 'note'),
            inventory: Cast::object($data, 'inventory', Inventory::from(...)),
            product: Cast::object($data, 'product', Product::from(...)),
            productVariant: Cast::object($data, 'product_variant', ProductVariant::from(...)),
            createdAt: Cast::date($data, 'created_at'),
            updatedAt: Cast::date($data, 'updated_at'),
            raw: $data,
        );
    }

    /**
     * Whether anybody has counted this line yet.
     */
    public function isCounted(): bool
    {
        return $this->countedQuantity !== null;
    }
}
