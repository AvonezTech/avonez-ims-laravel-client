<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Data\Catalogue;

use AvonezImsClient\AvonezImsClient\Support\Cast;
use AvonezImsClient\AvonezImsClient\Support\Concerns\HasRawPayload;

/**
 * One component of a bundle, and how much of it the bundle holds.
 */
final readonly class BundleItem
{
    use HasRawPayload;

    /**
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public readonly int $id,
        public readonly ?int $bundleId,
        public readonly ?int $productId,
        public readonly ?int $productVariantId,
        public readonly ?string $quantity,
        public readonly ?string $measurementUnit,
        public readonly ?string $measurementUnitSymbol,
        public readonly ?Product $product,
        public readonly ?ProductVariant $productVariant,
        public readonly array $raw = [],
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function from(array $data): self
    {
        return new self(
            id: Cast::requiredInt($data, 'id'),
            bundleId: Cast::int($data, 'bundle_id'),
            productId: Cast::int($data, 'product_id'),
            productVariantId: Cast::int($data, 'product_variant_id'),
            quantity: Cast::string($data, 'quantity'),
            measurementUnit: Cast::string($data, 'measurement_unit'),
            measurementUnitSymbol: Cast::string($data, 'measurement_unit_symbol'),
            product: Cast::object($data, 'product', Product::from(...)),
            productVariant: Cast::object($data, 'product_variant', ProductVariant::from(...)),
            raw: $data,
        );
    }
}
