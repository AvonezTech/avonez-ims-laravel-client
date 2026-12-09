<?php

declare(strict_types=1);

arch()->preset()->php();

arch()->preset()->security();

arch('it will not use dd(), ddd(), env(), or exit()')
    ->expect(['dd', 'ddd', 'env', 'exit'])
    ->each->not->toBeUsed();

arch('the package source declares strict types')
    ->expect('AvonezImsClient\AvonezImsClient')
    ->toUseStrictTypes();

arch('data objects cannot be changed once read')
    ->expect('AvonezImsClient\AvonezImsClient\Data')
    ->toBeReadonly();

arch('data objects are final')
    ->expect('AvonezImsClient\AvonezImsClient\Data')
    ->toBeFinal();

arch('enums are backed, so a value survives a round trip to IMS')
    ->expect('AvonezImsClient\AvonezImsClient\Enums')
    ->toBeStringBackedEnums();

arch('every exception the package throws is an ImsException')
    ->expect('AvonezImsClient\AvonezImsClient\Exceptions')
    ->toExtend('AvonezImsClient\AvonezImsClient\Exceptions\ImsException')
    ->ignoring('AvonezImsClient\AvonezImsClient\Exceptions\ImsException');

arch('every helper is an ApiHelper, so every one can be shaped the same way')
    ->expect('AvonezImsClient\AvonezImsClient\ApiHelpers')
    ->toExtend('AvonezImsClient\AvonezImsClient\ApiHelpers\ApiHelper')
    ->ignoring('AvonezImsClient\AvonezImsClient\ApiHelpers\ApiHelper');

arch('helpers are final')
    ->expect('AvonezImsClient\AvonezImsClient\ApiHelpers')
    ->toBeFinal()
    ->ignoring('AvonezImsClient\AvonezImsClient\ApiHelpers\ApiHelper');

arch('only the connection talks HTTP, so one place decides how IMS is called')
    ->expect(['Illuminate\Http\Client', 'Illuminate\Support\Facades\Http', 'GuzzleHttp'])
    // The service provider is the one other place: it hands the connection
    // the application's HTTP factory when it wires the client up.
    ->toOnlyBeUsedIn([
        'AvonezImsClient\AvonezImsClient\Http',
        'AvonezImsClient\AvonezImsClient\AvonezImsClientServiceProvider',
    ]);

arch('data objects never reach for the container or the connection')
    ->expect('AvonezImsClient\AvonezImsClient\Data')
    ->not->toUse([
        'AvonezImsClient\AvonezImsClient\Http',
        'Illuminate\Support\Facades',
    ]);

arch('helpers read IMS through the connection rather than building requests')
    ->expect('AvonezImsClient\AvonezImsClient\ApiHelpers')
    ->not->toUse(['Illuminate\Support\Facades\Http', 'GuzzleHttp']);
