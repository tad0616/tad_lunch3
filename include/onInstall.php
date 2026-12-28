<?php
defined('XOOPS_ROOT_PATH') || exit('Restricted access');
use XoopsModules\Tadtools\Utility;
if (file_exists(dirname(__DIR__) . '/preloads/autoloader.php')) {
    require_once dirname(__DIR__) . '/preloads/autoloader.php';
}
if (!class_exists('XoopsModules\Tadtools\Utility')) {
    require XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
}


function xoops_module_install_tad_lunch3(&$module)
{
    Utility::mk_dir(XOOPS_ROOT_PATH . '/uploads/tad_lunch3');
    Utility::mk_dir(XOOPS_ROOT_PATH . '/uploads/tad_lunch3/file');
    Utility::mk_dir(XOOPS_ROOT_PATH . '/uploads/tad_lunch3/image');
    Utility::mk_dir(XOOPS_ROOT_PATH . '/uploads/tad_lunch3/image/.thumbs');

    return true;
}
