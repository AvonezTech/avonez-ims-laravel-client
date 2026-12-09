<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Data\Shared;

use AvonezImsClient\AvonezImsClient\Support\Cast;
use AvonezImsClient\AvonezImsClient\Support\Concerns\HasRawPayload;

/**
 * What a document came to, and everything that made it up.
 *
 * Read `total` for what was actually charged. The pricing engine works it out
 * from the lines — a client never sends it — and the breakdown is here so a
 * receipt can state each part.
 */
final readonly class Billing
{
    use HasRawPayload;

    /**
     * @param  list<BillingLine>  $charges
     * @param  list<BillingLine>  $discounts
     * @param  list<BillingLine>  $taxes
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public readonly ?string $currency,
        public readonly ?string $amount,
        public readonly ?string $chargeTotal,
        public readonly ?string $discountTotal,
        public readonly ?string $taxTotal,
        public readonly ?string $totalBeforeTax,
        public readonly ?string $total,
        public readonly array $charges,
        public readonly array $discounts,
        public readonly array $taxes,
        public readonly array $raw = [],
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function from(array $data): self
    {
        return new self(
            currency: Cast::string($data, 'currency'),
            amount: Cast::string($data, 'amount'),
            chargeTotal: Cast::string($data, 'charge_total'),
            discountTotal: Cast::string($data, 'discount_total'),
            taxTotal: Cast::string($data, 'tax_total'),
            totalBeforeTax: Cast::string($data, 'total_before_tax'),
            total: Cast::string($data, 'total'),
            charges: Cast::objects($data, 'charges', BillingLine::from(...)),
            discounts: Cast::objects($data, 'discounts', BillingLine::from(...)),
            taxes: Cast::objects($data, 'taxes', BillingLine::from(...)),
            raw: $data,
        );
    }
}
