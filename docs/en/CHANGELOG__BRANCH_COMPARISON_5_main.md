# Breaking changes: 5 -> main

Compared: `5` (7e61fcd) -> `main` (9546737), generated 2026-12-07.

## Summary

The module now requires Silverstripe 6 (`silverstripe/recipe-core ^6.0`), so it no longer installs on SS4/SS5. It also changes the `Response` field type, the CLI output line breaks and the flush code generation.

## Breaking changes

### PHP

- `FlushReceiver` (CLI/browser listing output): the `Director::is_cli()` check was inverted. In CLI the listing now ends each line with a newline. Before, it used `<br />`. In a browser it now uses `<br />`. Before, it used a newline. Anything that parses this output may behave differently.
- `FlushRecord::onBeforeWrite()`: a `Code` is now generated only when it is empty. Before, a new code was generated on every write. Existing records keep their code when re-saved. The code format also changed. It was a serialized hex string with non-alphanumeric characters stripped (so it began with `s36`). It is now a plain 36-character hex string. Code that relied on the old format or on the code changing at every write will break.
- `FlushRecord` (CLI shutdown flush): in non-live environments the basic-auth user is now taken from `SS_BASIC_AUTH_USER`, then `SS_BASIC_AUTH_USERNAME`, then `SS_DEFAULT_ADMIN_USERNAME`. Before, only `SS_BASIC_AUTH_USER` was used. This may change which credentials are sent, and a request that was unauthenticated before may now send credentials. The password is still read from `SS_BASIC_AUTH_PASSWORD`.

### Database

- `FlushRecord.Response` changed from `Varchar` to `Text`. Run `dev/build`. Existing data is kept. Custom SQL or code that assumes a Varchar length limit may be affected.

### Composer

- `silverstripe/recipe-core` constraint changed from `^4.0 || ^5.0` to `^6.0`. Silverstripe 4 and 5 sites cannot install this branch. Upgrade the site to Silverstripe 6 first.
- `silverstripe/framework ^6.3.10` was added as a requirement. This raises the minimum framework version, so you need framework 6.3.10 or later.
