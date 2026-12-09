<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Data\Platform;

use AvonezImsClient\AvonezImsClient\Support\Cast;
use AvonezImsClient\AvonezImsClient\Support\Concerns\HasRawPayload;

/**
 * One unit IMS counts in.
 *
 * A quantity in IMS is never a bare number: it is a number and one of these
 * codes. Units of the same measurement - grams and kilos - convert freely;
 * units across measurements only convert for a product that declares the
 * bridge itself, in its unit conversions.
 */
final readonly class MeasurementUnit
{
    use HasRawPayload;

    /**
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public readonly string $code,
        public readonly ?string $name,
        public readonly ?string $symbol,
        public readonly bool $isBase,
        public readonly ?string $measurement,
        public readonly array $raw = [],
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function from(array $data): self
    {
        return new self(
            code: Cast::requiredString($data, 'code'),
            name: Cast::string($data, 'name'),
            symbol: Cast::string($data, 'symbol'),
            isBase: Cast::bool($data, 'is_base'),
            measurement: Cast::string($data, 'measurement'),
            raw: $data,
        );
    }
}
