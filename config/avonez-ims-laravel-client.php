<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Where IMS is, and the key to reach it with
    |--------------------------------------------------------------------------
    |
    | The key decides which business the client reads and writes: call
    | AvonezImsClient::me() to see whose it is. Keep the token in .env and
    | out of version control.
    |
    */

    'url' => env('IMS_URL', 'https://ims.test'),

    'token' => env('IMS_TOKEN'),

    'prefix' => env('IMS_PREFIX', 'api/v1'),

    /*
    |--------------------------------------------------------------------------
    | The branch and user every request is attributed to
    |--------------------------------------------------------------------------
    |
    | IMS requires a branch on anything belonging to a single branch —
    | recording a sale, opening a batch, counting stock — and reads stock and
    | reports across the whole business without one. A branch is its id or
    | its slug.
    |
    | Set a default here where your application works in one branch. Override
    | per call with AvonezImsClient::forBranch(...) and ->asUser(...), which
    | never leak into the next call.
    |
    */

    'branch' => env('IMS_BRANCH'),

    'user' => env('IMS_USER'),

    /*
    |--------------------------------------------------------------------------
    | Timeouts
    |--------------------------------------------------------------------------
    */

    'timeout' => (int) env('IMS_TIMEOUT', 30),

    'connect_timeout' => (int) env('IMS_CONNECT_TIMEOUT', 10),

    /*
    |--------------------------------------------------------------------------
    | What to do when IMS refuses
    |--------------------------------------------------------------------------
    |
    | True throws a typed exception: ImsValidationException on a 422 with the
    | field errors on it, ImsRateLimitException on a 429 with the wait, and so
    | on, all extending ImsException.
    |
    | False answers null instead — or an empty page, where the call answers a
    | list — and keeps the reason on the helper's failure(). Either way you
    | can switch per call with ->lenient() and ->throwing().
    |
    */

    'throw' => (bool) env('IMS_THROW', true),

    /*
    |--------------------------------------------------------------------------
    | Retries
    |--------------------------------------------------------------------------
    |
    | Only what a second attempt could fix is retried: the key's allowance
    | running out (429), IMS itself failing (5xx), and a request that never
    | arrived. A refusal is never retried — a 422 is IMS's answer, and asking
    | again gets the same one.
    |
    | Where IMS sends a Retry-After, that is waited; otherwise the sleep below
    | doubles each attempt. Set times to 1 to retry nothing.
    |
    */

    'retry' => [
        'times' => (int) env('IMS_RETRY_TIMES', 3),
        'sleep' => (int) env('IMS_RETRY_SLEEP', 500),
    ],

    /*
    |--------------------------------------------------------------------------
    | Caching the reference endpoints
    |--------------------------------------------------------------------------
    |
    | Only what barely changes is ever cached: me, branches, currencies,
    | measurement units, settings, enums and the list of reports. Nothing that
    | moves — no stock, no document, no report figure — is cached at any
    | setting.
    |
    | Use ->fresh() on a helper to go to IMS regardless, or
    | AvonezImsClient::flushCache() after rotating a key or changing a
    | setting in IMS.
    |
    */

    'cache' => [
        'enabled' => (bool) env('IMS_CACHE', true),
        'store' => env('IMS_CACHE_STORE'),
        'prefix' => env('IMS_CACHE_PREFIX', 'avonez-ims'),
        'ttl' => (int) env('IMS_CACHE_TTL', 3600),
    ],

    /*
    |--------------------------------------------------------------------------
    | How big a page to ask for
    |--------------------------------------------------------------------------
    |
    | What lazy() and each() request as they walk. IMS allows up to 200.
    |
    */

    'per_page' => (int) env('IMS_PER_PAGE', 100),

];
