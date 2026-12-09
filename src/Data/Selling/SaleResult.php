<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Data\Selling;

use AvonezImsClient\AvonezImsClient\Support\Cast;
use AvonezImsClient\AvonezImsClient\Support\Concerns\HasRawPayload;

/**
 * A recorded sale, and whatever IMS had to say about recording it.
 *
 * A warning is not a failure. A sale is never refused for want of stock: what
 * the batches could not cover was made from the product's recipe where there
 * was one, and admitted as unaccounted stock where there was not. IMS says so
 * here, and the trade stands.
 *
 * ```php
 * $result = AvonezImsClient::forBranch(2)->sales()->create([...]);
 *
 * $result->sale->reference;   // SALE-00412
 *
 * foreach ($result->warnings as $warning) {
 *     Log::warning($warning);
 * }
 * ```
 */
final readonly class SaleResult
{
    use HasRawPayload;

    /**
     * @param  list<string>  $warnings  What IMS had to say. Empty is a sale with nothing to report.
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public readonly Sale $sale,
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
            sale: Sale::from(is_array($data) ? $data : []),
            warnings: Cast::strings($body, 'warnings'),
            raw: $body,
        );
    }

    /**
     * Whether the sale went through on stock that was not there, or on a
     * recipe. Worth surfacing to whoever is at the till.
     */
    public function hasWarnings(): bool
    {
        return $this->warnings !== [];
    }
}
