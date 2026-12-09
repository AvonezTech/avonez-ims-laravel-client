<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Enums;

/**
 * Which way the money went.
 *
 * Mirrors the `payment_direction` set of `GET /api/v1/enums`.
 */
enum PaymentDirection: string
{
    case Received = 'received';
    case Paid = 'paid';

    /**
     * The label IMS shows for this value.
     */
    public function label(): string
    {
        return match ($this) {
            self::Received => 'Received',
            self::Paid => 'Paid',
        };
    }
}
