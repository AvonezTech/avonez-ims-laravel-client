<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Data\Shared;

use AvonezImsClient\AvonezImsClient\Support\Cast;
use AvonezImsClient\AvonezImsClient\Support\Concerns\HasRawPayload;

/**
 * What a customer or supplier owes, each figure per currency.
 *
 * Money is never summed across currencies anywhere in IMS, so every one of
 * these is a map of currency code to amount rather than a single figure. Ask
 * for it with `withAccount()`.
 */
final readonly class PartyAccount
{
    use HasRawPayload;

    /**
     * @param  array<array-key, mixed>  $settled
     * @param  array<array-key, mixed>  $outstanding
     * @param  array<array-key, mixed>  $overdue
     * @param  array<array-key, mixed>  $ageing
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public readonly array $settled,
        public readonly array $outstanding,
        public readonly array $overdue,
        public readonly array $ageing,
        public readonly array $raw = [],
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function from(array $data): self
    {
        return new self(
            settled: Cast::array($data, 'settled'),
            outstanding: Cast::array($data, 'outstanding'),
            overdue: Cast::array($data, 'overdue'),
            ageing: Cast::array($data, 'ageing'),
            raw: $data,
        );
    }

    /**
     * What is outstanding in one currency.
     */
    public function outstandingIn(string $currency): ?string
    {
        $value = $this->outstanding[$currency] ?? null;

        return is_scalar($value) ? (string) $value : null;
    }

    /**
     * What is overdue in one currency.
     */
    public function overdueIn(string $currency): ?string
    {
        $value = $this->overdue[$currency] ?? null;

        return is_scalar($value) ? (string) $value : null;
    }

    /**
     * The currencies this party has any account at all in.
     *
     * @return list<string>
     */
    public function currencies(): array
    {
        $codes = array_merge(
            array_keys($this->settled),
            array_keys($this->outstanding),
            array_keys($this->overdue),
        );

        return array_values(array_unique(array_map(strval(...), $codes)));
    }
}
