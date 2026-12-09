<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Enums;

/**
 * What moved a batch.
 *
 * Mirrors the `inventory_action` set of `GET /api/v1/enums`.
 */
enum InventoryAction: string
{
    case Opening = 'opening';
    case Increment = 'increment';
    case Decrement = 'decrement';
    case Adjustment = 'adjustment';
    case Sales = 'sales';
    case SalesReturn = 'sales-return';
    case PurchaseReturn = 'purchase-return';
    case Relocated = 'relocated';
    case TransferOut = 'transfer-out';
    case TransferIn = 'transfer-in';
    case Manufacture = 'manufacture';
    case Unaccounted = 'unaccounted';
    case Wastage = 'wastage';

    /**
     * The label IMS shows for this value.
     */
    public function label(): string
    {
        return match ($this) {
            self::Opening => 'Opening',
            self::Increment => 'Increment',
            self::Decrement => 'Decrement',
            self::Adjustment => 'Adjustment',
            self::Sales => 'Sales',
            self::SalesReturn => 'Sales Return',
            self::PurchaseReturn => 'Purchase Return',
            self::Relocated => 'Relocated',
            self::TransferOut => 'Transfer Out',
            self::TransferIn => 'Transfer In',
            self::Manufacture => 'Manufacture',
            self::Unaccounted => 'Unaccounted',
            self::Wastage => 'Wastage',
        };
    }
}
