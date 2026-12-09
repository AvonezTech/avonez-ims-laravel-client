# Release Notes

## [Unreleased](https://github.com/avonez-tech/avonez-laravel-ims-client/compare/Namespace fix...HEAD)

## [Namespace fix](https://github.com/avonez-tech/avonez-laravel-ims-client/compare/v1.0.0...Namespace fix) - 2026-12-09

<!-- Release notes generated using configuration in .github/release.yml at main -->
**Full Changelog**: https://github.com/AvonezTech/avonez-laravel-ims-client/compare/v1.0.0...v1.0.1

## [v1.0.0](https://github.com/avonez-tech/avonez-laravel-ims-client/compare/...v1.0.0) - 2026-12-10

First release: a complete client for the Avonez IMS API.

### Added

- A client for the whole Avonez IMS API: one `ApiHelper` per entity, reached from
  `AvonezImsClient` or the shorter `Ims` facade — `me`, `branches`,
  `measurementUnits`, `currencies`, `settings`, `enums`, `categories`, `brands`,
  `productTypes`, `products`, `productVariants`, `subItems`, `recipes`, `bundles`,
  `customers`, `suppliers`, `storageAreas`, `inventoryLocations`, `taxes`,
  `charges`, `discounts`, `stock`, `inventories`, `sales`, `saleReturns`,
  `purchases`, `purchaseReturns`, `payments`, `transfers`, `stockTakes` and
  `reports`.
- Configuration for the server, the key and everything around them, every value
  readable from the environment: `IMS_URL`, `IMS_TOKEN`, `IMS_PREFIX`,
  `IMS_BRANCH`, `IMS_USER`, `IMS_TIMEOUT`, `IMS_CONNECT_TIMEOUT`, `IMS_THROW`,
  `IMS_RETRY_TIMES`, `IMS_RETRY_SLEEP`, `IMS_CACHE`, `IMS_CACHE_STORE`,
  `IMS_CACHE_PREFIX`, `IMS_CACHE_TTL` and `IMS_PER_PAGE`. Published under the
  `avonez-ims-laravel-client` and `avonez-ims-laravel-client-config` tags.
- Typed readonly data objects for everything IMS answers with, each keeping the
  untouched payload on `toArray()`, and each tolerant of a relation IMS did not
  load.
- IMS's vocabularies as string-backed PHP enums, with a value this package does
  not know yet reading as `null` rather than breaking.
- Immutable shaping on the client and on every helper: `forBranch()`,
  `acrossBusiness()`, `asUser()`, `withToken()`, `withUrl()`, `lenient()`,
  `throwing()`, `fresh()` and `perPage()`.
- A `Query` builder for IMS's filters, search, includes, sorting, paging,
  `updated_since`, date spans and soft-delete scopes.
- Auto-pagination: `lazy()` and `each()` follow `links.next` a page at a time,
  and `since()` walks only what changed.
- Typed exceptions for every refusal — validation, authentication,
  authorization, not found, rate limit, server, connection and configuration —
  all extending `ImsException`; or `lenient()` mode, which answers null and
  keeps the reason on `failure()`.
- Retries with backoff that honour `Retry-After`, and never retry an answer that
  would not change.
- Caching for the reference endpoints only, keyed by url, token and branch so two
  tenants never share an answer, with `fresh()` and `flushCache()`.
