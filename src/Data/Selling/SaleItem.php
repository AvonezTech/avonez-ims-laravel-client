<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Data\Selling;

use AvonezImsClient\AvonezImsClient\Data\Catalogue\Product;
use AvonezImsClient\AvonezImsClient\Data\Catalogue\ProductVariant;
use AvonezImsClient\AvonezImsClient\Data\Shared\Billing;
use AvonezImsClient\AvonezImsClient\Data\Stock\Inventory;
use AvonezImsClient\AvonezImsClient\Support\Cast;
use AvonezImsClient\AvonezImsClient\Support\Concerns\HasRawPayload;
use Carbon\CarbonImmutable;

/**
 * One line of a sale.
 *
 * A line names a product or variant, a bundle component, or a portion of
 * something. `inventoryId` is the batch it came out of: leave it off when
 * recording and IMS allocates first-expired-first-out across the branch's
 * batches, splitting into one recorded line per batch where it takes several —
 * so one requested item may come back as two lines.
 *
 * `returnableQuantity` is how much of it may still come back, which is what a
 * return is capped by.
 */
final readonly class SaleItem
{
    use HasRawPayload;

    /**
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public readonly int $id,
        public readonly ?int $saleId,
        public readonly ?int $productId,
        public readonly ?int $productVariantId,
        public readonly ?int $bundleId,
        public readonly ?string $bundleKey,
        public readonly ?int $subItemId,
        public readonly ?int $inventoryId,
        public readonly ?string $quantity,
        public readonly ?string $measurementUnit,
        public readonly ?string $measurementUnitSymbol,
        public readonly ?string $stockQuantity,
        public readonly ?string $unitPrice,
        public readonly ?string $cost,
        public readonly ?string $costCurrency,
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
            saleId: Cast::int($data, 'sale_id'),
            productId: Cast::int($data, 'product_id'),
            productVariantId: Cast::int($data, 'product_variant_id'),
            bundleId: Cast::int($data, 'bundle_id'),
            bundleKey: Cast::string($data, 'bundle_key'),
            subItemId: Cast::int($data, 'sub_item_id'),
            inventoryId: Cast::int($data, 'inventory_id'),
            quantity: Cast::string($data, 'quantity'),
            measurementUnit: Cast::string($data, 'measurement_unit'),
            measurementUnitSymbol: Cast::string($data, 'measurement_unit_symbol'),
            stockQuantity: Cast::string($data, 'stock_quantity'),
            unitPrice: Cast::string($data, 'unit_price'),
            cost: Cast::string($data, 'cost'),
            costCurrency: Cast::string($data, 'cost_currency'),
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
