<?php
/**
 * ZX SEO Master Plugin Manager / configuration language definitions (Japanese)
 *
 * @copyright Copyright 2025-2026 ZenExpert
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: ZenExpert 2026 Dec 10 Modified in v1.0.2 $
 */
$define = [
    'ADMIN_PLUGIN_MANAGER_NAME_FOR_ZXSEOMASTER' => 'ZX SEOマスター',
    'ADMIN_PLUGIN_MANAGER_DESCRIPTION_FOR_ZXSEOMASTER' => 'Zen Cart向けの、一元化され完全にカプセル化されたオンサイトSEOスイート。',
//  BOF ZX Seo Master- configuration
    'CFGTITLE_ZX_SEO_MASTER_CUSTOM_META_TAGS' => 'ZX SEO カスタムメタタグ',
    'CFGDESC_ZX_SEO_MASTER_CUSTOM_META_TAGS' => 'HTMLヘッダーに挿入されるグローバルなカスタムメタタグ。',
    'CFGTITLE_ZX_SEO_MASTER_CUSTOM_FOOTER_SCRIPTS' => 'ZX SEO カスタムフッタースクリプト',
    'CFGDESC_ZX_SEO_MASTER_CUSTOM_FOOTER_SCRIPTS' => '終了 `body` タグの直前に挿入される、グローバルなカスタム JavaScript。',
    'CFGTITLE_ZX_INDEXNOW_STATUS' => 'IndexNowの自動送信を有効にする',
    'CFGDESC_ZX_INDEXNOW_STATUS' => '商品やカテゴリの更新情報をIndexNowに自動送信します。',
    'CFGTITLE_ZX_INDEXNOW_ENDPOINT' => 'IndexNow エンドポイント',
    'CFGDESC_ZX_INDEXNOW_ENDPOINT' => 'IndexNowエンドポイントを選択してください（いずれか一つに送信すれば、すべてに共有されます）。',
    'CFGTITLE_ZX_INDEXNOW_KEY' => 'IndexNowキー',
    'CFGDESC_ZX_INDEXNOW_KEY' => '自動生成されたIndexNowキー。対応するtxtファイルがストアのルートディレクトリに存在する必要があります。',
    'CFGTITLE_ZX_SEO_MASTER_GLOBAL_NOINDEX' => 'グローバル Noindex',
    'CFGDESC_ZX_SEO_MASTER_GLOBAL_NOINDEX' => 'グローバルNoindexスイッチ',
    'CFGTITLE_ZX_SEO_MASTER_GLOBAL_NOFOLLOW' => 'グローバルNofollow',
    'CFGDESC_ZX_SEO_MASTER_GLOBAL_NOFOLLOW' => 'グローバルNofollowスイッチ',
//  EOF ZX Seo Master- configuration
];

return $define;
