<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Support;

use AvonezImsClient\AvonezImsClient\Support\Concerns\HasRawPayload;

/**
 * The `links` block of a paginated IMS answer. `next` is what this client
 * follows when it walks every page for you.
 */
final class PageLinks
{
    use HasRawPayload;

    /**
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public readonly ?string $first = null,
        public readonly ?string $last = null,
        public readonly ?string $prev = null,
        public readonly ?string $next = null,
        public readonly array $raw = [],
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function from(array $data): self
    {
        return new self(
            first: Cast::string($data, 'first'),
            last: Cast::string($data, 'last'),
            prev: Cast::string($data, 'prev'),
            next: Cast::string($data, 'next'),
            raw: $data,
        );
    }
}
