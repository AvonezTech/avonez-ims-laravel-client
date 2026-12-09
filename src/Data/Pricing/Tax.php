<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Data\Pricing;

use AvonezImsClient\AvonezImsClient\Data\Shared\Attachment;
use AvonezImsClient\AvonezImsClient\Data\Shared\Rate;
use AvonezImsClient\AvonezImsClient\Support\Cast;
use AvonezImsClient\AvonezImsClient\Support\Concerns\HasRawPayload;
use Carbon\CarbonImmutable;

/**
 * A tax, which is collected for the government and handed over as it stands.
 *
 * Three things follow from that and are worth holding on to. A tax is never
 * counted as revenue — money the business keeps is a charge, not a tax. It is
 * applied last, on the amount after discounts and charges, and taxes always
 * stack. And it is stated per currency: a currency with no rate in `rates` is a
 * currency the tax does not touch at all.
 *
 * Amending the rates does not re-price anything already sold. A document keeps
 * the tax it was charged, which is what makes last month's figures stay still.
 */
final readonly class Tax
{
    use HasRawPayload;

    /**
     * @param  list<Rate>  $rates
     * @param  list<Attachment>  $attachments
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public readonly int $id,
        public readonly ?string $code,
        public readonly string $name,
        public readonly ?string $description,
        public readonly ?int $order,
        public readonly bool $isActive,
        /** What it comes to, one entry per currency. */
        public readonly array $rates,
        /** Where it is charged. */
        public readonly array $attachments,
        public readonly ?int $organizationId,
        public readonly ?int $branchId,
        public readonly ?CarbonImmutable $createdAt,
        public readonly ?CarbonImmutable $updatedAt,
        public readonly ?CarbonImmutable $deletedAt,
        public readonly array $raw = [],
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function from(array $data): self
    {
        return new self(
            id: Cast::requiredInt($data, 'id'),
            code: Cast::string($data, 'code'),
            name: Cast::requiredString($data, 'name'),
            description: Cast::string($data, 'description'),
            order: Cast::int($data, 'order'),
            isActive: Cast::bool($data, 'is_active'),
            rates: Cast::objects($data, 'rates', Rate::from(...)),
            attachments: Cast::objects($data, 'attachments', Attachment::from(...)),
            organizationId: Cast::int($data, 'organization_id'),
            branchId: Cast::int($data, 'branch_id'),
            createdAt: Cast::date($data, 'created_at'),
            updatedAt: Cast::date($data, 'updated_at'),
            deletedAt: Cast::date($data, 'deleted_at'),
            raw: $data,
        );
    }

    /**
     * Whether the record has been withdrawn. It still reads, so that history
     * pointing at it still makes sense, and `restore()` brings it back.
     */
    public function isTrashed(): bool
    {
        return $this->deletedAt !== null;
    }

    /**
     * What this tax comes to in one currency, or null where it does not apply
     * in that currency at all.
     */
    public function rateIn(string $currency): ?Rate
    {
        foreach ($this->rates as $rate) {
            if ($rate->currency === $currency) {
                return $rate;
            }
        }

        return null;
    }
}
