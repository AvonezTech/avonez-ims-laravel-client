<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Data\Buying;

use AvonezImsClient\AvonezImsClient\Data\Money\Payment;
use AvonezImsClient\AvonezImsClient\Data\People\Supplier;
use AvonezImsClient\AvonezImsClient\Data\Shared\Billing;
use AvonezImsClient\AvonezImsClient\Data\Shared\Settlement;
use AvonezImsClient\AvonezImsClient\Support\Cast;
use AvonezImsClient\AvonezImsClient\Support\Concerns\HasRawPayload;
use Carbon\CarbonImmutable;

/**
 * Goods sent back to a supplier.
 *
 * The money comes back the way a sale return's does — each line gives back its
 * share of what it was charged, scaled by how much went back. The stock is
 * where the two differ: this takes stock out of the batch the delivery opened.
 */
final readonly class PurchaseReturn
{
    use HasRawPayload;

    /**
     * @param  list<PurchaseReturnItem>  $items
     * @param  list<Payment>  $payments
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public readonly int $id,
        public readonly ?string $reference,
        public readonly ?int $purchaseId,
        public readonly ?int $supplierId,
        public readonly ?int $userId,
        public readonly ?string $reason,
        public readonly ?CarbonImmutable $returnedAt,
        public readonly ?Billing $billing,
        public readonly ?Settlement $settlement,
        public readonly array $items,
        public readonly array $payments,
        public readonly ?Supplier $supplier,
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
            reference: Cast::string($data, 'reference'),
            purchaseId: Cast::int($data, 'purchase_id'),
            supplierId: Cast::int($data, 'supplier_id'),
            userId: Cast::int($data, 'user_id'),
            reason: Cast::string($data, 'reason'),
            returnedAt: Cast::date($data, 'returned_at'),
            billing: Cast::object($data, 'billing', Billing::from(...)),
            settlement: Cast::object($data, 'settlement', Settlement::from(...)),
            items: Cast::objects($data, 'items', PurchaseReturnItem::from(...)),
            payments: Cast::objects($data, 'payments', Payment::from(...)),
            supplier: Cast::object($data, 'supplier', Supplier::from(...)),
            organizationId: Cast::int($data, 'organization_id'),
            branchId: Cast::int($data, 'branch_id'),
            createdAt: Cast::date($data, 'created_at'),
            updatedAt: Cast::date($data, 'updated_at'),
            raw: $data,
        );
    }
}
