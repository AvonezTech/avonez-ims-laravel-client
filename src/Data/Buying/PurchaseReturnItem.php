<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Data\Buying;

use AvonezImsClient\AvonezImsClient\Data\Shared\Billing;
use AvonezImsClient\AvonezImsClient\Support\Cast;
use AvonezImsClient\AvonezImsClient\Support\Concerns\HasRawPayload;
use Carbon\CarbonImmutable;

/**
 * One line going back to a supplier.
 *
 * It takes stock out of the batch the delivery opened, so a line can only go
 * back while the stock is still there. Selling it first and returning it
 * afterwards is not a return.
 */
final readonly class PurchaseReturnItem
{
    use HasRawPayload;

    /**
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public readonly int $id,
        public readonly ?int $purchaseReturnId,
        public readonly ?int $purchaseItemId,
        public readonly ?int $productId,
        public readonly ?int $productVariantId,
        public readonly ?int $inventoryId,
        public readonly ?string $quantity,
        public readonly ?string $measurementUnit,
        public readonly ?string $measurementUnitSymbol,
        public readonly ?string $unitPrice,
        public readonly ?Billing $billing,
        public readonly ?CarbonImmutable $returnedAt,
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
            purchaseReturnId: Cast::int($data, 'purchase_return_id'),
            purchaseItemId: Cast::int($data, 'purchase_item_id'),
            productId: Cast::int($data, 'product_id'),
            productVariantId: Cast::int($data, 'product_variant_id'),
            inventoryId: Cast::int($data, 'inventory_id'),
            quantity: Cast::string($data, 'quantity'),
            measurementUnit: Cast::string($data, 'measurement_unit'),
            measurementUnitSymbol: Cast::string($data, 'measurement_unit_symbol'),
            unitPrice: Cast::string($data, 'unit_price'),
            billing: Cast::object($data, 'billing', Billing::from(...)),
            returnedAt: Cast::date($data, 'returned_at'),
            organizationId: Cast::int($data, 'organization_id'),
            branchId: Cast::int($data, 'branch_id'),
            createdAt: Cast::date($data, 'created_at'),
            updatedAt: Cast::date($data, 'updated_at'),
            raw: $data,
        );
    }
}
