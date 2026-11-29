# Changelog

## [Unreleased] — from 86f8615 to 7e61fcd (2026-11-29)

### Changed
- Flush codes now expire. A code can only be used for one hour after creation (configurable via `code_lifetime_in_seconds`, with a minimum of 60 seconds). The "available" and "completed" listings only show codes that are still valid.
- The request that triggers the front-end flush is now more defensive: redirects are not followed and it times out after 300 seconds.

### Fixed
- The clean-up of flush records older than three months used a 12-hour clock format for the cut-off date, which could delete or keep the wrong records. It now uses a 24-hour clock.

### Security
- Basic-auth credentials (used on non-live environments) are no longer put into the flush URL, where they could be printed or logged. They are now sent as a proper authentication header.
- SSL certificate verification is now only disabled in dev mode. Previously it was always disabled.
- Flush codes are compared with a timing-safe comparison, and the code is no longer pre-processed with SQL escaping (the ORM handles escaping).

### ⚠️ Review carefully
- Security/authentication behaviour changed: flush codes older than an hour (by default) will stop working. Any process that stores or delays use of a flush link will now fail.
- SSL verification is now enforced on test/staging/live. If a non-dev environment has a self-signed or invalid certificate, the flush request will now fail.
- Redirects are no longer followed. If the flush URL redirects (e.g. HTTP to HTTPS, or to a www host), the flush will not complete.
- Basic-auth is now sent via a header; check that environments relying on `SS_BASIC_AUTH_USER` / `SS_BASIC_AUTH_PASSWORD` still flush correctly.

To save time and speed up development, we do not maintain a change log.

Please see commit log on github for changes or contact Sunny Side Up for more information.
