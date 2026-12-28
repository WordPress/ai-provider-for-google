<?php

/**
 * PHPUnit bootstrap file for the AI Provider for Google package.
 *
 * @since 1.2.0
 *
 * @package WordPress\GoogleAiProvider
 */

declare(strict_types=1);

// This test bootstrap loads autoloaders and defines ABSPATH for the package autoloader.
// phpcs:disable PSR1.Files.SideEffects.FoundWithSymbols

$composerAutoload = dirname(__DIR__) . '/vendor/autoload.php';
$sdkAutoload = getenv('PHP_AI_CLIENT_AUTOLOAD');
if (file_exists($composerAutoload)) {
    require_once $composerAutoload;
} elseif (is_string($sdkAutoload) && $sdkAutoload !== '' && file_exists($sdkAutoload)) {
    require_once $sdkAutoload;
}

// The package autoloader only runs inside WordPress, so stand in for it here.
if (!defined('ABSPATH')) {
    define('ABSPATH', dirname(__DIR__) . '/');
}

require_once dirname(__DIR__) . '/src/autoload.php';
