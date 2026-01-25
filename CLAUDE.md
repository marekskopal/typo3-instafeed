# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Build & Quality Commands

```bash
# Install dependencies
composer install

# Static analysis (level max)
./vendor/bin/phpstan analyse

# Code style check (PSR-12 + Slevomat)
./vendor/bin/phpcs

# Auto-fix code style
./vendor/bin/phpcbf

# Run tests (no tests exist yet)
./vendor/bin/phpunit
```

## Architecture

This is a TYPO3 CMS extension (`ms_instafeed`) that displays Instagram posts as a content element.

**Namespace:** `MarekSkopal\MsInstafeed`

### Key Components

- **InstafeedController** (`Classes/Controller/`) - Extbase controller with `listAction()` that fetches and caches Instagram posts
- **InstafeedRepository** (`Classes/Domain/Repository/`) - Handles Instagram Graph API calls via `tcdent/php-restclient`, downloads images to TYPO3 FAL storage
- **Post Model** (`Classes/Domain/Model/`) - Readonly data class for Instagram post data with TYPO3 File integration

### Data Flow

1. Controller checks TYPO3 cache (`msinstafeed_posts`, 24h TTL)
2. On cache miss, repository fetches from Instagram Graph API (`/me/media`)
3. Images are downloaded and stored in TYPO3 FAL under `ms_instafeed/` folder
4. Posts are rendered via Fluid templates (`Resources/Private/Templates/Instafeed/List.html`)

### Configuration

TypoScript Sets (TYPO3 13+) are in `Configuration/Sets/MsInstafeed/`. Required setting:

```typoscript
plugin.tx_msinstafeed.settings.accessToken = YOUR_INSTAGRAM_ACCESS_TOKEN
```

## Requirements

- PHP 8.3+
- TYPO3 13.4+ or 14.1+
- Valid Instagram Graph API access token

## Code Style

- Strict types enabled in all files
- Readonly classes/properties where applicable
- Constructor property promotion
- PHPStan level `max` with bleeding edge and strict rules
- PSR-12 with Slevomat Coding Standard
