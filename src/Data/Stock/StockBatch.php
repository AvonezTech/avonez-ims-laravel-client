<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Data\Stock;

use AvonezImsClient\AvonezImsClient\Support\Cast;
use AvonezImsClient\AvonezImsClient\Support\Concerns\HasRawPayload;
use Carbon\CarbonImmutable;

/**
 * A batch as a stock level summarises it: enough to say where the stock is and
 * when it goes off, without the whole batch record.
 */
final readonly class StockBatch
{
    use HasRawPayload;

    /**
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public readonly int $id,
        public readonly ?string $internalIdentifier,
        public readonly ?int $branchId,
        public readonly ?int $inventoryLocationId,
        public readonly ?string $currentQuantity,
        public readonly ?string $measurementUnit,
        public readonly ?CarbonImmutable $expiresAt,
        public readonly array $raw = [],
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function from(array $data): self
    {
        return new self(
            id: Cast::requiredInt($data, 'id'),
            internalIdentifier: Cast::string($data, 'internal_identifier'),
            branchId: Cast::int($data, 'branch_id'),
            inventoryLocationId: Cast::int($data, 'inventory_location_id'),
            currentQuantity: Cast::string($data, 'current_quantity'),
            measurementUnit: Cast::string($data, 'measurement_unit'),
            expiresAt: Cast::date($data, 'expires_at'),
            raw: $data,
        );
    }
}
