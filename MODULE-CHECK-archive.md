# XOOPS 模組修補追蹤歸檔

### 2026-12-11 11:55｜全模組靜態稽核、安全與相容性修補、PHP 8.3/8.4/8.5 lint

- 新發現：MC-001、MC-002、MC-003、MC-004、MC-005、MC-006、MC-007、MC-008
- 已修正：MC-001、MC-002、MC-003、MC-004、MC-005、MC-006（異動檔案：`index.php`、`blocks/tad_lunch3_today.php`、`class/Tools.php`、`class/Update.php`、`class/Helper.php`、`xoops_version.php`、`admin/header.php`、`admin/index.php`、`include/onInstall.php`、`include/onUpdate.php`、`include/onUninstall.php`、`css/module.css`、`templates/op_tad_lunch3_list.tpl`、`templates/sub_tad_lunch3_dish.tpl`、`templates/op_tad_lunch3_readme.tpl`、`templates/blocks/tad_lunch3_today.tpl`、`templates/blocks/tad_lunch3_dish.tpl`、`language/tchinese_utf8/admin.php`、`language/english/admin.php`、`language/tchinese_utf8/main.php`、`language/english/main.php`、`language/tchinese_utf8/blocks.php`、`language/english/blocks.php`）
- 已驗證：PHP 8.3.36、PHP 8.4.27、PHP 8.5.12 全模組 `php -l` 語法檢查全部通過；`xoops-smarty-template-fix` 規則掃描 0 項自動修復／阻擋項目。
- 重新開啟：無
- 未執行的驗證與原因：本機 XOOPS 2.7.4 測試站（`http://localhost/`）尚未安裝 `tad_lunch3` 模組（存取 `index.php` 回傳「所選模組不存在！」），故前台／後台／區塊執行期渲染、CSRF 防禦回歸、jQuery 4.0、無障礙瀏覽器實測與 MySQL `EXPLAIN` 均尚未實測。
- 建議接手順序：1) 於本機 XOOPS 2.7.4 後台安裝 `tad_lunch3` 並啟用「今日午餐資訊」區塊；2) 實測前台查詢、GET/無 Token/合法 POST `re_get`、後台說明頁與區塊編輯頁；3) 於瀏覽器驗證無障礙 AAA 對比度與鍵盤操作後結案 MC-001～MC-006；4) 決定 MC-007、MC-008 及是否更新 `README` 開新版本號。
