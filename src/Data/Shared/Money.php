<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Data\Shared;

use AvonezImsClient\AvonezImsClient\Support\Cast;
use AvonezImsClient\AvonezImsClient\Support\Concerns\HasRawPayload;

/**
 * A sum of money, with IMS's own note on whether it is actually known.
 *
 * `isKnown` false is a batch nobody costed: the figure is missing rather than
 * nothing, which is why IMS states it rather than sending a zero.
 */
final readonly class Money
{
    use HasRawPayload;

    /**
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public readonly ?string $amount,
        public readonly ?string $currency,
        public readonly bool $isKnown,
        public readonly bool $isFree,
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
            isKnown: Cast::bool($data, 'is_known'),
            isFree: Cast::bool($data, 'is_free'),
            raw: $data,
        );
    }

    /**
     * The amount as a float, for arithmetic a caller is doing itself.
     *
     * IMS states money as a string with two decimals on purpose; prefer the
     * string where you are only going to show it.
     */
    public function asFloat(): ?float
    {
        return is_numeric($this->amount) ? (float) $this->amount : null;
    }
}
