<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Support;

use AvonezImsClient\AvonezImsClient\Support\Concerns\HasRawPayload;

/**
 * What IMS answers a delete with: what it did, and whether it can be undone.
 *
 * Most of the catalogue is soft-deleted, so `restorable` is true and the
 * record comes back with the helper's `restore()`. A payment is not, and a
 * sale or purchase is voided rather than deleted.
 */
final class DeleteResult
{
    use HasRawPayload;

    /**
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public readonly string $message,
        public readonly bool $restorable = false,
        public readonly array $raw = [],
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function from(array $data): self
    {
        return new self(
            message: Cast::requiredString($data, 'message'),
            restorable: Cast::bool($data, 'restorable'),
            raw: $data,
        );
    }
}
