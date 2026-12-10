<?php
/**
 * ZX SEO Master catalog 301 redirect handler
 *
 * @copyright Copyright 2025-2026 ZenExpert
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: ZenExpert 2026 Dec 10 Modified in v1.0.2 $
 */
declare(strict_types=1);

if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}

global $db;

if (!defined('TABLE_ZX_SEO_REDIRECTS')) {
    define('TABLE_ZX_SEO_REDIRECTS', DB_PREFIX . 'zx_seo_redirects');
}

// decode the URI
$requestUri = urldecode($_SERVER['REQUEST_URI'] ?? '');
$basePath = parse_url(DIR_WS_CATALOG, PHP_URL_PATH) ?? '';

// strip the catalog base path
$currentPath = $requestUri;
if ($basePath !== '' && $basePath !== '/' && strpos($requestUri, $basePath) === 0) {
    $currentPath = substr($requestUri, strlen($basePath));
}
$currentPath = ltrim($currentPath, '/');

// quick exit if root domain
if ($currentPath === '') {
    return;
}

// create an HTML-entity version to match legacy/unsanitized database records
$currentPathEncoded = str_replace('&', '&amp;', $currentPath);

// Exact and HTML-encoded matches only (no path-without-query fallback — that hijacks query variants)
$sql = "SELECT target_url
        FROM " . TABLE_ZX_SEO_REDIRECTS . "
        WHERE source_url = :pathExact
           OR source_url = :pathEncoded
        LIMIT 1";

$sql = $db->bindVars($sql, ':pathExact', $currentPath, 'string');
$sql = $db->bindVars($sql, ':pathEncoded', $currentPathEncoded, 'string');

$redirectCheck = $db->Execute($sql);

if ($redirectCheck->EOF) {
    return;
}

$target = trim((string)$redirectCheck->fields['target_url']);
$target = str_replace(["\r", "\n", "\0"], '', $target);

if ($target === '') {
    return;
}

// reject unsafe schemes and protocol-relative URLs
if (preg_match('~^(?:javascript|data|vbscript):~i', $target) || str_starts_with($target, '//')) {
    return;
}

// resolve relative URLs to absolute storefront URLs
if (!preg_match('~^(?:f|ht)tps?://~i', $target)) {
    $target = HTTP_SERVER . DIR_WS_CATALOG . ltrim($target, '/');
}

header('HTTP/1.1 301 Moved Permanently');
header('Location: ' . $target);
exit();
