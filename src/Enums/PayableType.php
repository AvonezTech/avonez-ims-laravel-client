<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Enums;

/**
 * The kind of document a payment is against.
 *
 * Mirrors the `payable_type` set of `GET /api/v1/enums`.
 */
enum PayableType: string
{
    case Sale = 'sale';
    case Purchase = 'purchase';
    case SaleReturn = 'sale-return';
    case PurchaseReturn = 'purchase-return';

    /**
     * The label IMS shows for this value.
     */
    public function label(): string
    {
        return match ($this) {
            self::Sale => 'Sale',
            self::Purchase => 'Purchase',
            self::SaleReturn => 'Sale return',
            self::PurchaseReturn => 'Purchase return',
        };
    }
}
