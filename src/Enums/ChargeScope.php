<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Enums;

/**
 * Which documents a charge is made on.
 *
 * Mirrors the `charge_scope` set of `GET /api/v1/enums`.
 */
enum ChargeScope: string
{
    case Sales = 'sales';
    case Purchases = 'purchases';
    case Both = 'both';

    /**
     * The label IMS shows for this value.
     */
    public function label(): string
    {
        return match ($this) {
            self::Sales => 'Sales',
            self::Purchases => 'Purchases',
            self::Both => 'Sales and purchases',
        };
    }
}
