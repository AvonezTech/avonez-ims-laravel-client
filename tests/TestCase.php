<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Tests;

use AvonezImsClient\AvonezImsClient\AvonezImsClientServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            AvonezImsClientServiceProvider::class,
        ];
    }
}
