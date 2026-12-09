<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Data\StockTakes;

use AvonezImsClient\AvonezImsClient\Support\Cast;
use AvonezImsClient\AvonezImsClient\Support\Concerns\HasRawPayload;

/**
 * What listing batches onto a stock take did.
 *
 * A batch already on the take is not listed twice, so listing can be called
 * again after more stock has arrived: `listed` is how many were added this
 * time, `linesCount` how many the take holds in all.
 */
final readonly class ListedLines
{
    use HasRawPayload;

    /**
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public readonly int $listed,
        public readonly int $linesCount,
        public readonly array $raw = [],
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function from(array $data): self
    {
        return new self(
            listed: Cast::requiredInt($data, 'listed'),
            linesCount: Cast::requiredInt($data, 'lines_count'),
            raw: $data,
        );
    }
}
