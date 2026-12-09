<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Data\Transfers;

use AvonezImsClient\AvonezImsClient\Data\Platform\Branch;
use AvonezImsClient\AvonezImsClient\Enums\TransferStatus;
use AvonezImsClient\AvonezImsClient\Support\Cast;
use AvonezImsClient\AvonezImsClient\Support\Concerns\HasRawPayload;
use Carbon\CarbonImmutable;

/**
 * Stock moving from one branch to another.
 *
 * It has two legs, and the point of the two is that the stock is accounted for
 * at exactly one place at every moment. Dispatch takes each line out of its
 * source batch; receive opens a fresh batch at the destination, carrying the
 * source batch's supplier, cost and expiry. Between them the stock is at
 * neither branch, which is deliberate: nothing should be able to sell what is
 * on a lorry.
 *
 * A transfer is built as a draft, which is the only state its lines can change
 * in. Cancelling a draft closes it; cancelling a dispatched transfer puts the
 * stock back into the batches it left. A received transfer is history and
 * cannot be cancelled.
 */
final readonly class InventoryTransfer
{
    use HasRawPayload;

    /**
     * @param  list<TransferItem>  $items
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public readonly int $id,
        public readonly ?string $reference,
        public readonly ?int $sourceBranchId,
        public readonly ?int $destinationBranchId,
        public readonly ?TransferStatus $status,
        public readonly ?string $statusLabel,
        public readonly ?string $note,
        public readonly ?CarbonImmutable $dispatchedAt,
        public readonly ?CarbonImmutable $receivedAt,
        public readonly ?CarbonImmutable $cancelledAt,
        public readonly ?int $userId,
        public readonly array $items,
        public readonly ?Branch $sourceBranch,
        public readonly ?Branch $destinationBranch,
        public readonly ?int $organizationId,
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
            reference: Cast::string($data, 'reference'),
            sourceBranchId: Cast::int($data, 'source_branch_id'),
            destinationBranchId: Cast::int($data, 'destination_branch_id'),
            status: Cast::enum($data, 'status', TransferStatus::class),
            statusLabel: Cast::string($data, 'status_label'),
            note: Cast::string($data, 'note'),
            dispatchedAt: Cast::date($data, 'dispatched_at'),
            receivedAt: Cast::date($data, 'received_at'),
            cancelledAt: Cast::date($data, 'cancelled_at'),
            userId: Cast::int($data, 'user_id'),
            items: Cast::objects($data, 'items', TransferItem::from(...)),
            sourceBranch: Cast::object($data, 'source_branch', Branch::from(...)),
            destinationBranch: Cast::object($data, 'destination_branch', Branch::from(...)),
            organizationId: Cast::int($data, 'organization_id'),
            createdAt: Cast::date($data, 'created_at'),
            updatedAt: Cast::date($data, 'updated_at'),
            raw: $data,
        );
    }

    /**
     * Whether its lines can still be changed.
     */
    public function isDraft(): bool
    {
        return $this->status === TransferStatus::Draft;
    }

    /**
     * Whether the stock is on its way: out of the source branch and not yet
     * into the destination.
     */
    public function isInTransit(): bool
    {
        return $this->status === TransferStatus::Dispatched;
    }

    /**
     * Whether it is history, which is to say it can no longer be cancelled.
     */
    public function isReceived(): bool
    {
        return $this->status === TransferStatus::Received;
    }
}
