<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Enums;

/**
 * Whether a count is still being taken or is on the record.
 *
 * Mirrors the `stock_take_status` set of `GET /api/v1/enums`.
 */
enum StockTakeStatus: string
{
    case Draft = 'draft';
    case Posted = 'posted';

    /**
     * The label IMS shows for this value.
     */
    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Counting',
            self::Posted => 'Posted',
        };
    }
}
