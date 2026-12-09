<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Enums;

/**
 * Whether a discount applies by itself or needs its code quoting.
 *
 * Mirrors the `discount_application` set of `GET /api/v1/enums`.
 */
enum DiscountApplication: string
{
    case Automatic = 'automatic';
    case Code = 'code';

    /**
     * The label IMS shows for this value.
     */
    public function label(): string
    {
        return match ($this) {
            self::Automatic => 'Applied automatically',
            self::Code => 'Requires a code',
        };
    }
}
