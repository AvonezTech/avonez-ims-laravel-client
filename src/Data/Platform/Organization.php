<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Data\Platform;

use AvonezImsClient\AvonezImsClient\Support\Cast;
use AvonezImsClient\AvonezImsClient\Support\Concerns\HasRawPayload;

/**
 * The business an API key belongs to.
 */
final readonly class Organization
{
    use HasRawPayload;

    /**
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly ?string $slug,
        public readonly ?string $type,
        public readonly ?string $status,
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
            slug: Cast::string($data, 'slug'),
            type: Cast::string($data, 'type'),
            status: Cast::string($data, 'status'),
            raw: $data,
        );
    }
}
