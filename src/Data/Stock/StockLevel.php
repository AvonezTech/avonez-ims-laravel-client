<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Data\Stock;

use AvonezImsClient\AvonezImsClient\Support\Cast;
use AvonezImsClient\AvonezImsClient\Support\Concerns\HasRawPayload;
use Carbon\CarbonImmutable;

/**
 * How much there is of one product, or of one of its variants.
 *
 * A total across batches is only honest where the batches can be added up.
 * Where the product declares a base unit, every batch is read in it. Where it
 * does not and the batches disagree, `isMixed` is true and `quantity` is null
 * rather than adding litres to pieces — read `batches` instead.
 *
 * With a branch in scope this is that branch's stock; without one it is the
 * whole business's.
 */
final readonly class StockLevel
{
    use HasRawPayload;

    /**
     * @param  list<StockBatch>  $batches
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public readonly ?int $productId,
        public readonly ?int $productVariantId,
        public readonly ?string $quantity,
        public readonly ?string $measurementUnit,
        public readonly ?string $measurementUnitSymbol,
        public readonly ?string $onHand,
        public readonly bool $isOutOfStock,
        public readonly bool $isMixed,
        public readonly ?int $batchCount,
        public readonly ?CarbonImmutable $nearestExpiry,
        public readonly array $batches,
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
            quantity: Cast::string($data, 'quantity'),
            measurementUnit: Cast::string($data, 'measurement_unit'),
            measurementUnitSymbol: Cast::string($data, 'measurement_unit_symbol'),
            onHand: Cast::string($data, 'on_hand'),
            isOutOfStock: Cast::bool($data, 'is_out_of_stock'),
            isMixed: Cast::bool($data, 'is_mixed'),
            batchCount: Cast::int($data, 'batch_count'),
            nearestExpiry: Cast::date($data, 'nearest_expiry'),
            batches: Cast::objects($data, 'batches', StockBatch::from(...)),
            raw: $data,
        );
    }

    /**
     * Whether the total can be trusted as a single figure.
     */
    public function hasHonestTotal(): bool
    {
        return ! $this->isMixed && $this->quantity !== null;
    }
}
