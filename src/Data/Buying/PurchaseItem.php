<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Data\Buying;

use AvonezImsClient\AvonezImsClient\Data\Catalogue\Product;
use AvonezImsClient\AvonezImsClient\Data\Catalogue\ProductVariant;
use AvonezImsClient\AvonezImsClient\Data\Shared\Billing;
use AvonezImsClient\AvonezImsClient\Data\Stock\Inventory;
use AvonezImsClient\AvonezImsClient\Support\Cast;
use AvonezImsClient\AvonezImsClient\Support\Concerns\HasRawPayload;
use Carbon\CarbonImmutable;

/**
 * One line of a purchase, and so one batch.
 *
 * Each line opens a batch holding what it bought, costing what it paid,
 * expiring when it says and sitting where it puts it. That is why `unitPrice`
 * is required on a purchase line and optional on a sale line: an uncosted batch
 * is a hole in every profit figure afterwards.
 *
 * `inventoryLocationId` is the shelf the batch goes on. It is optional — a
 * batch with no shelf is unallocated, and it can be relocated later.
 */
final readonly class PurchaseItem
{
    use HasRawPayload;

    /**
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public readonly int $id,
        public readonly ?int $purchaseId,
        public readonly ?int $productId,
        public readonly ?int $productVariantId,
        public readonly ?int $supplierId,
        public readonly ?int $inventoryLocationId,
        public readonly ?int $inventoryId,
        public readonly ?string $quantity,
        public readonly ?string $measurementUnit,
        public readonly ?string $measurementUnitSymbol,
        public readonly ?string $unitPrice,
        public readonly ?string $returnedQuantity,
        public readonly ?string $returnableQuantity,
        public readonly ?Billing $billing,
        public readonly ?CarbonImmutable $expiresAt,
        public readonly ?Product $product,
        public readonly ?ProductVariant $productVariant,
        public readonly ?Inventory $inventory,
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
            purchaseId: Cast::int($data, 'purchase_id'),
            productId: Cast::int($data, 'product_id'),
            productVariantId: Cast::int($data, 'product_variant_id'),
            supplierId: Cast::int($data, 'supplier_id'),
            inventoryLocationId: Cast::int($data, 'inventory_location_id'),
            inventoryId: Cast::int($data, 'inventory_id'),
            quantity: Cast::string($data, 'quantity'),
            measurementUnit: Cast::string($data, 'measurement_unit'),
            measurementUnitSymbol: Cast::string($data, 'measurement_unit_symbol'),
            unitPrice: Cast::string($data, 'unit_price'),
            returnedQuantity: Cast::string($data, 'returned_quantity'),
            returnableQuantity: Cast::string($data, 'returnable_quantity'),
            billing: Cast::object($data, 'billing', Billing::from(...)),
            expiresAt: Cast::date($data, 'expires_at'),
            product: Cast::object($data, 'product', Product::from(...)),
            productVariant: Cast::object($data, 'product_variant', ProductVariant::from(...)),
            inventory: Cast::object($data, 'inventory', Inventory::from(...)),
            organizationId: Cast::int($data, 'organization_id'),
            branchId: Cast::int($data, 'branch_id'),
            createdAt: Cast::date($data, 'created_at'),
            updatedAt: Cast::date($data, 'updated_at'),
            raw: $data,
        );
    }
}
