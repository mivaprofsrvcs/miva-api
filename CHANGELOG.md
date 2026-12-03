# Release Notes

## [v3.1.1](https://github.com/mivaprofsrvcs/miva-api/compare/v3.1.0...v3.1.1) - 2026-12-03
- Fixed queued API functions surviving a failed request. `send()` now clears the function list even when the request throws, such as on a connection error, so the functions are not resent with the next request on the same client. To retry a failed request, add its functions again.

## [v3.1.0](https://github.com/mivaprofsrvcs/miva-api/compare/v3.0.0...v3.1.0) - 2026-12-03
- Added support for Guzzle 8: `guzzlehttp/guzzle` now accepts `^7.15.2 || ^8.0.1`.
- Raised the minimum Guzzle versions to 7.15.2 and 8.0.1, the first releases not affected by Guzzle's 2026 security advisories.
- Guzzle 8 validates the request options passed through `http_client` and requires string header values; review the [Guzzle 8 upgrade guide](https://github.com/guzzle/guzzle/blob/8.6/UPGRADING.md) if you pass custom Guzzle options.
- Added `UnexpectedResponseException`, thrown when a response body isn't valid JSON. It extends `JsonSerializeException` and reports the HTTP status and content type, which were previously lost.
- A non-string `private_key` (such as `null`) now throws `InvalidValueException` when token authentication is used, instead of silently sending an unsigned token. An empty string still disables signing.
- Calling a function builder method before `func()` now throws `InvalidMethodCallException` instead of a PHP `Error`, and `params()` rejects parameter names that aren't non-empty strings with `InvalidValueException` instead of a `TypeError`.
- `getOptions()` now reports `binary_encoding` as `json` after switching back with `setBinaryEncoding('json')`.
- Excluded `.env.example` from the package archive.
- CI now tests PHP 8.3, 8.4, and 8.5 with both lowest (Guzzle 7) and highest (Guzzle 8) dependencies, and the dev dependency floors are raised to releases without security advisories.
- Documented Guzzle timeouts and Guzzle 8 changes for `http_client`, partial (206) responses, and non-JSON response errors in the readme.
- Added `CLAUDE.md`, which loads `AGENTS.md` for Claude Code.

## [v3.0.0](https://github.com/mivaprofsrvcs/miva-api/compare/v2.1.1...v3.0.0) - 2025-12-12
- Migrated HTTP layer to Guzzle 7.10.0 and removed the `pdeans/http` dependency.
- Added SSH authentication with `ssh_auth` options; SSH takes precedence over token auth when configured.
- Added request/response header support: `X-Miva-API-Timeout`, `X-Miva-API-Binary-Encoding`, `Range`, and `Content-Range` parsing for partial (206) responses.
- Expanded client options (`timeout`, `binary_encoding`, `range`, `ssh_auth`) with helper setters.
- Improved response handling with an `ErrorBag`, clearer success/error helpers, and preserved access to mixed iteration/operation results.
- Default headers now include `Accept: application/json` and a versioned `User-Agent`.
- Enforced strict types and PHP 8.3+ across source and tests.
- Added Pest feature test suite, PHPStan (level 8), and Laravel Pint in `--test` mode; introduced GitHub Actions CI running these checks.
