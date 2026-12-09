<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\ApiHelpers\Platform;

use AvonezImsClient\AvonezImsClient\ApiHelpers\ApiHelper;
use AvonezImsClient\AvonezImsClient\Data\Platform\Currency;
use AvonezImsClient\AvonezImsClient\Data\Platform\CurrencyList;
use AvonezImsClient\AvonezImsClient\Support\Query;
use Illuminate\Support\Collection;

/**
 * The currencies this business trades in.
 *
 * Money is never summed across currencies anywhere in IMS, reports included:
 * a figure is always in one of these. A document in anything else is a
 * document IMS will refuse, so this is worth reading before you send a
 * currency of your own.
 *
 * The answer is cached. Use `fresh()` to go to IMS regardless.
 */
final class CurrencyApiHelper extends ApiHelper
{
    private const string PATH = 'currencies';

    /**
     * The whole list, and which of them is the business's own.
     *
     * @param  array<string, mixed>|Query  $query
     */
    public function get(array|Query $query = []): ?CurrencyList
    {
        return $this->oneCached(self::PATH, $query, CurrencyList::from(...));
    }

    /**
     * Every currency in use.
     *
     * @return Collection<int, Currency>
     */
    public function all(): Collection
    {
        $list = $this->get();

        return new Collection($list instanceof CurrencyList ? $list->enabled : []);
    }

    /**
     * The business's own currency, which every figure defaults to.
     */
    public function default(): ?Currency
    {
        return $this->get()?->defaultCurrency();
    }

    /**
     * The code of the business's own currency.
     */
    public function defaultCode(): ?string
    {
        return $this->get()?->default;
    }

    /**
     * One currency by code.
     */
    public function find(string $code): ?Currency
    {
        return $this->get()?->get($code);
    }

    /**
     * Whether the business trades in a currency at all.
     */
    public function supports(string $code): bool
    {
        return $this->get()?->supports($code) ?? false;
    }

    /**
     * Every code in use.
     *
     * @return list<string>
     */
    public function codes(): array
    {
        return $this->get()?->codes() ?? [];
    }
}
