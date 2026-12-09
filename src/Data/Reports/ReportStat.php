<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Data\Reports;

use AvonezImsClient\AvonezImsClient\Support\Cast;
use AvonezImsClient\AvonezImsClient\Support\Concerns\HasRawPayload;

/**
 * One headline figure that goes above a report's table.
 */
final readonly class ReportStat
{
    use HasRawPayload;

    /**
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public readonly string $label,
        public readonly ?string $value,
        public readonly ?string $description,
        public readonly array $raw = [],
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function from(array $data): self
    {
        return new self(
            label: Cast::requiredString($data, 'label'),
            value: Cast::string($data, 'value'),
            description: Cast::string($data, 'description'),
            raw: $data,
        );
    }

    /**
     * Whether IMS could state this figure at all. A report that reads unknown
     * as zero is a report that lies, so IMS answers null instead.
     */
    public function isKnown(): bool
    {
        return $this->value !== null;
    }
}
