<?php
/**
 * ZX SEO Master storefront meta / head / footer observer
 *
 * @copyright Copyright 2025-2026 ZenExpert
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: ZenExpert 2026 Dec 10 Modified in v1.0.2 $
 */
declare(strict_types=1);

class zcObserverZxSeoMasterObserver extends \base
{
    private array $seoData = [];
    private bool $isDataLoaded = false;

    public function __construct()
    {
        $this->attach($this, [
            'NOTIFY_MODULE_START_META_TAGS',
            'NOTIFY_HTML_HEAD_END',
            'NOTIFY_FOOTER_END',
        ]);
    }

    public function update(&$class, $eventID, $paramsArray = array(), &$p1 = null, &$p2 = null, &$p3 = null, &$p4 = null, &$p5 = null, &$p6 = null, &$p7 = null, &$p8 = null, &$p9 = null)
    {
        switch ($eventID) {
            case 'NOTIFY_MODULE_START_META_TAGS':
                if (!$this->isDataLoaded) {
                    $this->loadSeoData();
                }
                if (!empty($this->seoData)) {
                    $this->defineCustomMetaTags();
                }
                break;

            case 'NOTIFY_HTML_HEAD_END':
                if (!$this->isDataLoaded) {
                    $this->loadSeoData();
                }
                $this->injectHeadTags();
                $this->injectCustomMetaTags();
                break;

            case 'NOTIFY_FOOTER_END':
                $this->injectCustomFooterScripts();
                break;
        }
    }

    private function loadSeoData()
    {
        global $db;
        $this->isDataLoaded = true;

        $entityType = '';
        $entityId = 0;
        $mainPage = $_GET['main_page'] ?? '';
        $langId = (int)($_SESSION['languages_id'] ?? 1);

        $globalNoindex = (defined('ZX_SEO_MASTER_GLOBAL_NOINDEX') && ZX_SEO_MASTER_GLOBAL_NOINDEX == '1') ? 1 : 0;
        $globalNofollow = (defined('ZX_SEO_MASTER_GLOBAL_NOFOLLOW') && ZX_SEO_MASTER_GLOBAL_NOFOLLOW == '1') ? 1 : 0;

        $entityDataFound = false;

        if (isset($_GET['products_id'])) {
            $entityType = 'product';
            $entityId = (int)$_GET['products_id'];
        } elseif ($mainPage === 'index' && isset($_GET['cPath'])) {
            $entityType = 'category';
            $cPathArr = explode('_', $_GET['cPath']);
            $entityId = (int)end($cPathArr);
        } elseif ($mainPage === 'index' && isset($_GET['manufacturers_id'])) {
            $entityType = 'manufacturer';
            $entityId = (int)$_GET['manufacturers_id'];
        } elseif ($mainPage === 'page' && isset($_GET['id'])) {
            $entityType = 'ezpage';
            $entityId = (int)$_GET['id'];
        }

        if ($entityType !== '' && $entityId > 0) {
            $sql = "SELECT meta_title, meta_description, custom_canonical, is_noindex, is_nofollow
                    FROM " . TABLE_ZX_SEO_METADATA . "
                    WHERE entity_type = :entityType
                    AND entity_id = :entityId
                    AND language_id = :langId
                    LIMIT 1";

            $sql = $db->bindVars($sql, ':entityType', $entityType, 'string');
            $sql = $db->bindVars($sql, ':entityId', $entityId, 'integer');
            $sql = $db->bindVars($sql, ':langId', $langId, 'integer');
            $result = $db->Execute($sql);

            if (!$result->EOF) {
                $entityDataFound = true;
                $rawTitle = (string)$result->fields['meta_title'];
                $rawDesc = (string)$result->fields['meta_description'];

                $parseMap = [
                    '%SITE_NAME%' => defined('STORE_NAME') ? STORE_NAME : '',
                    '%SITE_TAGLINE%' => defined('HEADER_SALES_TEXT') ? HEADER_SALES_TEXT : '',
                ];

                if ($entityType === 'product') {
                    $productObj = new Product($entityId);

                    $parseMap['%PRODUCT_NAME%'] = zen_get_products_name($entityId, $langId);
                    $parseMap['%PRODUCT_MODEL%'] = (string)$productObj->get('products_model');
                    $parseMap['%PRODUCT_PRICE%'] = strip_tags(zen_get_products_display_price($entityId));
                } elseif ($entityType === 'category') {
                    $parseMap['%CATEGORY_NAME%'] = zen_get_category_name($entityId, $langId);
                } elseif ($entityType === 'manufacturer') {
                    $man = $db->Execute(
                        "SELECT manufacturers_name FROM " . TABLE_MANUFACTURERS . "
                         WHERE manufacturers_id = " . (int)$entityId . " LIMIT 1"
                    );
                    $parseMap['%MANUFACTURER_NAME%'] = !$man->EOF ? (string)$man->fields['manufacturers_name'] : '';
                } elseif ($entityType === 'ezpage') {
                    $ez = $db->Execute(
                        "SELECT pages_title FROM " . TABLE_EZPAGES_CONTENT . "
                         WHERE pages_id = " . (int)$entityId . "
                         AND languages_id = " . (int)$langId . " LIMIT 1"
                    );
                    $parseMap['%EZPAGE_TITLE%'] = !$ez->EOF ? (string)$ez->fields['pages_title'] : '';
                }

                $parsedTitle = str_replace(array_keys($parseMap), array_values($parseMap), $rawTitle);
                $parsedDesc = str_replace(array_keys($parseMap), array_values($parseMap), $rawDesc);

                $this->seoData = [
                    'meta_title' => $parsedTitle,
                    'meta_description' => $parsedDesc,
                    'custom_canonical' => $result->fields['custom_canonical'],
                    'is_noindex' => $globalNoindex ? 1 : (int)$result->fields['is_noindex'],
                    'is_nofollow' => $globalNofollow ? 1 : (int)$result->fields['is_nofollow'],
                ];
            }
        }

        if (!$entityDataFound && ($globalNoindex || $globalNofollow)) {
            $this->seoData = [
                'meta_title' => '',
                'meta_description' => '',
                'custom_canonical' => '',
                'is_noindex' => $globalNoindex,
                'is_nofollow' => $globalNofollow,
            ];
        }
    }

