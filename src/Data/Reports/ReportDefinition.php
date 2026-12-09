<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Data\Reports;

use AvonezImsClient\AvonezImsClient\Support\Cast;
use AvonezImsClient\AvonezImsClient\Support\Concerns\HasRawPayload;

/**
 * One report there is to read, and what it may be narrowed by.
 *
 * Worth reading once rather than guessing at option names.
 */
final readonly class ReportDefinition
{
    use HasRawPayload;

    /**
     * @param  array<array-key, mixed>  $options
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public readonly string $report,
        public readonly ?string $title,
        public readonly array $options,
        public readonly array $raw = [],
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function from(array $data): self
    {
        return new self(
            report: Cast::requiredString($data, 'report'),
            title: Cast::string($data, 'title'),
            options: Cast::array($data, 'options'),
            raw: $data,
        );
    }
}
