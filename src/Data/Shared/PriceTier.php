<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Data\Shared;

use AvonezImsClient\AvonezImsClient\Support\Cast;
use AvonezImsClient\AvonezImsClient\Support\Concerns\HasRawPayload;

/**
 * One line of a price list: what it costs, in which currency, for how much of
 * which unit.
 *
 * A product may price the same goods several ways — a piece, a dozen, a litre —
 * and IMS picks the tier that fits what is being sold.
 */
final readonly class PriceTier
{
    use HasRawPayload;

    /**
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public readonly ?string $amount,
        public readonly ?string $currency,
        public readonly ?string $quantity,
        public readonly ?string $measurementUnit,
        public readonly array $raw = [],
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function from(array $data): self
    {
        return new self(
            amount: Cast::string($data, 'amount'),
            currency: Cast::string($data, 'currency'),
            quantity: Cast::string($data, 'quantity'),
            measurementUnit: Cast::string($data, 'measurement_unit'),
            raw: $data,
        );
    }
}
