<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Support;

use AvonezImsClient\AvonezImsClient\Support\Concerns\HasRawPayload;

/**
 * The `meta` block of a paginated IMS answer.
 */
final class PageMeta
{
    use HasRawPayload;

    /**
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public readonly int $currentPage,
        public readonly int $lastPage,
        public readonly int $perPage,
        public readonly int $total,
        public readonly ?int $from,
        public readonly ?int $to,
        public readonly ?string $path,
        public readonly array $raw = [],
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function from(array $data): self
    {
        return new self(
            currentPage: Cast::requiredInt($data, 'current_page', 1),
            lastPage: Cast::requiredInt($data, 'last_page', 1),
            perPage: Cast::requiredInt($data, 'per_page'),
            total: Cast::requiredInt($data, 'total'),
            from: Cast::int($data, 'from'),
            to: Cast::int($data, 'to'),
            path: Cast::string($data, 'path'),
            raw: $data,
        );
    }

    /**
     * A single unpaginated answer — `per_page=all`, or an endpoint that is
     * never paginated — read as one full page.
     */
    public static function single(int $total): self
    {
        return new self(
            currentPage: 1,
            lastPage: 1,
            perPage: $total,
            total: $total,
            from: $total > 0 ? 1 : null,
            to: $total > 0 ? $total : null,
            path: null,
        );
    }

    public function hasMorePages(): bool
    {
        return $this->currentPage < $this->lastPage;
    }
}
