<?php

declare(strict_types=1);

use AvonezImsClient\AvonezImsClient\Http\ImsConnection;
use Illuminate\Support\Facades\Http;

beforeEach(function (): void {
    config()->set('avonez-ims-laravel-client.cache.enabled', true);
    config()->set('avonez-ims-laravel-client.cache.store', 'array');
    app()->forgetInstance(ImsConnection::class);
    app()->forgetInstance(AvonezImsClient\AvonezImsClient\AvonezImsClient::class);
});

it('reads a reference endpoint once and remembers it', function (): void {
    fakeIms('me');

    $client = ims();

    expect($client->me()->get()?->organization?->name)->toBe('Avonez Technology')
        ->and($client->me()->get()?->organization?->name)->toBe('Avonez Technology')
        ->and(Http::recorded())->toHaveCount(1);
});

it('caches each reference endpoint separately', function (): void {
    fakeImsSequence([
        Http::response(imsFixture('branches')),
        Http::response(imsFixture('currencies')),
    ]);

    $client = ims();

    $client->branches()->all();
    $client->currencies()->get();
    $client->branches()->all();
    $client->currencies()->get();

    expect(Http::recorded())->toHaveCount(2);
});

it('goes to IMS regardless when asked for a fresh answer', function (): void {
    fakeIms('me');

    $client = ims();

    $client->me()->get();
    $client->me()->fresh()->get();

    expect(Http::recorded())->toHaveCount(2);
});

it('refills the cache from a fresh answer', function (): void {
    fakeIms('me');

    $client = ims();

    $client->me()->fresh()->get();
    $client->me()->get();

    expect(Http::recorded())->toHaveCount(1);
});

it('forgets what it cached when told to', function (): void {
    fakeIms('me');

    $client = ims();

    $client->me()->get();
    $client->flushCache();
    $client->me()->get();

    expect(Http::recorded())->toHaveCount(2);
});

it('caches nothing that moves', function (string $call): void {
    fakeIms($call === 'stock' ? 'stock' : ($call === 'sales' ? 'sales' : 'inventories'));

    $client = ims();

    match ($call) {
        'stock' => [$client->stock()->levels(), $client->stock()->levels()],
        'sales' => [$client->sales()->list(), $client->sales()->list()],
        default => [$client->inventories()->list(), $client->inventories()->list()],
    };

    expect(Http::recorded())->toHaveCount(2);
})->with(['stock', 'sales', 'inventories']);

it('does not cache a refusal', function (): void {
    fakeImsSequence([
        Http::response(['message' => 'No.'], 500),
        Http::response(imsFixture('me')),
    ]);

    $client = ims()->lenient();

    expect($client->me()->get())->toBeNull()
        ->and($client->me()->get()?->organization?->name)->toBe('Avonez Technology')
        ->and(Http::recorded())->toHaveCount(2);
});

it('keys the cache by key and branch, so two tenants never share an answer', function (): void {
    fakeImsSequence([
        Http::response(imsFixture('me')),
        Http::response(imsFixture('me')),
        Http::response(imsFixture('me')),
    ]);

    $client = ims();

    $client->me()->get();
    $client->withToken('ims_anothertenantkey')->me()->get();
    $client->forBranch(3)->me()->get();
    $client->me()->get();

    expect(Http::recorded())->toHaveCount(3);
});

it('reads nothing from the cache when caching is off', function (): void {
    config()->set('avonez-ims-laravel-client.cache.enabled', false);
    app()->forgetInstance(ImsConnection::class);
    app()->forgetInstance(AvonezImsClient\AvonezImsClient\AvonezImsClient::class);

    fakeIms('me');

    $client = ims();

    $client->me()->get();
    $client->me()->get();

    expect(Http::recorded())->toHaveCount(2);
});
