<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Data\Buying;

use AvonezImsClient\AvonezImsClient\Support\Cast;
use AvonezImsClient\AvonezImsClient\Support\Concerns\HasRawPayload;

/**
 * A recorded purchase, and whatever IMS had to say about recording it.
 *
 * One call records the delivery, opens a batch per line, prices the document
 * and records what was paid for it. Anything IMS wants to flag about the
 * batches it opened is in `warnings`, and the delivery still stands.
 */
final readonly class PurchaseResult
{
    use HasRawPayload;

    /**
     * @param  list<string>  $warnings  What IMS had to say. Empty is a delivery with nothing to report.
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public readonly Purchase $purchase,
        public readonly array $warnings = [],
        public readonly array $raw = [],
    ) {}

    /**
     * @param  array<string, mixed>  $body  The whole answer, warnings and all.
     */
    public static function from(array $body): self
    {
        $data = $body['data'] ?? [];

        return new self(
            purchase: Purchase::from(is_array($data) ? $data : []),
            warnings: Cast::strings($body, 'warnings'),
            raw: $body,
        );
    }

    public function hasWarnings(): bool
    {
        return $this->warnings !== [];
    }
}
