<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Data\Shared;

use AvonezImsClient\AvonezImsClient\Support\Cast;
use AvonezImsClient\AvonezImsClient\Support\Concerns\HasRawPayload;

/**
 * Somebody else at a customer or supplier worth ringing.
 */
final readonly class SecondaryContact
{
    use HasRawPayload;

    /**
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public readonly ?string $name,
        public readonly ?string $number,
        public readonly ?string $email,
        public readonly array $raw = [],
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function from(array $data): self
    {
        return new self(
            name: Cast::string($data, 'name'),
            number: Cast::string($data, 'number'),
            email: Cast::string($data, 'email'),
            raw: $data,
        );
    }
}
