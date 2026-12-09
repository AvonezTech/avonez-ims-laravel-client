<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Support;

use BackedEnum;
use Carbon\CarbonImmutable;
use Throwable;

/**
 * Reads one field out of an IMS payload.
 *
 * IMS leaves a relation out of the payload altogether until you ask for it with
 * `include`, so every read here tolerates a key that is simply not there and
 * treats it the same as null. That is what keeps a data object from breaking
 * when IMS adds a field or a caller omits an include.
 *
 * @internal
 */
final class Cast
{
    /**
     * @param  array<string, mixed>  $data
     */
    public static function string(array $data, string $key): ?string
    {
        $value = $data[$key] ?? null;

        if ($value === null || $value === '') {
            return null;
        }

        return is_scalar($value) ? (string) $value : null;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function requiredString(array $data, string $key, string $default = ''): string
    {
        return self::string($data, $key) ?? $default;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function int(array $data, string $key): ?int
    {
        $value = $data[$key] ?? null;

        if ($value === null || $value === '') {
            return null;
        }

        return is_numeric($value) ? (int) $value : null;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function requiredInt(array $data, string $key, int $default = 0): int
    {
        return self::int($data, $key) ?? $default;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function float(array $data, string $key): ?float
    {
        $value = $data[$key] ?? null;

        if ($value === null || $value === '') {
            return null;
        }

        return is_numeric($value) ? (float) $value : null;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function bool(array $data, string $key, bool $default = false): bool
    {
        $value = $data[$key] ?? null;

        if ($value === null) {
            return $default;
        }

        return filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ?? $default;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function nullableBool(array $data, string $key): ?bool
    {
        if (($data[$key] ?? null) === null) {
            return null;
        }

        return self::bool($data, $key);
    }

    /**
     * Every timestamp IMS sends is ISO 8601, and comes back here immutable.
     *
     * @param  array<string, mixed>  $data
     */
    public static function date(array $data, string $key): ?CarbonImmutable
    {
        $value = self::string($data, $key);

        if ($value === null) {
            return null;
        }

        try {
            return CarbonImmutable::parse($value);
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * An array field, which IMS sends as `[]` when it is an empty map.
     *
     * @param  array<string, mixed>  $data
     * @return array<array-key, mixed>
     */
    public static function array(array $data, string $key): array
    {
        $value = $data[$key] ?? null;

        return is_array($value) ? $value : [];
    }

    /**
     * A list of plain strings, such as a product's `measurement_units`.
     *
     * @param  array<string, mixed>  $data
     * @return list<string>
     */
    public static function strings(array $data, string $key): array
    {
        $out = [];

        foreach (self::array($data, $key) as $value) {
            if (is_scalar($value)) {
                $out[] = (string) $value;
            }
        }

        return $out;
    }

    /**
     * A list of ids, such as a discount's `customer_ids`.
     *
     * @param  array<string, mixed>  $data
     * @return list<int>
     */
    public static function ints(array $data, string $key): array
    {
        $out = [];

        foreach (self::array($data, $key) as $value) {
            if (is_numeric($value)) {
                $out[] = (int) $value;
            }
        }

        return $out;
    }

    /**
     * An enum case, or null where IMS sent a value this client does not know
     * yet. The raw string is always still on the object's `raw` payload.
     *
     * @template TEnum of \BackedEnum
     *
     * @param  array<string, mixed>  $data
     * @param  class-string<TEnum>  $enum
     * @return TEnum|null
     */
    public static function enum(array $data, string $key, string $enum): ?BackedEnum
    {
        $value = self::string($data, $key);

        return $value === null ? null : $enum::tryFrom($value);
    }

    /**
     * A nested object, hydrated by the given factory.
     *
     * @template TData
     *
     * @param  array<string, mixed>  $data
     * @param  callable(array<string, mixed>): TData  $factory
     * @return TData|null
     */
    public static function object(array $data, string $key, callable $factory): mixed
    {
        $value = $data[$key] ?? null;

        if (! is_array($value) || $value === []) {
            return null;
        }

        /** @var array<string, mixed> $value */
        return $factory($value);
    }

    /**
     * A list of nested objects, hydrated by the given factory. A relation IMS
     * has not loaded reads as an empty list rather than as null, so a caller
     * may always iterate it.
     *
     * @template TData
     *
     * @param  array<string, mixed>  $data
     * @param  callable(array<string, mixed>): TData  $factory
     * @return list<TData>
     */
    public static function objects(array $data, string $key, callable $factory): array
    {
        $out = [];

        foreach (self::array($data, $key) as $entry) {
            if (is_array($entry) && $entry !== []) {
                /** @var array<string, mixed> $entry */
                $out[] = $factory($entry);
            }
        }

        return $out;
    }

    /**
     * Whether IMS sent the key at all, which is how you tell an unloaded
     * relation from one that is loaded and empty.
     *
     * @param  array<string, mixed>  $data
     */
    public static function has(array $data, string $key): bool
    {
        return array_key_exists($key, $data) && $data[$key] !== null;
    }
}
