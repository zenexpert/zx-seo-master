<?php
/**
 * CLI execution script for ZX SEO Master Sitemap Builder
 * Usage: php /path/to/store/zc_plugins/ZxSeoMaster/v1.0.2/cli/generate_sitemap.php
 *
 * @copyright Copyright 2025-2026 ZenExpert
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: ZenExpert 2026 Dec 10 Modified in v1.0.2 $
 */
declare(strict_types=1);

if (php_sapi_name() !== 'cli') {
    die('This script can only be run from the command line.');
}

$_SERVER['SCRIPT_FILENAME'] = __FILE__;

$pluginRoot = dirname(__DIR__);
$storeRoot = dirname($pluginRoot, 2); // .../zc_plugins/ZxSeoMaster/vX -> store root

$candidatePaths = [
    $storeRoot . '/admin/includes/application_top.php',
];
$resolved = realpath(__DIR__ . '/../../../../admin/includes/application_top.php');
if ($resolved !== false) {
    $candidatePaths[] = $resolved;
}

$applicationTop = '';
foreach ($candidatePaths as $path) {
    if ($path !== '' && is_file($path)) {
        $applicationTop = $path;
        break;
    }
}

if ($applicationTop === '') {
    // Scan store root for renamed admin folders that still have configure.php
    foreach (glob($storeRoot . '/*/includes/application_top.php') ?: [] as $path) {
        if (is_file(dirname($path) . '/configure.php')) {
            $applicationTop = $path;
            break;
        }
    }
}

if ($applicationTop === '' || !is_file($applicationTop)) {
    fwrite(STDERR, "Error: Unable to locate admin/includes/application_top.php from {$storeRoot}\n");
    exit(1);
}

require $applicationTop;

require_once $pluginRoot . '/admin/includes/classes/class.zx_sitemap_builder.php';

echo "Starting ZxSeoMaster Sitemap Generation...\n";

try {
    $builder = new ZxSitemapBuilder();
    $builder->build();
    echo "Sitemap generation completed successfully.\n";
} catch (Throwable $e) {
    fwrite(STDERR, "Sitemap generation failed: " . $e->getMessage() . "\n");
    exit(1);
}
