<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\ApiHelpers\Platform;

use AvonezImsClient\AvonezImsClient\ApiHelpers\ApiHelper;
use AvonezImsClient\AvonezImsClient\Data\Platform\EnumSet;
use AvonezImsClient\AvonezImsClient\Support\Query;

/**
 * Every fixed set of values IMS accepts or returns, in one call.
 *
 * This package ships these as PHP enums under `Enums\` — `PaymentMethod`,
 * `WastageReason`, `TransferStatus` and the rest — and those are what you
 * should reach for in code.
 *
 * Read this where you need what IMS itself says today: to fill a select box
 * with its own labels, or to notice that IMS has added a value this version
 * of the client does not know yet.
 *
 * ```php
 * AvonezImsClient::enums()->options('payment_method');
 * // ['cash' => 'Cash', 'credit' => 'Credit', ...]
 *
 * AvonezImsClient::enums()->accepts('wastage_reason', 'spoiled');  // false
 * ```
 *
 * The answer is cached. Use `fresh()` to go to IMS regardless.
 */
final class EnumApiHelper extends ApiHelper
{
    private const string PATH = 'enums';

    /**
     * Every set IMS states.
     *
     * @param  array<string, mixed>|Query  $query
     */
    public function get(array|Query $query = []): ?EnumSet
    {
        return $this->oneCached(self::PATH, $query, EnumSet::from(...));
    }

    /**
     * The accepted values of one set, such as `payment_method`.
     *
     * @return list<string>
     */
    public function values(string $name): array
    {
        return $this->get()?->values($name) ?? [];
    }

    /**
     * One set as value to label, ready for a select box.
     *
     * @return array<string, string>
     */
    public function options(string $name): array
    {
        return $this->get()?->options($name) ?? [];
    }

    /**
     * Whether IMS still accepts a value for a set. Worth checking against a
     * value held in your own database from an earlier version.
     */
    public function accepts(string $name, string $value): bool
    {
        return $this->get()?->accepts($name, $value) ?? false;
    }

    /**
     * The names of every set.
     *
     * @return list<string>
     */
    public function names(): array
    {
        return $this->get()?->names() ?? [];
    }
}
