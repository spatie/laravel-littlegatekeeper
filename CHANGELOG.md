# Changelog

All notable changes to `laravel-littlegatekeeper` will be documented in this file

## 2.0.7 - 2026-12-16

### What changed

- Reject non-string submitted login credentials as failed attempts instead of throwing a server error, by @mokshupadhyay in https://github.com/spatie/laravel-littlegatekeeper/pull/72.
- Support numeric configured usernames and passwords while keeping submitted credentials string-only and preserving timing-safe comparisons.
- Add regression coverage for malformed input, exact matching, and numeric configuration.

**Full changelog**: https://github.com/spatie/laravel-littlegatekeeper/compare/2.0.6...2.0.7

## 2.0.6 - 2026-02-21

Support Laravel 13

## 2.0.5 - 2025-03-21

### What's Changed

* Bump dependabot/fetch-metadata from 2.2.0 to 2.3.0 by @dependabot in https://github.com/spatie/laravel-littlegatekeeper/pull/55

**Full Changelog**: https://github.com/spatie/laravel-littlegatekeeper/compare/2.0.4...2.0.5

## 2.0.4 - 2024-12-11

### What's Changed

* Bump dependabot/fetch-metadata from 1.4.0 to 1.5.1 by @dependabot in https://github.com/spatie/laravel-littlegatekeeper/pull/44
* Bump dependabot/fetch-metadata from 1.5.1 to 1.6.0 by @dependabot in https://github.com/spatie/laravel-littlegatekeeper/pull/45
* Bump dependabot/fetch-metadata from 1.6.0 to 2.2.0 by @dependabot in https://github.com/spatie/laravel-littlegatekeeper/pull/52

**Full Changelog**: https://github.com/spatie/laravel-littlegatekeeper/compare/2.0.3...2.0.4

## 2.0.3 - 2023-05-05

### What's Changed

- Bump dependabot/fetch-metadata from 1.3.6 to 1.4.0 by @dependabot in https://github.com/spatie/laravel-littlegatekeeper/pull/42
- Fix vulnerability to timing attacks  by @felixdorn in https://github.com/spatie/laravel-littlegatekeeper/pull/43

### New Contributors

- @felixdorn made their first contribution in https://github.com/spatie/laravel-littlegatekeeper/pull/43

**Full Changelog**: https://github.com/spatie/laravel-littlegatekeeper/compare/2.0.2...2.0.3

## 2.0.2 - 2023-04-05

### What's Changed

- Bump dependabot/fetch-metadata from 1.1.1 to 1.2.0 by @dependabot in https://github.com/spatie/laravel-littlegatekeeper/pull/26
- Bump dependabot/fetch-metadata from 1.2.0 to 1.2.1 by @dependabot in https://github.com/spatie/laravel-littlegatekeeper/pull/27
- Bump dependabot/fetch-metadata from 1.2.1 to 1.3.0 by @dependabot in https://github.com/spatie/laravel-littlegatekeeper/pull/29
- Bump dependabot/fetch-metadata from 1.3.0 to 1.3.1 by @dependabot in https://github.com/spatie/laravel-littlegatekeeper/pull/32
- Bump dependabot/fetch-metadata from 1.3.1 to 1.3.3 by @dependabot in https://github.com/spatie/laravel-littlegatekeeper/pull/33
- Bump dependabot/fetch-metadata from 1.3.3 to 1.3.4 by @dependabot in https://github.com/spatie/laravel-littlegatekeeper/pull/34
- Bump dependabot/fetch-metadata from 1.3.4 to 1.3.5 by @dependabot in https://github.com/spatie/laravel-littlegatekeeper/pull/37
- Refactor tests to Pest by @alexmanase in https://github.com/spatie/laravel-littlegatekeeper/pull/38
- Laravel 10.x Compatibility by @laravel-shift in https://github.com/spatie/laravel-littlegatekeeper/pull/39
- Bump dependabot/fetch-metadata from 1.3.5 to 1.3.6 by @dependabot in https://github.com/spatie/laravel-littlegatekeeper/pull/40

### New Contributors

- @dependabot made their first contribution in https://github.com/spatie/laravel-littlegatekeeper/pull/26
- @alexmanase made their first contribution in https://github.com/spatie/laravel-littlegatekeeper/pull/38
- @laravel-shift made their first contribution in https://github.com/spatie/laravel-littlegatekeeper/pull/39

**Full Changelog**: https://github.com/spatie/laravel-littlegatekeeper/compare/2.0.1...2.0.2

## 2.0.1 - 2022-01-19

- support Laravel 9

## 2.0.0 - 2021-11-30

## What's Changed

- Add PHP 8.1 Support, Unit Tests & Package Maintenance  by @patinthehat in https://github.com/spatie/laravel-littlegatekeeper/pull/24

## New Contributors

- @patinthehat made their first contribution in https://github.com/spatie/laravel-littlegatekeeper/pull/24

**Full Changelog**: https://github.com/spatie/laravel-littlegatekeeper/compare/1.1.4...2.0.0

## 1.1.4 - 2021-08-04

- change instance to bind (#23)

## 1.1.3

- Fix syntax error (#17)

## 1.1.2

- Laravel Octane Compatibility #16

## 1.1.1

- Replace url() helper with static login url #15

## 1.1.0

- use env variables

## 1.0.0

- First release!
