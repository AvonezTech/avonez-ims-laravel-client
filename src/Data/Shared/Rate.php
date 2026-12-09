<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Data\Shared;

use AvonezImsClient\AvonezImsClient\Enums\AdjustmentType;
use AvonezImsClient\AvonezImsClient\Support\Cast;
use AvonezImsClient\AvonezImsClient\Support\Concerns\HasRawPayload;

/**
 * What a tax or charge comes to in one currency.
 *
 * A currency with no rate is a currency the tax does not touch at all, which is
 * why this is a list rather than a single figure.
 */
final readonly class Rate
{
    use HasRawPayload;

    /**
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public readonly ?int $id,
        public readonly ?string $currency,
        public readonly ?AdjustmentType $type,
        public readonly ?string $value,
        public readonly array $raw = [],
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function from(array $data): self
    {
        return new self(
            id: Cast::int($data, 'id'),
            currency: Cast::string($data, 'currency'),
            type: Cast::enum($data, 'type', AdjustmentType::class),
            value: Cast::string($data, 'value'),
            raw: $data,
        );
    }
}
