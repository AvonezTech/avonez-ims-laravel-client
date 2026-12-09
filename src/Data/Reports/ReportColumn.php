<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Data\Reports;

use AvonezImsClient\AvonezImsClient\Support\Cast;
use AvonezImsClient\AvonezImsClient\Support\Concerns\HasRawPayload;

/**
 * One column of a report, and the heading to show above it.
 */
final readonly class ReportColumn
{
    use HasRawPayload;

    /**
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public readonly string $key,
        public readonly ?string $heading,
        public readonly array $raw = [],
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function from(array $data): self
    {
        return new self(
            key: Cast::requiredString($data, 'key'),
            heading: Cast::string($data, 'heading'),
            raw: $data,
        );
    }
}
