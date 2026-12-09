<?php

declare(strict_types=1);

use AvonezImsClient\AvonezImsClient\AvonezImsClient;

it('resolves the singleton', function () {
    expect(app(AvonezImsClient::class))->toBeInstanceOf(AvonezImsClient::class);
});

it('returns the same instance from the container', function () {
    expect(app(AvonezImsClient::class))->toBe(app(AvonezImsClient::class));
});

it('merges the package config', function () {
    expect(config('avonez-ims-laravel-client.placeholder'))->toBe('default');
});
