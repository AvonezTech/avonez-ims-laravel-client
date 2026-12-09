<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Data\Money;

use AvonezImsClient\AvonezImsClient\Enums\PaymentStatus;
use AvonezImsClient\AvonezImsClient\Support\Cast;
use AvonezImsClient\AvonezImsClient\Support\Concerns\HasRawPayload;
use Carbon\CarbonImmutable;

/**
 * One change to a payment: what was recorded, what was amended and from what,
 * each status change, and its removal.
 *
 * A payment is not soft-deleted, but its removal is written here, so an account
 * still reads honestly afterwards. Read this rather than diffing snapshots.
 */
final readonly class PaymentLog
{
    use HasRawPayload;

    /**
     * @param  array<array-key, mixed>  $changes
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public readonly int $id,
        public readonly ?int $paymentId,
        public readonly ?string $action,
        public readonly ?string $description,
        public readonly ?string $previousAmount,
        public readonly ?string $updatedAmount,
        public readonly ?PaymentStatus $previousStatus,
        public readonly ?PaymentStatus $updatedStatus,
        public readonly array $changes,
        public readonly ?int $userId,
        public readonly ?int $organizationId,
        public readonly ?int $branchId,
        public readonly ?CarbonImmutable $createdAt,
        public readonly ?CarbonImmutable $updatedAt,
        public readonly array $raw = [],
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function from(array $data): self
    {
        return new self(
            id: Cast::requiredInt($data, 'id'),
            paymentId: Cast::int($data, 'payment_id'),
            action: Cast::string($data, 'action'),
            description: Cast::string($data, 'description'),
            previousAmount: Cast::string($data, 'previous_amount'),
            updatedAmount: Cast::string($data, 'updated_amount'),
            previousStatus: Cast::enum($data, 'previous_status', PaymentStatus::class),
            updatedStatus: Cast::enum($data, 'updated_status', PaymentStatus::class),
            changes: Cast::array($data, 'changes'),
            userId: Cast::int($data, 'user_id'),
            organizationId: Cast::int($data, 'organization_id'),
            branchId: Cast::int($data, 'branch_id'),
            createdAt: Cast::date($data, 'created_at'),
            updatedAt: Cast::date($data, 'updated_at'),
            raw: $data,
        );
    }
}
