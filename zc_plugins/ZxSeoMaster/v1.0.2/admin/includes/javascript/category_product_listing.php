<?php
/**
 * ZX SEO Master IndexNow confirm dialog for category/product listing status toggles
 *
 * @copyright Copyright 2025-2026 ZenExpert
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: ZenExpert 2026 Dec 10 Modified in v1.0.2 $
 */
if (defined('ZX_INDEXNOW_STATUS') && ZX_INDEXNOW_STATUS == 'true') {
    $indexNowDialogTitle = defined('JAVASCRIPT_INDEXNOW_DIALOG_TITLE') ? JAVASCRIPT_INDEXNOW_DIALOG_TITLE : 'IndexNow Submission';
    $indexNowDialogBody = defined('JAVASCRIPT_INDEXNOW_DIALOG_BODY') ? JAVASCRIPT_INDEXNOW_DIALOG_BODY : 'Do you want to submit this status update to IndexNow?';
    $indexNowYes = defined('JAVASCRIPT_INDEXNOW_YES') ? JAVASCRIPT_INDEXNOW_YES : 'Yes';
    $indexNowNo = defined('JAVASCRIPT_INDEXNOW_NO') ? JAVASCRIPT_INDEXNOW_NO : 'No';
    ?>
    <script>
        $(document).ready(function () {
            const $statusButtons = $('a[href*="action=setflag"]');
            if ($statusButtons.length === 0) return;

            const $indexNowDialog = $('<div><p style="margin-top:10px;"></p></div>');
            $indexNowDialog.find('p').text(<?= json_encode($indexNowDialogBody, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>);
            $indexNowDialog.dialog({
                autoOpen: false,
                title: <?= json_encode($indexNowDialogTitle, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
                modal: true,
                resizable: false,
                width: 350,
                dialogClass: 'ui-dialog-osx',
                buttons: [
                    {
                        text: <?= json_encode($indexNowYes, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
                        click: function () {
                            const activeUrl = $(this).data('activeUrl');
                            if (activeUrl) {
                                const urlObj = new URL(activeUrl);
                                urlObj.searchParams.set('indexnow', '1');
                                window.location.href = urlObj.toString();
                            }
                        }
                    },
                    {
                        text: <?= json_encode($indexNowNo, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
                        click: function () {
                            const activeUrl = $(this).data('activeUrl');
                            if (activeUrl) {
                                const urlObj = new URL(activeUrl);
                                urlObj.searchParams.set('indexnow', '0');
                                window.location.href = urlObj.toString();
                            }
                        }
                    }
                ]
            });

            $statusButtons.on('click', function (event) {
                event.preventDefault();
                $indexNowDialog.data('activeUrl', this.href);
                $indexNowDialog.dialog('open');
            });

            $statusButtons.on('keydown', function (event) {
                if (event.key === ' ' || event.key === 'Spacebar') {
                    event.preventDefault();
                    $(this).trigger('click');
                }
            });
        });
    </script>
<?php } ?>
