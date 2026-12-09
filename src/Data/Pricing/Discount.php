<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Data\Pricing;

use AvonezImsClient\AvonezImsClient\Data\Shared\Attachment;
use AvonezImsClient\AvonezImsClient\Data\Shared\DiscountRule;
use AvonezImsClient\AvonezImsClient\Enums\AdjustmentType;
use AvonezImsClient\AvonezImsClient\Enums\DiscountApplication;
use AvonezImsClient\AvonezImsClient\Support\Cast;
use AvonezImsClient\AvonezImsClient\Support\Concerns\HasRawPayload;
use Carbon\CarbonImmutable;
use DateTimeInterface;

/**
 * Money off.
 *
 * `application` decides how it is had: `automatic` comes off by itself,
 * `code` has to be quoted on the sale. A percentage discount states
 * `percentValue`; a fixed one states a `rules` entry per currency, each with
 * the least that must be spent before it is offered.
 *
 * `customerIds` narrows it to particular customers; empty is one anybody may
 * have. Withdrawing it leaves the sales that already had it alone, and its
 * redemptions still count in the reports.
 */
final readonly class Discount
{
    use HasRawPayload;

    /**
     * @param  list<DiscountRule>  $rules
     * @param  list<int>  $customerIds
     * @param  list<Attachment>  $attachments
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public readonly int $id,
        public readonly ?string $code,
        public readonly string $name,
        public readonly ?string $description,
        public readonly ?DiscountApplication $application,
        public readonly ?AdjustmentType $valueType,
        public readonly ?string $percentValue,
        public readonly bool $isExclusive,
        public readonly ?CarbonImmutable $validFrom,
        public readonly ?CarbonImmutable $validUntil,
        public readonly ?int $maxUses,
        public readonly ?int $maxUsesPerCustomer,
        public readonly ?int $order,
        public readonly bool $isActive,
        /** For a fixed discount: what it comes to per currency. */
        public readonly array $rules,
        public readonly array $customerIds,
        public readonly array $attachments,
        public readonly ?int $redemptionsCount,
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
            application: Cast::enum($data, 'application', DiscountApplication::class),
            valueType: Cast::enum($data, 'value_type', AdjustmentType::class),
            percentValue: Cast::string($data, 'percent_value'),
            isExclusive: Cast::bool($data, 'is_exclusive'),
            validFrom: Cast::date($data, 'valid_from'),
            validUntil: Cast::date($data, 'valid_until'),
            maxUses: Cast::int($data, 'max_uses'),
            maxUsesPerCustomer: Cast::int($data, 'max_uses_per_customer'),
            order: Cast::int($data, 'order'),
            isActive: Cast::bool($data, 'is_active'),
            rules: Cast::objects($data, 'rules', DiscountRule::from(...)),
            customerIds: Cast::ints($data, 'customer_ids'),
            attachments: Cast::objects($data, 'attachments', Attachment::from(...)),
            redemptionsCount: Cast::int($data, 'redemptions_count'),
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
     * Whether it is live: active, not withdrawn, and inside its dates.
     *
     * Pass a moment to ask about a time other than now — when pricing a sale
     * being backdated, say.
     */
    public function isCurrent(?DateTimeInterface $at = null): bool
    {
        if (! $this->isActive || $this->isTrashed()) {
            return false;
        }

        $moment = $at === null ? CarbonImmutable::now() : CarbonImmutable::instance($at);

        if ($this->validFrom !== null && $this->validFrom->greaterThan($moment)) {
            return false;
        }

        return ! ($this->validUntil !== null && $this->validUntil->lessThan($moment));
    }
}
