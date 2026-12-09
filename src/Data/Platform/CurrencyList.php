<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Data\Platform;

use AvonezImsClient\AvonezImsClient\Support\Cast;
use AvonezImsClient\AvonezImsClient\Support\Concerns\HasRawPayload;

/**
 * The currencies this business trades in, and which of them is its own.
 */
final readonly class CurrencyList
{
    use HasRawPayload;

    /**
     * @param  list<Currency>  $enabled
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public readonly ?string $default,
        public readonly array $enabled,
        public readonly array $raw = [],
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function from(array $data): self
    {
        return new self(
            default: Cast::string($data, 'default'),
            enabled: Cast::objects($data, 'enabled', Currency::from(...)),
            raw: $data,
        );
    }

    /**
     * One currency by code.
     */
    public function get(string $code): ?Currency
    {
        foreach ($this->enabled as $currency) {
            if ($currency->code === $code) {
                return $currency;
            }
        }

        return null;
    }

    public function defaultCurrency(): ?Currency
    {
        return $this->default === null ? null : $this->get($this->default);
    }

    /**
     * Whether the business trades in a currency at all. A figure in anything
     * else is a figure IMS will refuse.
     */
    public function supports(string $code): bool
    {
        return $this->get($code) instanceof Currency;
    }

    /**
     * @return list<string>
     */
    public function codes(): array
    {
        return array_map(static fn (Currency $currency): string => $currency->code, $this->enabled);
    }
}
