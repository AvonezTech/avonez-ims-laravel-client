<?php

declare(strict_types=1);

use AvonezImsClient\AvonezImsClient\AvonezImsClient;
use AvonezImsClient\AvonezImsClient\Tests\TestCase;
use GuzzleHttp\Promise\PromiseInterface;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;

uses(TestCase::class)->in(__DIR__);

/**
 * One of the captured answers from `tests/Fixtures`, decoded.
 *
 * Every fixture is a shape IMS really sends: most were captured from a live
 * IMS, and the rest are the documented examples from the API collection.
 *
 * @return array<string, mixed>
 */
function imsFixture(string $name): array
{
    $path = __DIR__.'/Fixtures/'.$name.'.json';

    expect($path)->toBeReadableFile();

    /** @var array<string, mixed> */
    return json_decode((string) file_get_contents($path), true, flags: JSON_THROW_ON_ERROR);
}

/**
 * Answer every IMS request with one body.
 *
 * Laravel adds a stub rather than replacing one, and the first stub that
 * matches wins — so call this once per test, and reach for fakeImsSequence()
 * where a test needs a second, different answer.
 *
 * @param  array<string, mixed>|string  $body  A fixture name, or a body of your own.
 */
function fakeIms(array|string $body = [], int $status = 200, array $headers = []): void
{
    $payload = is_string($body) ? imsFixture($body) : $body;

    Http::fake([
        TestCase::URL.'/*' => Http::response($payload, $status, $headers),
    ]);
}

/**
 * Answer a sequence of requests, in order — for walking pages, or for a retry.
 *
 * @param  list<PromiseInterface>  $responses  As made by Http::response().
 */
function fakeImsSequence(array $responses): void
{
    $sequence = Http::fakeSequence(TestCase::URL.'/*');

    foreach ($responses as $response) {
        $sequence->pushResponse($response);
    }
}

/**
 * The client under test, built from the suite's configuration.
 */
function ims(): AvonezImsClient
{
    return app(AvonezImsClient::class);
}

/**
 * The request IMS was sent, for asserting on method, URL, headers and body.
 */
function sentRequest(int $index = 0): Request
{
    $recorded = Http::recorded();

    expect($recorded)->toHaveCount(max($index + 1, count($recorded)));

    return $recorded[$index][0];
}

/**
 * Every URL the suite sent, in order.
 *
 * @return list<string>
 */
function sentUrls(): array
{
    return array_map(
        static fn (array $pair): string => $pair[0]->url(),
        Http::recorded()->all(),
    );
}
