<?php
/**
 * ZX SEO Master catalog table definitions
 *
 * @copyright Copyright 2025-2026 ZenExpert
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: ZenExpert 2026 Dec 10 Modified in v1.0.2 $
 */

if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}

define('TABLE_ZX_SEO_MASTER_GLOBALS', DB_PREFIX . 'zx_seo_master_globals');
define('TABLE_ZX_SEO_METADATA', DB_PREFIX . 'zx_seo_metadata');
define('TABLE_ZX_SEO_REDIRECTS', DB_PREFIX . 'zx_seo_redirects');
