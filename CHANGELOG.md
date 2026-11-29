# Changelog

## [Unreleased] — from b9d539a to be9b580 (2026-11-29)

### Changed
- Upgraded the module to Silverstripe 5 and aligned the Sunnysideup dependencies with SS5.
- The password field is now created through Silverstripe's standard `create()` factory, so it can be overridden via dependency injection.

### Deprecated
- Noted that `ClientSidePasswordField::Value()` follows Silverstripe's deprecation of `FormField::Value()` (since 5.4). It will eventually be replaced by `getFormattedValue()` and `getValue()`.

### Fixed
- Escaped the password value, the password manager link and the hidden form inputs when they are written into HTML. Previously unescaped values could break the markup or allow script injection.

### Security
- Closed a possible cross-site scripting (XSS) hole in the password field and the "get password" form. Output is now attribute-escaped.

### ⚠️ Review carefully
- Output escaping changed on the password field, the manager link and the hidden `Code` input. Check that stored codes and manager links containing special characters (`&`, quotes, `<`) still display and submit correctly. The template now uses `$ManagerLink.RAW` because the link is already escaped in PHP, so make sure no other code relies on the unescaped link.
- The Silverstripe 5 upgrade is a major framework change. Test the module on a staging site before deploying.
- No composer package delta was attached, so dependency changes are not itemised here.


To save time and speed up development, we do not maintain a change log.

Please see commit log on github for changes or contact Sunny Side Up for more information.
