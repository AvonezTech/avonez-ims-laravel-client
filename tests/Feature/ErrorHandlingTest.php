<?php

declare(strict_types=1);

use AvonezImsClient\AvonezImsClient\Exceptions\ImsAuthenticationException;
use AvonezImsClient\AvonezImsClient\Exceptions\ImsAuthorizationException;
use AvonezImsClient\AvonezImsClient\Exceptions\ImsConnectionException;
use AvonezImsClient\AvonezImsClient\Exceptions\ImsException;
use AvonezImsClient\AvonezImsClient\Exceptions\ImsNotFoundException;
use AvonezImsClient\AvonezImsClient\Exceptions\ImsRateLimitException;
use AvonezImsClient\AvonezImsClient\Exceptions\ImsServerException;
use AvonezImsClient\AvonezImsClient\Exceptions\ImsValidationException;
use AvonezImsClient\AvonezImsClient\Http\ImsConnection;
use AvonezImsClient\AvonezImsClient\Tests\TestCase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

it('throws the exception that names the refusal', function (int $status, string $exception): void {
    fakeIms(['message' => 'No.'], $status);

    expect(fn () => ims()->categories()->list())->toThrow($exception);
})->with([
    [401, ImsAuthenticationException::class],
    [403, ImsAuthorizationException::class],
    [404, ImsNotFoundException::class],
    [422, ImsValidationException::class],
    [429, ImsRateLimitException::class],
    [500, ImsServerException::class],
    [503, ImsServerException::class],
    [418, ImsException::class],
]);

it('carries the field errors of a refused payload', function (): void {
    fakeIms('error-422', 422);

    try {
        ims()->categories()->create(['name' => '']);
        $this->fail('IMS refusal did not throw.');
    } catch (ImsValidationException $exception) {
        expect($exception->status())->toBe(422)
            ->and($exception->errors())->not->toBeEmpty()
            ->and($exception->getMessage())->not->toBeEmpty()
            ->and($exception->method())->toBe('POST')
            ->and($exception->url())->toBe(TestCase::URL.'/api/v1/categories')
            ->and($exception->body())->toHaveKey('message');
    }
});

it('states the sale IMS refused on a disagreement over the total', function (): void {
    fakeIms([
        'message' => 'This sale comes to 310.00 USD, not 300.00. Nothing has been recorded.',
        'errors' => ['expected_total' => ['This sale comes to 310.00 USD, not 300.00.']],
    ], 422);

    try {
        ims()->forBranch(2)->sales()->create(['expected_total' => 300]);
        $this->fail('IMS refusal did not throw.');
    } catch (ImsValidationException $exception) {
        expect($exception->errorFor('expected_total'))->toContain('310.00')
            ->and($exception->errorFor('nothing_like_this'))->toBeNull();
    }
});

it('reads the wait and the allowance off a rate limit', function (): void {
    fakeIms(['message' => 'Too many.'], 429, [
        'Retry-After' => '30',
        'X-RateLimit-Limit' => '600',
        'X-RateLimit-Remaining' => '0',
    ]);

    try {
        ims()->categories()->list();
        $this->fail('IMS rate limit did not throw.');
    } catch (ImsRateLimitException $exception) {
        expect($exception->retryAfter())->toBe(30)
            ->and($exception->limit())->toBe(600)
            ->and($exception->remaining())->toBe(0);
    }
});

it('throws a connection exception when the request never arrives', function (): void {
    Http::fake(fn () => throw new ConnectionException('Could not resolve host.'));

    try {
        ims()->categories()->list();
        $this->fail('A failed connection did not throw.');
    } catch (ImsConnectionException $exception) {
        expect($exception->status())->toBe(0)
            ->and($exception->getMessage())->toContain('Could not reach IMS');
    }
});

describe('lenient mode', function (): void {
    it('answers null and keeps the reason rather than throwing', function (): void {
        fakeIms(['message' => 'Category 99 does not exist in this business.'], 404);

        $categories = ims()->categories()->lenient();

        expect($categories->find(99))->toBeNull()
            ->and($categories->failure()?->status())->toBe(404)
            ->and($categories->failure()?->isNotFound())->toBeTrue()
            ->and($categories->failure()?->message())->toContain('does not exist')
            ->and($categories->failure()?->exception())->toBeInstanceOf(ImsNotFoundException::class);
    });

    it('answers an empty page for a list', function (): void {
        fakeIms(['message' => 'No.'], 500);

        $categories = ims()->categories()->lenient();
        $page = $categories->list();

        expect($page->data)->toBe([])
            ->and($page->count())->toBe(0)
            ->and($page->meta->total)->toBe(0)
            ->and($page->hasMorePages())->toBeFalse()
            ->and($categories->failure()?->isServerError())->toBeTrue();
    });

    it('answers an empty collection for a lazy walk', function (): void {
        fakeIms(['message' => 'No.'], 500);

        expect(ims()->categories()->lenient()->lazy()->all())->toBe([]);
    });

    it('states the field errors of a refusal', function (): void {
        fakeIms('error-422', 422);

        $categories = ims()->categories()->lenient();
        $categories->create(['name' => '']);

        expect($categories->failure()?->isValidation())->toBeTrue()
            ->and($categories->failure()?->errors())->not->toBeEmpty();
    });

    it('clears the last failure once a call goes through', function (): void {
        fakeImsSequence([
            Http::response(['message' => 'No.'], 404),
            Http::response(imsFixture('category')),
        ]);

        $categories = ims()->categories()->lenient();

        $categories->find(99);
        expect($categories->failure())->not->toBeNull();

        $categories->find(4);
        expect($categories->failure())->toBeNull();
    });

    it('comes from the configuration as readily as from the call', function (): void {
        config()->set('avonez-ims-laravel-client.throw', false);
        app()->forgetInstance(ImsConnection::class);
        app()->forgetInstance(AvonezImsClient\AvonezImsClient\AvonezImsClient::class);

        fakeIms(['message' => 'No.'], 404);

        expect(ims()->categories()->find(99))->toBeNull();
    });

    it('can be switched back on for one call', function (): void {
        config()->set('avonez-ims-laravel-client.throw', false);
        app()->forgetInstance(ImsConnection::class);
        app()->forgetInstance(AvonezImsClient\AvonezImsClient\AvonezImsClient::class);

        fakeIms(['message' => 'No.'], 404);

        expect(fn () => ims()->categories()->throwing()->find(99))
            ->toThrow(ImsNotFoundException::class);
    });

    it('answers null rather than throwing when the request never arrives', function (): void {
        Http::fake(fn () => throw new ConnectionException('Could not resolve host.'));

        $categories = ims()->categories()->lenient();

        expect($categories->find(1))->toBeNull()
            ->and($categories->failure()?->isConnectionError())->toBeTrue()
            ->and($categories->failure()?->status())->toBe(0);
    });
});

it('checks the key without throwing, whatever the configuration says', function (): void {
    fakeIms(['message' => 'That API key is not valid.'], 401);

    expect(ims()->me()->check())->toBeFalse();
});

it('confirms a working key', function (): void {
    fakeIms('me');

    expect(ims()->me()->check())->toBeTrue();
});
