<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient;

use AvonezImsClient\AvonezImsClient\Http\ImsConnection;
use Illuminate\Contracts\Config\Repository as ConfigRepository;
use Illuminate\Contracts\Container\Container;
use Illuminate\Http\Client\Factory as HttpFactory;
use Illuminate\Support\ServiceProvider;

class AvonezImsClientServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/avonez-ims-laravel-client.php', 'avonez-ims-laravel-client');

        $this->app->singleton(ImsConnection::class, function (Container $app): ImsConnection {
            /** @var ConfigRepository $config */
            $config = $app->make('config');

            /** @var array<string, mixed> $settings */
            $settings = $config->get('avonez-ims-laravel-client', []);

            /** @var array<string, mixed> $retry */
            $retry = is_array($settings['retry'] ?? null) ? $settings['retry'] : [];

            /** @var array<string, mixed> $cache */
            $cache = is_array($settings['cache'] ?? null) ? $settings['cache'] : [];

            return new ImsConnection(
                http: $app->make(HttpFactory::class),
                url: $this->asString($settings['url'] ?? null, ''),
                token: $this->asNullableString($settings['token'] ?? null),
                prefix: $this->asString($settings['prefix'] ?? null, 'api/v1'),
                branch: $this->asBranch($settings['branch'] ?? null),
                user: $this->asBranch($settings['user'] ?? null),
                timeout: $this->asInt($settings['timeout'] ?? null, 30),
                connectTimeout: $this->asInt($settings['connect_timeout'] ?? null, 10),
                throw: $this->asBool($settings['throw'] ?? null, true),
                retryTimes: max(1, $this->asInt($retry['times'] ?? null, 3)),
                retrySleep: max(0, $this->asInt($retry['sleep'] ?? null, 500)),
                cacheEnabled: $this->asBool($cache['enabled'] ?? null, true),
                cacheStore: $this->asNullableString($cache['store'] ?? null),
                cachePrefix: $this->asString($cache['prefix'] ?? null, 'avonez-ims'),
                cacheTtl: $this->asInt($cache['ttl'] ?? null, 3600),
            );
        });

        $this->app->singleton(AvonezImsClient::class, function (Container $app): AvonezImsClient {
            /** @var ConfigRepository $config */
            $config = $app->make('config');

            $perPage = $this->asInt($config->get('avonez-ims-laravel-client.per_page'), 100);

            return new AvonezImsClient(
                $app->make(ImsConnection::class),
                min(200, max(1, $perPage)),
            );
        });

        $this->app->alias(AvonezImsClient::class, 'avonez-ims');
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (! $this->app->runningInConsole()) {
            return;
        }

        $this->publishes([
            __DIR__.'/../config/avonez-ims-laravel-client.php' => config_path('avonez-ims-laravel-client.php'),
        ], ['avonez-ims-laravel-client', 'avonez-ims-laravel-client-config']);
    }

    private function asString(mixed $value, string $default): string
    {
        return is_scalar($value) && (string) $value !== '' ? (string) $value : $default;
    }

    private function asNullableString(mixed $value): ?string
    {
        return is_scalar($value) && (string) $value !== '' ? (string) $value : null;
    }

    private function asBranch(mixed $value): int|string|null
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_int($value)) {
            return $value;
        }

        return is_scalar($value) ? (string) $value : null;
    }

    private function asInt(mixed $value, int $default): int
    {
        return is_numeric($value) ? (int) $value : $default;
    }

    private function asBool(mixed $value, bool $default): bool
    {
        if ($value === null) {
            return $default;
        }

        return filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ?? $default;
    }
}
