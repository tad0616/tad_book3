# tad_book3（電子書）開發指引

## 模組概述

- 用途：XOOPS 電子書模組。書籍（`tad_book3`）下以章／節／段／小節四層編號組織文章（`tad_book3_docs`），支援分類、共同編輯者、閱讀／影片群組權限、書籍密碼、影片上傳與觀看進度紀錄、書籍匯入／匯出、Markdown 與 HTML 下載，以及五個區塊（隨機書籍、最新文章、書籍列表、目前書籍目錄、指定書籍目錄）。
- 重要入口與目錄：
  - 前台：`index.php`（書籍列表、書籍目錄、書籍新增／編輯／匯入）、`page.php`（文章閱讀、觀看紀錄）、`post.php`＋`post_function.php`（文章新增／編輯表單）、`html.php`／`html_all.php`／`markdown.php`（下載格式）、`ajax_file.php`（影片進度／長度紀錄）、`save_book_sort.php`（書籍拖曳排序）
  - 後台：`admin/main.php`（分類管理、書籍列表）、`admin/save_sort.php`（分類排序）
  - 共用：`function.php`（書籍／文章函式與權限判斷）、`interface.php`（工具列選單）、`class/Tools.php`（群組權限、章節編號、書籍封面）、`class/Update.php`（升級檢查）、`blocks/`、`templates/`、`sql/mysql.sql`、`include/onInstall.php`／`onUpdate.php`／`onUninstall.php`／`search.php`
- 依賴 tadtools（Utility、CkEditor、TadDataCenter、TadFiles、VideoJs、SweetAlert2、Ztree、TreeTable 等）；`vendor/` 內含 league/html-to-markdown 與 php-ffmpeg（`composer.json`）。

## 上層 XOOPS 開發指引

- 網站層共用規範：`../../CLAUDE.md`（相對於本檔）。已在 context 中就不重讀；否則在修改程式／樣板／資料表或安排測試前先讀。
- 讀不到時明確回報；與本檔規則衝突時先指出，不自行取捨。

## 開工前讀什麼

| 任務主題 | 先讀文件 |
|---|---|
| 模組功能與版本歷程 | `README` |
| 資料表結構 | `sql/mysql.sql`、`class/Update.php`、`include/onUpdate.php` |
| 權限模型 | `function.php` 的 `chk_edit_power()`、`class/Tools.php` 的 `chk_power()`／`get_start_ts()` |

## 編碼慣例

- **無障礙修正 API**：程式中凡有呼叫 `Wcag::amend()` 者，一律改用 `AccessibilityFixer::of()`；新增程式也不得再使用 `Wcag::amend()`。改寫時一併確認 `use` 匯入與命名空間正確，並核對參數與回傳值的用法與原呼叫相符。
- 權限分三層，修改任一入口時三層都要檢查：模組管理員（`$tad_book3_adm`）、書籍共同編輯者（`tad_book3.author` 逗號分隔 uid，以 `chk_edit_power()` 判斷）、閱讀／影片群組（書籍與文章各有 `read_group`／`video_group`，以 `Tools::chk_power()` 同時判斷，另有 `TadDataCenter` 儲存的群組可觀看起始日期）。表單頁的權限檢查不能取代送出端（insert／update／delete）的檢查。
- 書籍密碼：`check_passwd()` 驗證通過後寫入 `$_SESSION['tad_book3_passwd'][tbsn]`，各入口一律以 `tad_book3_passwd_ok()` 判斷（`page.php`、`html.php`、`html_all.php`、`markdown.php`、目前書籍目錄區塊）。新增下載、區塊或匯出入口時必須一併檢查，不可只檢查群組權限；隨機書籍、最新文章、指定書籍目錄區塊與 `include/search.php` 直接略過有密碼的書籍。
- 會改變資料的操作一律以 POST 送出，並在處理端呼叫 `function.php` 的 `tad_book3_check_token()`；刪除確認使用 `tad_book3_delete_confirm()`（SweetAlert2 以 POST 送出，權杖放在 body）；AJAX 排序（`save_book_sort.php`、`admin/save_sort.php`）以 `$GLOBALS['xoopsSecurity']->check(false)` 驗證。
- 文章四層編號（category／page／paragraph／sort）的插入、刪除會連動調整同層編號（`check_update_cpps_add()`／`check_update_cpps_del()`），修改排序邏輯時須一併核對這兩支函式與 `Tools::mk_category()`。
- 影片、字幕、截圖與觀看進度經 tadtools `TadFiles`（由 `function.php` 的 `tad_book3_files()` 取得）／`TadDataCenter` 存放在 `uploads/tad_book3/` 與 `tad_book3_files_center`／`tad_book3_data_center`；`ajax_file.php` 的 `col_name`／`col_sn` 對應方式見 `page.php` 的 VideoJs 設定，改動時兩邊要同步。

## 邊界

- 書籍匯入（`import_book()`）會執行上傳的 SQL 檔，屬高風險入口；未經確認不得放寬其權限或改動匯入格式，匯出（`tad_book3_export()`）產生的 SQL 格式與匯入端必須保持相容。
- 不得把書籍密碼輸出到列表、匯出檔或紀錄中；`tad_book3_export()` 匯出時 `passwd` 欄必須保持清空。

## 驗證

- 本機 XOOPS 測試站（模組置於 `modules/tad_book3/`，需 tadtools）實測：書籍／文章新增編輯刪除、分類管理、群組與密碼權限、影片上傳與進度、匯入／匯出、五個區塊與搜尋。

## 瀏覽網站

需要瀏覽或操作網頁時使用 ego-browser skill。需要登入時記下 TaskSpace ID，呼叫 `handOff()` 後停下（不呼叫 `finish()`），等我回覆「已登入」或「登入完成」再接回同一個 TaskSpace。

## 修補追蹤與交接

若模組根目錄有 `MODULE-CHECK.md`，接手稽核或修補前先讀問題清單與最近一筆紀錄（最新在最上方），再依問題編號核對原始碼及驗證結果。「已修正但未驗證」不等於結案。追蹤檔不是開發指引，也不構成修改授權。
