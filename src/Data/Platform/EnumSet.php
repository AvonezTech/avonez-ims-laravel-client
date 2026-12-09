<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Data\Platform;

use AvonezImsClient\AvonezImsClient\Support\Concerns\HasRawPayload;

/**
 * Every fixed set of values IMS accepts or returns, in one answer.
 *
 * This package ships these as PHP enums under `Enums\`, which is what you
 * should reach for in code. Read this where you need what IMS itself says
 * today — to fill a select box with its labels, or to notice that IMS has
 * added a value this version of the client does not know yet.
 */
final readonly class EnumSet
{
    use HasRawPayload;

    /**
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public readonly array $raw = [],
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function from(array $data): self
    {
        return new self(raw: $data);
    }

    /**
     * The names of every set IMS states.
     *
     * @return list<string>
     */
    public function names(): array
    {
        return array_map(strval(...), array_keys($this->raw));
    }

    /**
     * The accepted values of one set, such as `payment_method`.
     *
     * @return list<string>
     */
    public function values(string $name): array
    {
        $out = [];

        foreach ($this->entries($name) as $entry) {
            if (is_array($entry)) {
                $value = $entry['value'] ?? null;

                if (is_scalar($value)) {
                    $out[] = (string) $value;
                }

                continue;
            }

            if (is_scalar($entry)) {
                $out[] = (string) $entry;
            }
        }

        return $out;
    }

    /**
     * One set as value to label, ready for a select box. A set IMS states as
     * bare strings gets its own value for a label.
     *
     * @return array<string, string>
     */
    public function options(string $name): array
    {
        $out = [];

        foreach ($this->entries($name) as $entry) {
            if (is_array($entry)) {
                $value = $entry['value'] ?? null;
                $label = $entry['label'] ?? $value;

                if (is_scalar($value)) {
                    $out[(string) $value] = is_scalar($label) ? (string) $label : (string) $value;
                }

                continue;
            }

            if (is_scalar($entry)) {
                $out[(string) $entry] = (string) $entry;
            }
        }

        return $out;
    }

    /**
     * Whether IMS still accepts a value for a set. Worth checking against a
     * value held in your own database from an earlier version.
     */
    public function accepts(string $name, string $value): bool
    {
        return in_array($value, $this->values($name), strict: true);
    }

    /**
     * @return array<array-key, mixed>
     */
    private function entries(string $name): array
    {
        $entries = $this->raw[$name] ?? null;

        return is_array($entries) ? $entries : [];
    }
}
