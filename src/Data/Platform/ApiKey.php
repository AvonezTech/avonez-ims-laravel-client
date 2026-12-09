<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Data\Platform;

use AvonezImsClient\AvonezImsClient\Support\Cast;
use AvonezImsClient\AvonezImsClient\Support\Concerns\HasRawPayload;
use Carbon\CarbonImmutable;

/**
 * The key this request was made with, as IMS sees it.
 *
 * The key itself is never returned - only enough of it to recognise which one
 * it is.
 */
final readonly class ApiKey
{
    use HasRawPayload;

    /**
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly ?string $hint,
        public readonly ?CarbonImmutable $lastUsedAt,
        public readonly ?CarbonImmutable $expiresAt,
        public readonly array $raw = [],
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function from(array $data): self
    {
        return new self(
            id: Cast::requiredInt($data, 'id'),
            name: Cast::requiredString($data, 'name'),
            hint: Cast::string($data, 'hint'),
            lastUsedAt: Cast::date($data, 'last_used_at'),
            expiresAt: Cast::date($data, 'expires_at'),
            raw: $data,
        );
    }

    public function hasExpired(): bool
    {
        return $this->expiresAt !== null && $this->expiresAt->isPast();
    }
}
