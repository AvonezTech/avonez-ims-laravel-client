<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Data\Selling;

use AvonezImsClient\AvonezImsClient\Data\Money\Payment;
use AvonezImsClient\AvonezImsClient\Data\People\Customer;
use AvonezImsClient\AvonezImsClient\Data\Shared\Billing;
use AvonezImsClient\AvonezImsClient\Data\Shared\Settlement;
use AvonezImsClient\AvonezImsClient\Support\Cast;
use AvonezImsClient\AvonezImsClient\Support\Concerns\HasRawPayload;
use Carbon\CarbonImmutable;

/**
 * Goods taken back off a sale.
 *
 * Returning is not voiding: the sale stands, and both documents read on the
 * record. A line may only be returned down to what is left of it.
 */
final readonly class SaleReturn
{
    use HasRawPayload;

    /**
     * @param  list<SaleReturnItem>  $items
     * @param  list<Payment>  $payments
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public readonly int $id,
        public readonly ?string $reference,
        public readonly ?int $saleId,
        public readonly ?int $customerId,
        public readonly ?int $userId,
        public readonly ?string $reason,
        public readonly ?CarbonImmutable $returnedAt,
        public readonly ?Billing $billing,
        public readonly ?Settlement $settlement,
        public readonly array $items,
        public readonly array $payments,
        public readonly ?Customer $customer,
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
            saleId: Cast::int($data, 'sale_id'),
            customerId: Cast::int($data, 'customer_id'),
            userId: Cast::int($data, 'user_id'),
            reason: Cast::string($data, 'reason'),
            returnedAt: Cast::date($data, 'returned_at'),
            billing: Cast::object($data, 'billing', Billing::from(...)),
            settlement: Cast::object($data, 'settlement', Settlement::from(...)),
            items: Cast::objects($data, 'items', SaleReturnItem::from(...)),
            payments: Cast::objects($data, 'payments', Payment::from(...)),
            customer: Cast::object($data, 'customer', Customer::from(...)),
            organizationId: Cast::int($data, 'organization_id'),
            branchId: Cast::int($data, 'branch_id'),
            createdAt: Cast::date($data, 'created_at'),
            updatedAt: Cast::date($data, 'updated_at'),
            raw: $data,
        );
    }
}
