# Changelog

All notable changes to `ms_instafeed` are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Added

- Extension icon (`Resources/Public/Icons/Extension.svg`).
- TYPO3 v14 extension metadata in `composer.json`: the description is prefixed with the extension title ("Instafeed - …"), which TYPO3 v14 uses as the extension title, and `extra.typo3/cms` now carries `version` and `Package.providesPackages` in place of the deprecated `ext_emconf.php`.
- GitHub Actions CI workflow aligned with `typo3-mcp-server`: PHPStan on PHP 8.3/8.4 against both TYPO3 13 and 14, a `composer audit` job that fails on any published advisory against a resolved dependency, and PHPCS.
- `.gitattributes` that normalises line endings and excludes development files from distribution archives.

### Changed

- Development dependencies updated (PHPStan ^2.4, PHPUnit ^12.5, slevomat/coding-standard ^8.32, shipmonk/phpstan-rules ^4.4 and related PHPStan extensions).

### Fixed

- Coding standard violations reported by PHPCS in the controller and TCA overrides.

### Security

- Minimum TYPO3 version raised from 13.4.24 / 14.1.0 to 13.4.40 / 14.3.12, because TYPO3 13.4.39 / 14.3.11 and older are affected by published security advisories.

## [3.0.0] - 2026-01-25

### Added

- TYPO3 v13 and v14 support (`^13.4.24 || ^14.1.0`); PHP 8.3 or newer is required.
- Site Set **Instafeed** (`Configuration/Sets/MsInstafeed`); the static TypoScript template is still registered for `sys_template` includes.
- `InstagramClient` that calls the Instagram Graph API through TYPO3's `RequestFactory`, with typed `MediaItem` / `MediaItemsResponse` DTOs. Network and JSON decoding errors are logged as warnings and result in an empty feed.
- Dependency injection configuration (`Configuration/Services.yaml`).
- README with setup instructions for the Instagram Graph API token and a table of available TypoScript settings.
- PHPStan and PHPCS configuration for development.

### Changed

- The **Instafeed** plugin is registered as a content element type (`PLUGIN_TYPE_CONTENT_ELEMENT`) in `Configuration/TCA/Overrides/tt_content.php`.
- TypoScript moved from `Configuration/TypoScript` to `Configuration/Sets/MsInstafeed`.
- The controller and repository use constructor injection; `listAction()` returns a `ResponseInterface`. The `Post` model is built through its constructor.
- Posts are still cached for 24 hours in the `msinstafeed_posts` cache.

### Removed

- Support for TYPO3 v9, v10 and v11.
- Dependency on `tcdent/php-restclient`.
- `ext_tables.php`.

## [2.2.0] - 2022-11-10

### Added

- TYPO3 v11 support — `composer.json` now requires `typo3/cms-core` and `typo3/cms-extbase` `^11.5.18`.

### Changed

- Plugin configuration uses the controller class name, as required by TYPO3 v11.
- `composer.json` declares the extension key in `extra.typo3/cms` instead of a `replace` section.

### Removed

- TYPO3 v9 and v10 from the `composer.json` constraints.

## [2.1.1] - 2021-01-08

### Fixed

- Replaced the deprecated `ResourceFactory::getInstance()` calls.

## [2.1.0] - 2021-01-08

### Added

- TYPO3 v10.4 support (`^9.5.23 || ^10.4.10`).

### Fixed

- Cached posts are serialisable under TYPO3 10.4: a post stores the UID of its image file and resolves the `File` object on access.

## [2.0.1] - 2020-09-22

### Fixed

- An error response from the Instagram API (e.g. an expired access token) is logged instead of breaking the feed.

## [2.0.0] - 2020-07-23

Refactored to the new Instagram API.

### Changed

- The feed is loaded from the Instagram Graph API (`graph.instagram.com/me/media`) instead of the legacy Instagram API.
- Post images are downloaded into the `ms_instafeed` folder of the default file storage and rendered with `<f:image>`, with lazy loading and the cropped caption as `alt` text.
- The `Post` model now holds the username, image, permalink, creation time and caption text.
- Fetched posts are cached for 24 hours in the new `msinstafeed_posts` cache.
- `vinkla/instagram` and the `php-http` packages replaced by `tcdent/php-restclient`.

### Removed

- The `User`, `Image` and `Caption` models and the likes, tags, filter and type fields of a post, which the new API does not provide.

## [1.0.2] - 2020-05-14

### Security

- Minimum `typo3/cms-core` version raised to 9.5.17 for security reasons.

## [1.0.1] - 2019-11-23

### Fixed

- No exception is thrown when the Instagram feed cannot be loaded; the error is logged as a warning and an empty feed is shown.

## [1.0.0] - 2019-05-11

Initial release.

### Added

- **Instafeed** frontend plugin (`InstafeedController::listAction`) that lists the latest Instagram posts of the account behind the configured access token, using `vinkla/instagram`.
- `Post`, `User`, `Image` and `Caption` models with the post's images in three resolutions, caption, likes, tags and link.
- Fluid template and `Post` partial rendering each post as an image linking to Instagram.
- Static TypoScript template **Instafeed** with the constants `settings.accessToken`, `settings.list.limit` (default 6) and the template, partial and layout root paths.

### Requirements

- TYPO3 9.5.

[Unreleased]: https://github.com/marekskopal/typo3-instafeed/compare/v3.0.0...master
[3.0.0]: https://github.com/marekskopal/typo3-instafeed/releases/tag/v3.0.0
[2.2.0]: https://github.com/marekskopal/typo3-instafeed/releases/tag/2.2.0
[2.1.1]: https://github.com/marekskopal/typo3-instafeed/releases/tag/2.1.1
[2.1.0]: https://github.com/marekskopal/typo3-instafeed/releases/tag/2.1.0
[2.0.1]: https://github.com/marekskopal/typo3-instafeed/releases/tag/2.0.1
[2.0.0]: https://github.com/marekskopal/typo3-instafeed/releases/tag/2.0.0
[1.0.2]: https://github.com/marekskopal/typo3-instafeed/releases/tag/1.0.2
[1.0.1]: https://github.com/marekskopal/typo3-instafeed/releases/tag/1.0.1
[1.0.0]: https://github.com/marekskopal/typo3-instafeed/releases/tag/1.0.0
