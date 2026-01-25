<?php

declare(strict_types=1);

use MarekSkopal\MsInstafeed\Controller\InstafeedController;
use TYPO3\CMS\Extbase\Utility\ExtensionUtility;

defined('TYPO3') or die();

ExtensionUtility::configurePlugin(
	'MsReference',
	'Reference',
	[
		InstafeedController::class => 'list',
	],
	[],
	ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT,
);

if (!is_array($GLOBALS['TYPO3_CONF_VARS']['SYS']['caching']['cacheConfigurations']['msinstafeed_posts'] ?? null)) {
	$GLOBALS['TYPO3_CONF_VARS']['SYS']['caching']['cacheConfigurations']['msinstafeed_posts'] = [];
}
