<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Enums;

/**
 * Why stock was written off.
 *
 * Mirrors the `wastage_reason` set of `GET /api/v1/enums`.
 */
enum WastageReason: string
{
    case Expired = 'expired';
    case Damaged = 'damaged';
    case Lost = 'lost';
    case Theft = 'theft';
    case Other = 'other';

    /**
     * The label IMS shows for this value.
     */
    public function label(): string
    {
        return match ($this) {
            self::Expired => 'Expired',
            self::Damaged => 'Damaged',
            self::Lost => 'Lost',
            self::Theft => 'Theft',
            self::Other => 'Other',
        };
    }
}
