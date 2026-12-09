<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Data\Platform;

use AvonezImsClient\AvonezImsClient\Support\Cast;
use AvonezImsClient\AvonezImsClient\Support\Concerns\HasRawPayload;

/**
 * The person a request is attributed to, which is what IMS writes against
 * every movement it causes.
 */
final readonly class ActingUser
{
    use HasRawPayload;

    /**
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public readonly int $id,
        public readonly ?int $avonezId,
        public readonly string $name,
        public readonly array $raw = [],
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function from(array $data): self
    {
        return new self(
            id: Cast::requiredInt($data, 'id'),
            avonezId: Cast::int($data, 'avonez_id'),
            name: Cast::requiredString($data, 'name'),
            raw: $data,
        );
    }
}
