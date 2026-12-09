<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \AvonezImsClient\AvonezImsClient\AvonezImsClient
 */
class AvonezImsClient extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \AvonezImsClient\AvonezImsClient\AvonezImsClient::class;
    }
}
