---
name: avonez-ims-laravel-client-development
description: >
  Configure and apply the Avonez Ims Laravel Client package in Laravel applications.
license: MIT
metadata:
  author: AvonezTech
---

# Avonez Ims Laravel Client

Use this skill when a Laravel application needs to read from or write to an
Avonez IMS through the `avonez-tech/avonez-laravel-ims-client` package.

## Primary Goal

- apply the `avonez-tech/avonez-laravel-ims-client` package's public API in the smallest correct way

## Workflow

### 1. Inspect the Laravel app context

- confirm the app is a Laravel project (`^12.0` or `^13.0`, PHP `^8.3`)
- check whether `config/avonez-ims-laravel-client.php` is published and whether `IMS_URL` and `IMS_TOKEN` are set
- inspect the target code paths where IMS data is needed

### 2. Configure the connection

```bash
composer require avonez-tech/avonez-laravel-ims-client
php artisan vendor:publish --tag="avonez-ims-laravel-client-config"
```

- Guzzle 7.9+ and 8 are supported where the Laravel version permits them; if a
  lock file prevents installation, add `--with-all-dependencies` to the require command

```dotenv
IMS_URL=https://ims.test
IMS_TOKEN=ims_your_api_key_here
```

- `IMS_TOKEN` is the only required value; everything else has a default
- optional: `IMS_BRANCH`, `IMS_USER`, `IMS_PREFIX`, `IMS_TIMEOUT`, `IMS_CONNECT_TIMEOUT`,
  `IMS_THROW`, `IMS_RETRY_TIMES`, `IMS_RETRY_SLEEP`, `IMS_CACHE`, `IMS_CACHE_STORE`,
  `IMS_CACHE_PREFIX`, `IMS_CACHE_TTL`, `IMS_PER_PAGE`
- publish tags: `avonez-ims-laravel-client` and `avonez-ims-laravel-client-config` (same files)
- the package registers no routes, migrations, views or commands

### 3. Apply the package's public API

Reach the client through the `Ims` facade, the `AvonezImsClient` facade, or by
injecting `AvonezImsClient\AvonezImsClient\AvonezImsClient`.

```php
use AvonezImsClient\AvonezImsClient\Facades\Ims;

$products = Ims::products()->list();              // one page
$product = Ims::products()->findBySku('SW-750');  // or find(), findByExternalId()
```

One helper per entity, each reached by a method on the client:

- getting started: `me()`, `branches()`, `measurementUnits()`, `currencies()`, `settings()`, `enums()`
- catalogue: `categories()`, `brands()`, `productTypes()`, `products()`, `productVariants()`, `subItems()`, `recipes()`, `bundles()`
- people: `customers()`, `suppliers()`
- where stock is kept: `storageAreas()`, `inventoryLocations()`
- charges, taxes, discounts: `taxes()`, `charges()`, `discounts()`
- stock: `stock()`, `inventories()`
- selling: `sales()`, `saleReturns()`
- buying: `purchases()`, `purchaseReturns()`
- money: `payments()`
- moving stock between branches: `transfers()`
- counting stock: `stockTakes()`
- reports: `reports()`

Most helpers carry `list()`, `all()`, `lazy()`, `each()`, `since()`, `search()`,
`find()`, `findByExternalId()`, `create()`, `update()`, `delete()` and `restore()`.

Shape a call with a method that answers a new client, so nothing leaks into the next call:

```php
Ims::forBranch(2)->sales()->create($payload);   // branch-scoped work
Ims::acrossBusiness()->stock()->all();          // whole business
Ims::asUser(3)->inventories()->adjust(1, 98);   // attribute the movement
Ims::withToken($tenant->ims_key)->me()->get();  // multi-tenant
Ims::perPage(200)->products()->lazy();          // page size while walking
Ims::fresh()->settings()->all();                // skip the cache
```

Build queries with `Query`, or pass a plain array:

```php
use AvonezImsClient\AvonezImsClient\Support\Query;

Ims::products()->list(
    Query::make()->filter('category_id', 4)->include('brand')->sort('-updated_at')->perPage(100)
);
```

### 4. Handle refusals

A refusal throws by default, typed: `ImsValidationException` (422, with
`errors()` and `errorFor()`), `ImsAuthenticationException`,
`ImsAuthorizationException`, `ImsNotFoundException`, `ImsRateLimitException`
(with `retryAfter()`), `ImsServerException`, `ImsConnectionException`,
`ImsConfigurationException` — all extending `ImsException`.

For a queue job that should record a failure rather than blow up:

```php
$helper = Ims::lenient()->categories();

$category = $helper->find(99);          // null
$helper->failure()?->isNotFound();      // true
$helper->failure()?->errors();          // field errors on a 422
```

Set `IMS_THROW=false` to make that the application default.

### 5. Walk large sets and sync

```php
Ims::products()->each(fn ($product) => /* ... */);       // follows links.next, one page in memory
foreach (Ims::products()->since($lastSyncedAt) as $p) {} // only what changed
```

Use `all()` only for small reference lists: it asks IMS for everything in one answer.

### 6. Test the integration in the consuming app

The client goes through Laravel's HTTP client, so fake it:

```php
use Illuminate\Support\Facades\Http;

Http::fake([
    'https://ims.test/*' => Http::response(['data' => [['id' => 1, 'name' => 'Drink']]]),
]);

expect(Ims::categories()->list()->first()->name)->toBe('Drink');
```

## Rules, References, and Templates

Read before executing:

- `README.md` — configuration table, helper map, errors, caching, pagination
- `config/avonez-ims-laravel-client.php` — every setting, commented
- `src/AvonezImsClient.php` — the shaping methods and every helper accessor
- `src/Support/Query.php` — the query builder
- `src/Enums/` — IMS's vocabularies as PHP enums

## Examples

- A till posting a sale: `Ims::forBranch($branch)->asUser($user)->sales()->create($payload)`, then surface `$result->warnings` — a sale is never refused for want of stock, and IMS says what it had to make up.
- A nightly catalogue sync: `Ims::products()->since($lastRun)` into an upsert, keying on `external_id` so IMS stays the system of record.
- A stock dashboard: `Ims::forBranch($branch)->stock()->low()` beside `Ims::reports()->profitLoss(from: $start, until: $end)`.

## Anti-patterns

- do not build IMS requests by hand with `Http::` — use the helpers, so the token, branch, retries and caching are handled in one place
- do not read a figure as a float and round it: IMS sends money as strings, and `null` means unknowable, not zero
- do not treat `find()` as live-only: IMS returns soft-deleted records, so check `isTrashed()`
- do not call `all()` on a catalogue — use `lazy()` or `each()`
- do not cache IMS answers yourself: the reference endpoints are already cached, and nothing that moves should be
- do not document package internals here; keep the skill focused on adoption in Laravel apps
