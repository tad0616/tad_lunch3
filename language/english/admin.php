<?php
xoops_loadLanguage('admin_common', 'tadtools');

$tadLunch3Mid = (isset($xoopsModule) && is_object($xoopsModule)) ? (int) $xoopsModule->mid() : 0;

define('_MA_TAD_LUNCH3_STEP', 'Setting step description');
define('_MA_TAD_LUNCH3_STEP1', 'Please go to the <a href="https://fatraceschool.k12ea.gov.tw/" target="_blank" rel="noopener noreferrer">Campus ingredients login platform (opens in new window)</a>');
define('_MA_TAD_LUNCH3_STEP2', 'Enter the school keyword on the home page and press \'Search\'');
define('_MA_TAD_LUNCH3_STEP3', 'You can see the school number from the URL');
define('_MA_TAD_LUNCH3_STEP4', 'Copy numbers, <a href="' . XOOPS_URL . '/modules/system/admin.php?fct=preferences&amp;op=showmod&amp;mod=' . $tadLunch3Mid . '" target="_blank" rel="noopener noreferrer">to the preferences input school number (opens in new window).</a>');
define('_MA_TAD_LUNCH3_STEP5', 'Finally, <a href="' . XOOPS_URL . '/modules/system/admin.php?fct=blocksadmin&amp;op=list&amp;filter=1&amp;selgen=' . $tadLunch3Mid . '" target="_blank" rel="noopener noreferrer">remember the block management, start the lunch information block (opens in new window)</a>');
define('_MA_TAD_LUNCH3_STEP2_IMG_ALT', 'Example screenshot of searching school keyword on the platform homepage');
define('_MA_TAD_LUNCH3_STEP3_IMG_ALT', 'Example screenshot showing the school ID in the URL bar');
define('_MA_TAD_LUNCH3_STEP_SUBTITLE', 'Follow the steps below to obtain your school ID and enable the Today\'s Lunch block.');
define('_MA_TAD_LUNCH3_BTN_PREF', 'Module Preferences');
define('_MA_TAD_LUNCH3_BTN_BLOCKS', 'Block Management');
