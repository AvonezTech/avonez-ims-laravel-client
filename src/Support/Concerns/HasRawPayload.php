<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Support\Concerns;

/**
 * Keeps the payload IMS actually sent beside the typed properties, so a field
 * this version of the client does not know about is still readable.
 */
trait HasRawPayload
{
    /**
     * Everything IMS sent for this object.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return $this->raw;
    }

    /**
     * One field of the payload IMS sent, by dot path.
     */
    public function rawValue(string $key, mixed $default = null): mixed
    {
        $value = $this->raw;

        foreach (explode('.', $key) as $segment) {
            if (! is_array($value) || ! array_key_exists($segment, $value)) {
                return $default;
            }

            $value = $value[$segment];
        }

        return $value;
    }
}
