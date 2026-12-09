<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Data\Reports;

use AvonezImsClient\AvonezImsClient\Support\Cast;
use AvonezImsClient\AvonezImsClient\Support\Concerns\HasRawPayload;

/**
 * A report's figures over time, shaped for a charting library.
 */
final readonly class ReportChart
{
    use HasRawPayload;

    /**
     * @param  list<string>  $labels
     * @param  array<array-key, mixed>  $datasets
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public readonly ?string $type,
        public readonly ?string $heading,
        public readonly array $labels,
        public readonly array $datasets,
        public readonly array $raw = [],
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function from(array $data): self
    {
        return new self(
            type: Cast::string($data, 'type'),
            heading: Cast::string($data, 'heading'),
            labels: Cast::strings($data, 'labels'),
            datasets: Cast::array($data, 'datasets'),
            raw: $data,
        );
    }
}
