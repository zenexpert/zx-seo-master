<?php
/**
 * ZX SEO Master plugin manifest
 *
 * @copyright Copyright 2025-2026 ZenExpert
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: ZenExpert 2026 Dec 10 Modified in v1.0.2 $
 */
declare(strict_types=1);

$plugin_folder = basename(dirname(__DIR__));
$version_folder = basename(__DIR__);

$plugin_readme = (defined('DIR_WS_CATALOG') ? DIR_WS_CATALOG : '/') . 'zc_plugins/' . $plugin_folder . '/' . $version_folder . '/documentation/readme.html';
$plugin_github = 'https://github.com/zenexpert/zx-seo-master';
$plugin_forum = 'https://www.zen-cart.com/threads/207298';

$button_readme = '<a class="btn btn-primary btn-sm" href="' . $plugin_readme . '" target="_blank"><i class="fa fa-book"></i> Readme</a>';
$button_github = '<a class="btn btn-info btn-sm" href="' . $plugin_github . '" target="_blank"><i class="fa-solid fa-code-branch"></i> GitHub</a>';
$button_forum  = '<a class="btn btn-success btn-sm" href="' . $plugin_forum . '" target="_blank"><i class="fa fa-comments"></i> Forum</a>';

$buttons = '<div class="buttons my-2">' . trim($button_readme . ' ' . $button_github . ' ' . $button_forum) . '</div>';

return [
    'pluginVersion' => 'v1.0.2',
    'pluginName' => 'ZX SEO Master',
    'pluginDescription' => 'A centralized, fully encapsulated on-site SEO suite for Zen Cart.' . $buttons,
    'pluginAuthor' => 'ZenExpert',
    'pluginId' => 2452,
    'zcVersions' => ['v2.1.0', 'v2.2.0', 'v2.2.2', 'v2.3.0'],
    'changelog' => 'changelog.txt',
    'github_repo' => 'https://github.com/zenexpert/zx-seo-master',
    'pluginGroups' => [],
];
