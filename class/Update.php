<?php

namespace XoopsModules\Tad_lunch3;

defined('XOOPS_ROOT_PATH') || exit('Restricted access');

/*
Update Class Definition

You may not change or alter any portion of this comment or credits of
supporting developers from this source code or any supporting source code
which is considered copyrighted (c) material of the original comment or credit
authors.

This program is distributed in the hope that it will be useful, but
WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
 */

/**
 * @license      http://www.fsf.org/copyleft/gpl.html GNU public license
 * @copyright    https://xoops.org 2001-2017 &copy; XOOPS Project
 * @author       Mamba <mambax7@gmail.com>
 */

/**
 * Class Update
 */
class Update
{
    //data_center 加入 sort
    public static function chk_dc_sort()
    {
        global $xoopsDB;
        $sql = 'select count(`sort`) from ' . $xoopsDB->prefix('tad_lunch3_data_center');
        $result = $xoopsDB->query($sql);
        if (empty($result)) {
            return true;
        }

        return false;
    }

    public static function go_dc_sort()
    {
        global $xoopsDB;
        $sql = 'ALTER TABLE ' . $xoopsDB->prefix('tad_lunch3_data_center') . " ADD `sort` mediumint(9) unsigned COMMENT '顯示順序' after `col_id`";
        $xoopsDB->queryF($sql) or redirect_header(XOOPS_URL . '/modules/tad_lunch3/admin/index.php', 30, $xoopsDB->error());
    }

    //加入id以及時間欄位
    public static function chk_data_center()
    {
        global $xoopsDB;
        $sql = 'select count(`update_time`) from ' . $xoopsDB->prefix('tad_lunch3_data_center');
        $result = $xoopsDB->query($sql);
        if (empty($result)) {
            return true;
        }

        return false;
    }

    //執行更新
    public static function go_update_data_center()
    {
        global $xoopsDB;
        $sql = 'ALTER TABLE ' . $xoopsDB->prefix('tad_lunch3_data_center') . "
        ADD `col_id` varchar(100) NOT NULL DEFAULT '' COMMENT '辨識字串',
        ADD  `update_time` datetime NOT NULL COMMENT '更新時間'";
        $xoopsDB->queryF($sql) or redirect_header(XOOPS_URL, 3, $xoopsDB->error());

        return true;
    }

    // 檢查資料表引擎與字元集是否尚未升級為 InnoDB + utf8mb4
    public static function chk_table_engine()
    {
        global $xoopsDB;
        $table  = $xoopsDB->prefix('tad_lunch3_data_center');
        $sql    = 'SHOW TABLE STATUS LIKE ' . $xoopsDB->quoteString($table);
        $result = $xoopsDB->query($sql);
        if (!$result) {
            return false;
        }
        $row = $xoopsDB->fetchArray($result);
        if (!is_array($row)) {
            return false;
        }
        $engine    = (string) ($row['Engine'] ?? '');
        $collation = (string) ($row['Collation'] ?? '');

        return ('InnoDB' !== $engine || 0 !== strpos($collation, 'utf8mb4_'));
    }

    // 將資料表升級為 InnoDB + utf8mb4
    public static function go_update_table_engine()
    {
        global $xoopsDB;
        $sql = 'ALTER TABLE ' . $xoopsDB->prefix('tad_lunch3_data_center') . ' ENGINE=InnoDB, CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci';
        $xoopsDB->queryF($sql) or redirect_header(XOOPS_URL . '/modules/tad_lunch3/admin/index.php', 30, $xoopsDB->error());

        return true;
    }
}
