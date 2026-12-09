<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Enums;

/**
 * How money moved.
 *
 * Mirrors the `payment_method` set of `GET /api/v1/enums`.
 */
enum PaymentMethod: string
{
    case Cash = 'cash';
    case Credit = 'credit';
    case Esewa = 'esewa';
    case Khalti = 'khalti';
    case Fonepay = 'fonepay';
    case BankTransfer = 'bank-transfer';
    case Cheque = 'cheque';
    case Card = 'card';

    /**
     * The label IMS shows for this value.
     */
    public function label(): string
    {
        return match ($this) {
            self::Cash => 'Cash',
            self::Credit => 'Credit',
            self::Esewa => 'eSewa',
            self::Khalti => 'Khalti',
            self::Fonepay => 'Fonepay',
            self::BankTransfer => 'Bank transfer',
            self::Cheque => 'Cheque',
            self::Card => 'Card',
        };
    }
}
