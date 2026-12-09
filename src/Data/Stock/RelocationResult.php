<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Data\Stock;

use AvonezImsClient\AvonezImsClient\Support\Cast;
use AvonezImsClient\AvonezImsClient\Support\Concerns\HasRawPayload;

/**
 * What moving a batch did.
 *
 * Moving a whole batch simply changes its shelf. Moving part of one splits off
 * a new batch at the destination for the quantity moved, carrying the same
 * product, supplier, cost and expiry, so each shelf's figure stays true.
 *
 * `split` says which happened, `batch` is the batch now at the destination, and
 * `source` is what is left behind where it was split.
 */
final readonly class RelocationResult
{
    use HasRawPayload;

    /**
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        /** The batch now at the destination. */
        public readonly ?Inventory $batch,
        public readonly bool $split,
        /** What is left where it came from. */
        public readonly ?Inventory $source,
        public readonly array $raw = [],
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function from(array $data): self
    {
        return new self(
            batch: Cast::object($data, 'batch', Inventory::from(...)),
            split: Cast::bool($data, 'split'),
            source: Cast::object($data, 'source', Inventory::from(...)),
            raw: $data,
        );
    }
}
