<?php
xoops_loadLanguage('admin_common', 'tadtools');

$tadLunch3Mid = (isset($xoopsModule) && is_object($xoopsModule)) ? (int) $xoopsModule->mid() : 0;

define('_MA_TAD_LUNCH3_STEP', '設定步驟說明');
define('_MA_TAD_LUNCH3_STEP1', '請先連至<a href="https://fatraceschool.k12ea.gov.tw/" target="_blank" rel="noopener noreferrer">校園食材登錄平臺（另開新視窗）</a>');
define('_MA_TAD_LUNCH3_STEP2', '在首頁輸入學校關鍵字，並按下「查詢」');
define('_MA_TAD_LUNCH3_STEP3', '從網址上即可看到學校編號');
define('_MA_TAD_LUNCH3_STEP4', '將數字複製起來，<a href="' . XOOPS_URL . '/modules/system/admin.php?fct=preferences&amp;op=showmod&amp;mod=' . $tadLunch3Mid . '" target="_blank" rel="noopener noreferrer">到偏好設定輸入學校編號（另開新視窗）</a>。');
define('_MA_TAD_LUNCH3_STEP5', '最後，記得<a href="' . XOOPS_URL . '/modules/system/admin.php?fct=blocksadmin&amp;op=list&amp;filter=1&amp;selgen=' . $tadLunch3Mid . '" target="_blank" rel="noopener noreferrer">到區塊管理，啟動「今日午餐資訊」區塊（另開新視窗）</a>即可。');
define('_MA_TAD_LUNCH3_STEP2_IMG_ALT', '在校園食材登錄平臺首頁輸入學校關鍵字查詢的範例畫面');
define('_MA_TAD_LUNCH3_STEP3_IMG_ALT', '從校園食材登錄平臺網址列檢視學校編號的範例畫面');
define('_MA_TAD_LUNCH3_STEP_SUBTITLE', '依下列步驟取得學校編號並啟用「今日午餐資訊」區塊，即可自動同步每日菜單。');
define('_MA_TAD_LUNCH3_BTN_PREF', '模組偏好設定');
define('_MA_TAD_LUNCH3_BTN_BLOCKS', '區塊管理');
