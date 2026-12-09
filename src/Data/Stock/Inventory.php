<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Data\Stock;

use AvonezImsClient\AvonezImsClient\Data\Catalogue\Product;
use AvonezImsClient\AvonezImsClient\Data\Catalogue\ProductVariant;
use AvonezImsClient\AvonezImsClient\Data\People\Supplier;
use AvonezImsClient\AvonezImsClient\Data\Shared\Money;
use AvonezImsClient\AvonezImsClient\Data\Storage\InventoryLocation;
use AvonezImsClient\AvonezImsClient\Support\Cast;
use AvonezImsClient\AvonezImsClient\Support\Concerns\HasRawPayload;
use Carbon\CarbonImmutable;

/**
 * A batch: a quantity of one product that arrived together, at one cost, from
 * one supplier, going off on one date.
 *
 * A batch is where stock actually lives. It is opened by a purchase line, or by
 * hand for stock that arrived without a purchase behind it. `measurementUnit`
 * is the unit it is held in, and every later movement of it converts to that.
 * An empty batch is history worth reading, not a row to hide.
 *
 * `stockValue` carries IMS's own note on whether the cost is known: a batch
 * nobody costed is unknown rather than free.
 */
final readonly class Inventory
{
    use HasRawPayload;

    /**
     * @param  list<InventoryLog>  $logs
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public readonly int $id,
        public readonly ?string $internalIdentifier,
        public readonly ?int $productId,
        public readonly ?int $productVariantId,
        public readonly ?int $supplierId,
        public readonly ?int $purchaseItemId,
        public readonly ?int $inventoryLocationId,
        public readonly ?string $initialQuantity,
        public readonly ?string $currentQuantity,
        public readonly ?string $measurementUnit,
        public readonly ?string $measurementUnitSymbol,
        public readonly ?string $quantityInBaseUnit,
        public readonly ?string $baseMeasurementUnit,
        public readonly ?string $unitCost,
        public readonly ?string $costCurrency,
        public readonly ?string $costMeasurementUnit,
        public readonly ?Money $stockValue,
        public readonly ?CarbonImmutable $expiresAt,
        public readonly bool $isExpired,
        public readonly ?Product $product,
        public readonly ?ProductVariant $productVariant,
        public readonly ?Supplier $supplier,
        public readonly ?InventoryLocation $location,
        /** Only filled where you asked with include(inventoryLogs). */
        public readonly array $logs,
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
            internalIdentifier: Cast::string($data, 'internal_identifier'),
            productId: Cast::int($data, 'product_id'),
            productVariantId: Cast::int($data, 'product_variant_id'),
            supplierId: Cast::int($data, 'supplier_id'),
            purchaseItemId: Cast::int($data, 'purchase_item_id'),
            inventoryLocationId: Cast::int($data, 'inventory_location_id'),
            initialQuantity: Cast::string($data, 'initial_quantity'),
            currentQuantity: Cast::string($data, 'current_quantity'),
            measurementUnit: Cast::string($data, 'measurement_unit'),
            measurementUnitSymbol: Cast::string($data, 'measurement_unit_symbol'),
            quantityInBaseUnit: Cast::string($data, 'quantity_in_base_unit'),
            baseMeasurementUnit: Cast::string($data, 'base_measurement_unit'),
            unitCost: Cast::string($data, 'unit_cost'),
            costCurrency: Cast::string($data, 'cost_currency'),
            costMeasurementUnit: Cast::string($data, 'cost_measurement_unit'),
            stockValue: Cast::object($data, 'stock_value', Money::from(...)),
            expiresAt: Cast::date($data, 'expires_at'),
            isExpired: Cast::bool($data, 'is_expired'),
            product: Cast::object($data, 'product', Product::from(...)),
            productVariant: Cast::object($data, 'product_variant', ProductVariant::from(...)),
            supplier: Cast::object($data, 'supplier', Supplier::from(...)),
            location: Cast::object($data, 'location', InventoryLocation::from(...)),
            logs: Cast::objects($data, 'logs', InventoryLog::from(...)),
            organizationId: Cast::int($data, 'organization_id'),
            branchId: Cast::int($data, 'branch_id'),
            createdAt: Cast::date($data, 'created_at'),
            updatedAt: Cast::date($data, 'updated_at'),
            raw: $data,
        );
    }

    /**
     * Whether anything is left in it.
     */
    public function hasStock(): bool
    {
        return is_numeric($this->currentQuantity) && (float) $this->currentQuantity > 0.0;
    }

    /**
     * Whether nobody has put it on a shelf yet.
     */
    public function isUnallocated(): bool
    {
        return $this->inventoryLocationId === null;
    }
}
