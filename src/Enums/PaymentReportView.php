<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Enums;

/**
 * How the payments report arranges money in and out.
 */
enum PaymentReportView: string
{
    /** By how it was paid. The default. */
    case Method = 'method';

    /** By who it was with. */
    case Party = 'party';

    /** By how overdue it is. */
    case Ageing = 'ageing';

    public function label(): string
    {
        return match ($this) {
            self::Method => 'Method',
            self::Party => 'Party',
            self::Ageing => 'Ageing',
        };
    }
}
