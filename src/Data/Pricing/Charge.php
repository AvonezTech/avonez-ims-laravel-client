<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Data\Pricing;

use AvonezImsClient\AvonezImsClient\Data\Shared\Attachment;
use AvonezImsClient\AvonezImsClient\Data\Shared\Rate;
use AvonezImsClient\AvonezImsClient\Enums\ChargeScope;
use AvonezImsClient\AvonezImsClient\Support\Cast;
use AvonezImsClient\AvonezImsClient\Support\Concerns\HasRawPayload;
use Carbon\CarbonImmutable;

/**
 * Money the business keeps — a service charge, a delivery fee.
 *
 * That is the whole difference between a charge and a tax: a tax is handed over
 * to the government, a charge is revenue. `appliesTo` says whether it is made
 * on sales, on purchases, or on both.
 */
final readonly class Charge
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
        public readonly ?ChargeScope $appliesTo,
        public readonly ?int $order,
        public readonly bool $isActive,
        public readonly array $rates,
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
            appliesTo: Cast::enum($data, 'applies_to', ChargeScope::class),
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
     * What this charge comes to in one currency.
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
