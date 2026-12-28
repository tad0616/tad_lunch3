# tad_lunch3 開發指引

## 模組概述

- 用途：介接教育部「校園食材登錄平臺」（`https://fatraceschool.k12ea.gov.tw`）API，依設定的學校代碼與日期抓取學校、供餐與菜色資料，透過 `TadDataCenter` 快取至資料庫，並在前台頁面與「今日午餐資訊」區塊顯示。
- 重要入口與目錄：
  - `xoops_version.php`：模組資訊、偏好設定（`SchoolId`、`lunch_note`）、資料表、模板與區塊定義。
  - `index.php`：前台主頁，依日期顯示午餐資訊，並支援 `op=re_get` 清除快取後重新擷取。
  - `admin/main.php`、`admin/menu.php`：後台設定說明頁與選單。
  - `blocks/tad_lunch3_today.php`：「今日午餐資訊」區塊顯示（`tad_lunch3_today`）與編輯表單（`tad_lunch3_today_edit`）。
  - `class/Tools.php`：外部 API 擷取工具（`Tools::get_lunch_content()`）。
  - `class/Update.php`、`include/onInstall.php`、`include/onUpdate.php`、`include/onUninstall.php`：安裝、升級與反安裝掛鉤。
  - `preloads/core.php`、`preloads/autoloader.php`：註冊 `XoopsModules\Tad_lunch3` PSR-4 自動載入器。
  - `sql/mysql.sql`：資料表 `tad_lunch3_data_center` 結構定義。
  - `templates/`、`templates/blocks/`：前台、後台與區塊 Smarty 模板（`.tpl`）。
  - `language/tchinese_utf8/`、`language/english/`：多語系常數與 `changelog.txt`。

## 上層 XOOPS 開發指引

- 網站層共用規範：`../../CLAUDE.md`（相對於本檔）。已在 context 中就不重讀；否則在修改程式／樣板／資料表或安排測試前先讀。
- 讀不到時明確回報；與本檔規則衝突時先指出，不自行取捨。

## 開工前讀什麼

| 任務主題 | 先讀文件 |
|---|---|
| 模組設定、偏好設定與區塊註冊 | `xoops_version.php` |
| 前台查詢、快取與重新擷取流程 | `index.php` |
| 今日午餐區塊顯示與選項設定 | `blocks/tad_lunch3_today.php` |
| 校園食材登錄平臺 API 擷取邏輯 | `class/Tools.php` |
| 資料表結構與升級邏輯 | `sql/mysql.sql`、`include/onUpdate.php`、`class/Update.php` |
| 版本更新歷史 | `README` |

## 編碼慣例

- 類別命名空間為 `XoopsModules\Tad_lunch3`（對應 `class/`），由 `preloads/autoloader.php` 載入。
- 午餐資料快取一律透過 `tadtools` 的 `TadDataCenter('tad_lunch3')` 讀寫（`col_name='SchoolId'`，以 `Y-m-d` 日期為 `data_name` 儲存 JSON 或錯誤訊息）。
- 偏好設定 `SchoolId` 支援多校代碼，以半形分號 `;` 分隔；區塊 `$options[7]` 以半形逗號 `,` 分隔。
- 外部 API 請求統一經由 `Tools::get_lunch_content()` 呼叫，避免在頁面或區塊重複實作 cURL。
- **無障礙修正 API**：程式中凡有呼叫 `Wcag::amend()` 者，一律改用 `AccessibilityFixer::of()`；新增程式也不得再使用 `Wcag::amend()`。改寫時一併確認 `use` 匯入與命名空間正確，並核對參數與回傳值的用法與原呼叫相符。

## 邊界

- 資料來源依賴外部「校園食材登錄平臺」（`https://fatraceschool.k12ea.gov.tw`）API；非供餐日、API 無回應或遭 Cloudflare 阻擋時，會將錯誤訊息快取於 `tad_lunch3_data_center`，需透過 `re_get` 清除該日期快取才會重新擷取。
- 安裝與反安裝掛鉤會建立或更名 `XOOPS_ROOT_PATH/uploads/tad_lunch3`（反安裝時備份為 `tad_lunch3_bak_YYYYMMDD`），修改時勿刪除既有檔案。

## 驗證

- PHP 語法檢查（PowerShell，於模組根目錄執行，分別以 PHP 8.3 與 8.5 檢查）：
  - `Get-ChildItem -Recurse -Filter *.php | ForEach-Object { C:\Users\tad\tn\UniServerZ\core\php83\php.exe -l $_.FullName }`
  - `Get-ChildItem -Recurse -Filter *.php | ForEach-Object { C:\Users\tad\tn\UniServerZ\core\php85\php.exe -l $_.FullName }`
- 前台功能驗證：開啟 `http://localhost/modules/tad_lunch3/index.php`，切換日期確認餐點資訊或無資料提示正常顯示；執行重新擷取（`op=re_get`）確認能清除快取並重新載入。
- 區塊與後台驗證：在後台檢視 `http://localhost/modules/tad_lunch3/admin/main.php` 設定說明頁無錯誤，並確認「今日午餐資訊」區塊可正常編輯設定與顯示。

## 瀏覽網站

需要瀏覽或操作網頁時使用 ego-browser skill。需要登入時記下 TaskSpace ID，呼叫 `handOff()` 後停下（不呼叫 `finish()`），等我回覆「已登入」或「登入完成」再接回同一個 TaskSpace。

## 修補追蹤與交接

若模組根目錄有 `MODULE-CHECK.md`，接手稽核或修補前先讀問題清單與最近一筆紀錄（最新在最上方），再依問題編號核對原始碼及驗證結果。「已修正但未驗證」不等於結案。追蹤檔不是開發指引，也不構成修改授權。
