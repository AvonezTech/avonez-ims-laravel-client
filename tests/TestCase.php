<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Tests;

use AvonezImsClient\AvonezImsClient\AvonezImsClientServiceProvider;
use Illuminate\Foundation\Application;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    /**
     * The URL and key the suite pretends IMS lives at. Nothing in the suite
     * ever reaches a real IMS: every answer is faked.
     */
    public const string URL = 'https://ims.example.test';

    public const string TOKEN = 'ims_testsuitekeyonly';

    protected function getPackageProviders($app): array
    {
        return [
            AvonezImsClientServiceProvider::class,
        ];
    }

    /**
     * @param  Application  $app
     */
    protected function defineEnvironment($app): void
    {
        $app['config']->set('avonez-ims-laravel-client.url', self::URL);
        $app['config']->set('avonez-ims-laravel-client.token', self::TOKEN);
        $app['config']->set('avonez-ims-laravel-client.retry.times', 1);
        $app['config']->set('avonez-ims-laravel-client.retry.sleep', 0);
        $app['config']->set('avonez-ims-laravel-client.cache.enabled', false);
        $app['config']->set('cache.default', 'array');
    }
}
