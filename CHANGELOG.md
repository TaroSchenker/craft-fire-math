# Release Notes for UngrindFi Coast FIRE & SWR Calculator

## 1.0.1 - 2026-12-18

### Changed
- `extra.developer` and `extra.developerUrl` in `composer.json` now name the publishing Craft Console organization (Known by One, https://knownbyone.com), as the Plugin Store requires. No code changes.

## 1.0.0 - 2026-12-16

### Added
- Initial MIT release supporting Craft CMS 4 & 5 (`PHP >= 8.0.2`).
- Added `FireMathService`, `craft.fireMath` Twig variable, and Twig helper functions (`fire_coast`, `fire_barista`, `fire_real_return`, `fire_swr_table`, `fire_widget`).
- Added self-contained offline interactive HTML widget with zero frontend credit links and mandatory educational disclaimer.
