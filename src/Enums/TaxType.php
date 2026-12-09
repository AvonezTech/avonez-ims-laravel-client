<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Enums;

/**
 * The kind of tax registration a party holds.
 *
 * Mirrors the `tax_type` set of `GET /api/v1/enums`.
 */
enum TaxType: string
{
    case PAN = 'PAN';
    case VAT = 'VAT';
    case Other = 'OTHER';

    /**
     * The label IMS shows for this value.
     */
    public function label(): string
    {
        return match ($this) {
            self::PAN => 'PAN',
            self::VAT => 'VAT',
            self::Other => 'Other',
        };
    }
}
