<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Enums;

/**
 * What a document still owes, worked out rather than stored.
 *
 * Mirrors the `payment_state` set of `GET /api/v1/enums`.
 */
enum PaymentState: string
{
    case Unpaid = 'unpaid';
    case PartiallyPaid = 'partially-paid';
    case Paid = 'paid';
    case Overpaid = 'overpaid';
    case NothingDue = 'nothing-due';

    /**
     * The label IMS shows for this value.
     */
    public function label(): string
    {
        return match ($this) {
            self::Unpaid => 'Unpaid',
            self::PartiallyPaid => 'Part paid',
            self::Paid => 'Paid',
            self::Overpaid => 'Overpaid',
            self::NothingDue => 'Nothing due',
        };
    }
}
