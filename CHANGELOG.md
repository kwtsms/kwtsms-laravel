# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.3.0] - 2027-01-04

### Changed

- SMS logs older than `KWTSMS_LOG_RETENTION` days (default 90) are now deleted every day by the scheduler. Set it to `0` before you upgrade to keep all logs.
- Removed the OTP settings from the config file and the admin panel. They had no effect: your app sets the code expiry and limits.
- The SMS log shows *** in place of login codes. The migration does the same for messages of earlier versions, and this cannot be undone.
- Arabic: test mode, Sender ID and queue use the same words as the kwtSMS account.
- The admin panel is now fully in Arabic when the app locale is Arabic, and works on phones.
- Admin alerts: new user and password reset added. Alerts you turned on before are now sent, and each one costs credits: check the Admin Alerts page after you upgrade.
- An event name of your own, not on the Integrations page, is always sent.

### Fixed

- Laravel 10: the SMS log is now written.
- Bug fixes.

## [1.2.0] - 2026-12-20

### Changed

- Admin panel follows the light or dark mode of the device. Colours are now theme tokens, the light look is unchanged.

### Added

- `SmsSender::sendForEvent()`: sends the active template of an event, as the README describes. It follows the Integrations page toggles.

### Fixed

- Bug fixes.

## [1.1.0] - 2026-11-06

### Added

- Laravel 13 support.
- Integration name and version sent with requests.

## [1.0.12] - 2026-03-16

### Changed

- Unified `SmsSender::send()` for single, multiple and bulk sends.
- SMS page calculator with encoding detection and cost estimate.
- Balance syncs from the API when stale.
- `SmsSent` and `SmsFailed` events.

### Added

- Recipient type and page count in send logs.

## [1.0.11] - 2026-03-15

### Added

- Auto-created GitHub Releases from tags.

## [1.0.10] - 2026-03-15

### Added

- Extra unit tests.

## [1.0.9] - 2026-03-13

### Changed

- Maintenance.

## [1.0.8] - 2026-03-13

### Fixed

- Bug fixes.

## [1.0.7] - 2026-03-13

### Added

- Country-specific phone format validation.

## [1.0.6] - 2026-03-13

### Fixed

- Bug fixes.

## [1.0.5] - 2026-03-13

### Fixed

- Bug fixes.

## [1.0.3] - 2026-03-13

### Fixed

- Bug fixes.

## [1.0.2] - 2026-03-13

### Changed

- README restructured.

## [1.0.1] - 2026-03-13

### Added

- GitHub Actions CI checks.

---

## [1.0.0] - 2026-03-13

### Added

- kwtSMS REST/JSON API client.
- Laravel Notification Channel.
- `SmsSender` send pipeline with bulk batching.
- Phone normalization and message cleaning.
- Balance sync and low-balance checks.
- SMS templates with placeholders.
- Settings and log storage.
- Admin panel: Dashboard, Settings, Templates, Integrations, Logs, Admin Alerts, Help.
- Default English and Arabic templates.
- `php artisan kwtsms:sync` command, scheduled daily.
- `KwtSms` facade.
- Events and a global kill switch.
- Test mode.
- Test suite, published config and migrations.
