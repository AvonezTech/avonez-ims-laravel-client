<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Data\Transfers;

use AvonezImsClient\AvonezImsClient\Data\Catalogue\Product;
use AvonezImsClient\AvonezImsClient\Data\Catalogue\ProductVariant;
use AvonezImsClient\AvonezImsClient\Data\Stock\Inventory;
use AvonezImsClient\AvonezImsClient\Support\Cast;
use AvonezImsClient\AvonezImsClient\Support\Concerns\HasRawPayload;

/**
 * One line of a branch transfer.
 *
 * A line names the batch it is taking from, because which batch is leaving is
 * not a thing to guess at: the cost and the expiry travel with it. The product,
 * the variant and the unit are taken from that batch rather than asked for
 * again.
 *
 * `destinationInventoryId` is the fresh batch the receive opened at the other
 * end.
 */
final readonly class TransferItem
{
    use HasRawPayload;

    /**
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public readonly int $id,
        public readonly ?int $inventoryTransferId,
        public readonly ?int $productId,
        public readonly ?int $productVariantId,
        public readonly ?int $sourceInventoryId,
        public readonly ?int $destinationInventoryId,
        public readonly ?string $quantity,
        public readonly ?string $measurementUnit,
        public readonly ?string $measurementUnitSymbol,
        public readonly ?Product $product,
        public readonly ?ProductVariant $productVariant,
        public readonly ?Inventory $sourceInventory,
        public readonly ?Inventory $destinationInventory,
        public readonly array $raw = [],
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function from(array $data): self
    {
        return new self(
            id: Cast::requiredInt($data, 'id'),
            inventoryTransferId: Cast::int($data, 'inventory_transfer_id'),
            productId: Cast::int($data, 'product_id'),
            productVariantId: Cast::int($data, 'product_variant_id'),
            sourceInventoryId: Cast::int($data, 'source_inventory_id'),
            destinationInventoryId: Cast::int($data, 'destination_inventory_id'),
            quantity: Cast::string($data, 'quantity'),
            measurementUnit: Cast::string($data, 'measurement_unit'),
            measurementUnitSymbol: Cast::string($data, 'measurement_unit_symbol'),
            product: Cast::object($data, 'product', Product::from(...)),
            productVariant: Cast::object($data, 'product_variant', ProductVariant::from(...)),
            sourceInventory: Cast::object($data, 'source_inventory', Inventory::from(...)),
            destinationInventory: Cast::object($data, 'destination_inventory', Inventory::from(...)),
            raw: $data,
        );
    }
}
