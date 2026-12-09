<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Data\Shared;

use AvonezImsClient\AvonezImsClient\Support\Cast;
use AvonezImsClient\AvonezImsClient\Support\Concerns\HasRawPayload;

/**
 * A bridge a product declares between two measurements — 750 ml to one piece —
 * so that stock held one way can be sold the other.
 */
final readonly class UnitConversion
{
    use HasRawPayload;

    /**
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public readonly ?string $measurementUnit,
        public readonly ?string $baseQuantity,
        public readonly array $raw = [],
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function from(array $data): self
    {
        return new self(
            measurementUnit: Cast::string($data, 'measurement_unit'),
            baseQuantity: Cast::string($data, 'base_quantity'),
            raw: $data,
        );
    }
}
