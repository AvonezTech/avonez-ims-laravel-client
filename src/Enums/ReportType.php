<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Enums;

/**
 * The seven business reports IMS will read.
 *
 * Mirrors the keys of `GET /api/v1/reports`.
 */
enum ReportType: string
{
    case Sales = 'sales';
    case Purchases = 'purchases';
    case ProfitLoss = 'profit-loss';
    case Inventory = 'inventory';
    case Payments = 'payments';
    case Customers = 'customers';
    case Suppliers = 'suppliers';

    /**
     * The title IMS gives it.
     */
    public function label(): string
    {
        return match ($this) {
            self::Sales => 'Sales',
            self::Purchases => 'Purchases',
            self::ProfitLoss => 'Profit & loss',
            self::Inventory => 'Inventory',
            self::Payments => 'Payments',
            self::Customers => 'Customers',
            self::Suppliers => 'Suppliers',
        };
    }
}
