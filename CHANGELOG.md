# Changelog

## Unreleased

### Fixed

- Clicking a config name in the grid copies `config('name');` to the clipboard and shows a toast. Before, it opened a Bootstrap popover; under the tailwind-light template the popover showed the raw `<code>` tags and nothing could be copied.
- Config names are HTML-escaped in the grid.

## v1.0.5 - 2026-11-20

### Changed

- Works with super-admin 2.x: the package now requires `super-admin-org/super-admin` `^1.0|^2.0`. Earlier versions required `^1.0`, so Composer could not install them next to super-admin v2.0.0.
- Package homepage and documentation: https://super-admin.org/laravel/extension-config/

## v1.0.4 - 2026-11-20

### Added

- The migration folder is declared on the extension (`$migrations`), so `php artisan admin:upgrade` (in super-admin versions that have it) lists pending migrations and runs them. `php artisan migrate` keeps running them as before.
