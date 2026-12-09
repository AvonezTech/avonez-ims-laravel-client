<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Data\Shared;

use AvonezImsClient\AvonezImsClient\Support\Cast;
use AvonezImsClient\AvonezImsClient\Support\Concerns\HasRawPayload;

/**
 * What a fixed discount comes to in one currency, and the least that must be
 * spent before it is offered.
 */
final readonly class DiscountRule
{
    use HasRawPayload;

    /**
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public readonly ?int $id,
        public readonly ?string $currency,
        public readonly ?string $amount,
        public readonly ?string $minSpend,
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
            amount: Cast::string($data, 'amount'),
            minSpend: Cast::string($data, 'min_spend'),
            raw: $data,
        );
    }
}
