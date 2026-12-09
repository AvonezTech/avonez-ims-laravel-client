<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Data\Shared;

use AvonezImsClient\AvonezImsClient\Enums\AttachmentType;
use AvonezImsClient\AvonezImsClient\Support\Cast;
use AvonezImsClient\AvonezImsClient\Support\Concerns\HasRawPayload;

/**
 * Where a tax, charge or discount is charged.
 *
 * Attached to a catalogue level it reaches the lines it covers; attached to the
 * organisation or a branch it is charged once on the whole bill. Attached both
 * ways it reaches the lines and leaves the bill alone, so it is never charged
 * twice.
 */
final readonly class Attachment
{
    use HasRawPayload;

    /**
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public readonly ?AttachmentType $type,
        public readonly ?int $id,
        public readonly array $raw = [],
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function from(array $data): self
    {
        return new self(
            type: Cast::enum($data, 'type', AttachmentType::class),
            id: Cast::int($data, 'id'),
            raw: $data,
        );
    }
}
