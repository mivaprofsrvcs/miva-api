# Release Notes

## [Unreleased](https://github.com/mivaprofsrvcs/miva-api/compare/v3.0.0...HEAD)
- Added support for Guzzle 8: `guzzlehttp/guzzle` now accepts `^7.15.2 || ^8.0.1`.
- Raised the minimum Guzzle versions to 7.15.2 and 8.0.1, the first releases not affected by Guzzle's 2026 security advisories.
- Guzzle 8 validates the request options passed through `http_client` and requires string header values; review the [Guzzle 8 upgrade guide](https://github.com/guzzle/guzzle/blob/8.6/UPGRADING.md) if you pass custom Guzzle options.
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