    private function defineCustomMetaTags()
    {
        global $canonicalLink;

        if (!empty($this->seoData['meta_title']) && !defined('META_TAG_TITLE')) {
            define('META_TAG_TITLE', zen_output_string_protected($this->seoData['meta_title']));
        }

        if (!empty($this->seoData['meta_description']) && !defined('META_TAG_DESCRIPTION')) {
            define('META_TAG_DESCRIPTION', zen_output_string_protected($this->seoData['meta_description']));
        }

        if (!empty($this->seoData['custom_canonical'])) {
            $canonicalLink = zen_output_string_protected($this->seoData['custom_canonical']);
        }
    }

    private function injectHeadTags()
    {
        if (!isset($this->seoData['is_noindex'], $this->seoData['is_nofollow'])) {
            return;
        }

        // Only emit when at least one directive differs from the default index,follow
        if ((int)$this->seoData['is_noindex'] !== 1 && (int)$this->seoData['is_nofollow'] !== 1) {
            return;
        }

        $indexDirective = ((int)$this->seoData['is_noindex'] === 1) ? 'noindex' : 'index';
        $followDirective = ((int)$this->seoData['is_nofollow'] === 1) ? 'nofollow' : 'follow';

        echo '<meta name="robots" content="' . $indexDirective . ', ' . $followDirective . '" />' . "\n";
    }

    private function injectCustomMetaTags()
    {
        if (!defined('ZX_SEO_MASTER_CUSTOM_META_TAGS')) {
            return;
        }

        $custom = trim((string)ZX_SEO_MASTER_CUSTOM_META_TAGS);
        if ($custom === '') {
            return;
        }

        echo $custom . "\n";
    }

    private function injectCustomFooterScripts()
    {
        if (!defined('ZX_SEO_MASTER_CUSTOM_FOOTER_SCRIPTS')) {
            return;
        }

        $scripts = trim((string)ZX_SEO_MASTER_CUSTOM_FOOTER_SCRIPTS);
        if ($scripts === '') {
            return;
        }

        echo $scripts . "\n";
    }
}
