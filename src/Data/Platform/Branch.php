<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Data\Platform;

use AvonezImsClient\AvonezImsClient\Support\Cast;
use AvonezImsClient\AvonezImsClient\Support\Concerns\HasRawPayload;

/**
 * One of the business's branches.
 *
 * Send its `id` or its `slug` as the branch on any request that works in a
 * single branch - AvonezImsClient::forBranch('kathmandu').
 */
final readonly class Branch
{
    use HasRawPayload;

    /**
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly ?string $slug,
        public readonly ?string $address,
        public readonly ?string $status,
        public readonly ?string $email,
        public readonly ?string $phone,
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
            address: Cast::string($data, 'address'),
            status: Cast::string($data, 'status'),
            email: Cast::string($data, 'email'),
            phone: Cast::string($data, 'phone'),
            raw: $data,
        );
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }
}
