<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Enums;

/**
 * Whether a rate is a percentage or a fixed sum.
 *
 * Mirrors the `adjustment_type` set of `GET /api/v1/enums`.
 */
enum AdjustmentType: string
{
    case Percent = 'percent';
    case Amount = 'amount';

    /**
     * The label IMS shows for this value.
     */
    public function label(): string
    {
        return match ($this) {
            self::Percent => 'Percentage',
            self::Amount => 'Fixed amount',
        };
    }
}
