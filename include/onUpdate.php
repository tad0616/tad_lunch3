<?php
defined('XOOPS_ROOT_PATH') || exit('Restricted access');
use XoopsModules\Tad_lunch3\Update;
if (!class_exists('XoopsModules\Tadtools\Utility') && defined('XOOPS_ROOT_PATH') && file_exists(XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php')) {
    require_once XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
}
if (!class_exists('XoopsModules\Tad_lunch3\Update')) {
    include dirname(__DIR__) . '/preloads/autoloader.php';
}
function xoops_module_update_tad_lunch3($module, $old_version)
{
    global $xoopsDB;

    //加入id以及時間欄位
    if (Update::chk_data_center()) {
        Update::go_update_data_center();
    }
    // data_center 加入 sort
    if (Update::chk_dc_sort()) {
        Update::go_dc_sort();
    }
    // 資料表升級為 InnoDB + utf8mb4
    if (Update::chk_table_engine()) {
        Update::go_update_table_engine();
    }

    return true;
}
