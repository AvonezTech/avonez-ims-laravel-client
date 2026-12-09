<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Data\Stock;

use AvonezImsClient\AvonezImsClient\Support\Cast;
use AvonezImsClient\AvonezImsClient\Support\Concerns\HasRawPayload;
use Carbon\CarbonImmutable;

/**
 * Something that has fallen to its reorder level or below.
 *
 * Only active items of a type kept in stock are watched, and only those with a
 * reorder level — their own, or for a variant its product's. The list is worked
 * out in one pass and is never paginated.
 */
final readonly class LowStockItem
{
    use HasRawPayload;

    /**
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public readonly ?int $productId,
        public readonly ?int $productVariantId,
        public readonly string $name,
        public readonly ?string $reorderLevel,
        public readonly ?string $quantity,
        public readonly ?string $shortfall,
        public readonly ?string $measurementUnit,
        public readonly ?string $measurementUnitSymbol,
        public readonly bool $isOutOfStock,
        public readonly ?int $batchCount,
        public readonly ?CarbonImmutable $nearestExpiry,
        public readonly array $raw = [],
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function from(array $data): self
    {
        return new self(
            productId: Cast::int($data, 'product_id'),
            productVariantId: Cast::int($data, 'product_variant_id'),
            name: Cast::requiredString($data, 'name'),
            reorderLevel: Cast::string($data, 'reorder_level'),
            quantity: Cast::string($data, 'quantity'),
            shortfall: Cast::string($data, 'shortfall'),
            measurementUnit: Cast::string($data, 'measurement_unit'),
            measurementUnitSymbol: Cast::string($data, 'measurement_unit_symbol'),
            isOutOfStock: Cast::bool($data, 'is_out_of_stock'),
            batchCount: Cast::int($data, 'batch_count'),
            nearestExpiry: Cast::date($data, 'nearest_expiry'),
            raw: $data,
        );
    }
}
