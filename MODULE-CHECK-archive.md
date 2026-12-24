# tad_book3 模組檢查追蹤（封存紀錄）

本檔保存自 `MODULE-CHECK.md` 移出的較舊稽核紀錄，新的在前，內容未改寫。

### 2026-12-10 18:50 MC-019 套件升級

- 範圍：依使用者決定升級 Composer 平台與內含套件（Composer 2.11.4 下載至暫存目錄執行，未安裝到系統）。
- 新增發現：無。
- 已修正（含變更檔案）：`composer.json`、`composer.lock`、`vendor/`（`.gitignore` 已排除 `/vendor/`，但 Git 仍追蹤其中 34 個舊檔，diff 會顯示這些檔案）、`README`。
- 已驗證：MC-019 改為「已修正且已驗證」，證據見該項。
- 重新開啟：無。
- 未執行的驗證與原因：本機無 ffmpeg，自動截圖未實測（同 MC-011）；XOOPS 2.5.x 無測試站。
- 建議接手順序：使用者決定 MC-020 → MC-006 螢幕閱讀器實測 → MC-011 ffmpeg 環境測試 → XOOPS 2.5.x 回歸測試。

### 2026-12-10 18:30 MC-018 修正

- 範圍：依使用者決定在書籍與分類表單提供可見的排序欄位。
- 新增發現：無。
- 已修正（含變更檔案）：`templates/op_tad_book3_form.tpl`、`templates/op_tad_book3_cate_form.tpl`、`language/tchinese_utf8/main.php`、`language/english/main.php`、`language/tchinese_utf8/admin.php`、`language/english/admin.php`、`README`。
- 已驗證：MC-018 改為「已修正且已驗證」，證據見該項；語言檔以 PHP 8.3／8.5 `php -l` 通過。
- 重新開啟：無。
- 未執行的驗證與原因：XOOPS 2.5.x 無測試站。
- 建議接手順序：使用者決定 MC-019、MC-020 → MC-006 螢幕閱讀器實測 → MC-011 ffmpeg 環境測試 → XOOPS 2.5.x 回歸測試。

### 2026-12-10 18:10 MC-021 修正

- 範圍：依使用者決定修正 tadtools `class/TadDataCenter.php` `getData()`。
- 新增發現：無。
- 已修正（含變更檔案）：`modules/tadtools/class/TadDataCenter.php`、`modules/tadtools/README`、`README`。
- 已驗證：MC-021 改為「已修正且已驗證」，證據見該項。
- 重新開啟：無。
- 未執行的驗證與原因：actreg 的承辦人查詢本機無資料表，未實測；其他以空字串 `col_sn` 呼叫 `getData('名稱')` 的模組，回傳會改為以 `col_sn` 為鍵的全部資料（此為該分支原本設計），未逐一實測。
- 建議接手順序：使用者決定 MC-018、MC-019、MC-020 → MC-006 螢幕閱讀器實測 → MC-011 ffmpeg 環境測試 → XOOPS 2.5.x 回歸測試。

### 2026-12-10 17:40 使用者決定項目修正與無障礙實測

- 範圍：依使用者對 MC-008～MC-013 的決定修正並實測；MC-004 以惡意字串全面實測；MC-006 以瀏覽器做鍵盤焦點、對話框與對比檢查；全模組變更檔以 PHP 8.3.36／8.4.27／8.5.12 `php -l` 通過；觀看紀錄、書籍目錄、文章頁、後台頁面無 PHP 警告或 Smarty 錯誤。
- 新增發現：MC-018（排序只能拖曳）、MC-019（Composer platform 與 vendor 版本）、MC-020（由 MC-008 拆出未在決定範圍內的查詢效能項目）、MC-021（tadtools `TadDataCenter::getData()` 造成影片長度與觀看進度查不到，既有問題）；MC-004 實測時發現標題／og 標籤與後台作者名稱的跳脫問題（已修正）。
- 已修正（含變更檔案）：`class/Update.php`、`include/onUpdate.php`、`sql/mysql.sql`（MC-008）；`xoops_version.php`、`README`（MC-009）；`function.php`、`templates/op_tad_book3_form.tpl`、`language/tchinese_utf8/main.php`、`language/english/main.php`（MC-010）；`post_function.php`、`function.php`（MC-011）；`class/Tools.php`、`post_function.php`、`function.php`（MC-013）；`page.php`、`blocks/tad_book3_content.php`、`admin/main.php`（MC-004）；`css/admin.css`（MC-006 焦點樣式）。
- 已驗證：MC-004、MC-008、MC-009、MC-010、MC-013 改為「已修正且已驗證」，證據見各項。
- 重新開啟：無。
- 未執行的驗證與原因：螢幕閱讀器未實測（MC-006）；本機無 ffmpeg，自動截圖與非 Windows ffprobe 路徑未實測（MC-011）；XOOPS 2.5.x 無測試站（含 HTMLPurifier fallback）；資料庫副本 `mc_migtest` 留在本機（依規定不刪除資料庫）。
- 測試資料：沿用書 15、16、18、19，另新增書 21、分類 10、文章 175（含 XSS 測試字串），測試帳號 `mc_editor`、`mc_member`，測試群組「MC測試群組」（設為書 18 的影片群組）與 `mc_editor` 的一筆觀看進度；使用者同意保留。
- 建議接手順序：使用者決定 MC-021、MC-018、MC-019、MC-020 → MC-006 螢幕閱讀器實測 → 有 ffmpeg 的環境測 MC-011 → XOOPS 2.5.x 回歸測試。

### 2026-12-10 16:06 非管理員帳號補測

- 範圍：在本機測試站新增測試帳號 `mc_editor`（uid 2901，僅註冊會員）與 `mc_member`（uid 2902，註冊會員＋教職員），新增書 18（作者 mc_editor、全部開放）與書 19（限教職員，含一篇教職員起始日 2027-06-01 的文章），以 curl 分別登入，補測 MC-001、MC-003。測試帳號與資料未刪除。
- 新增發現：MC-017（共同編輯者無法開啟文章編輯表單，既有問題）；MC-003 的搜尋未檢查起始日期。
- 已修正（含變更檔案）：`post_function.php`（文章表單以文章所屬書籍判斷權限）、`include/search.php`（略過起始日未到的文章）；兩檔以 PHP 8.3／8.4／8.5 `php -l` 通過。
- 已驗證：MC-001、MC-003、MC-017 改為「已修正且已驗證」，證據見各項。
- 重新開啟：無。
- 未執行的驗證與原因：MC-004 只抽測、MC-006 AAA 未做瀏覽器無障礙實測；XOOPS 2.5.x 無測試站；未連資料庫做 EXPLAIN（缺 `mysql.cnf`）。
- README：未更新，等 MC-009 決定版號。
- 建議接手順序：MC-004 以惡意字串逐頁實測、MC-006 AAA 實測；之後決定 MC-009、MC-013、MC-010、MC-008、MC-011。

### 2026-12-10 15:24 本機實測驗證

- 範圍：XOOPS 2.7.4（http://localhost/，執行期 PHP 8.3.36、jQuery 4.0.0、Bootstrap 5.3.8），以訪客與管理員身分驗證 MC-001～MC-007、MC-012、MC-014；PHP 8.3／8.4／8.5 全模組 lint。測試資料：新增 MC 開頭的測試書（tbsn 15 有密碼、16 限管理員群組，並設定影片群組）、測試文章、測試分類（tbcsn 7、9），匯入產生的 tbsn 17 與 tbcsn 8 已在刪除流程中刪除；為測試區塊，把系統區塊 141～145 設為顯示於所有頁面（含訪客），141／143 數量改為 50，145 指定書籍改為 15。以上測試資料與區塊設定未還原。
- 新增發現：MC-015（作者文字框空白）、MC-016（觀看紀錄 TypeError）；另在 MC-002 發現匯出 zip 失敗、在 MC-003 發現密碼書內文經 og:description 外洩與 html_all 書名外洩，併入原編號處理。
- 已修正（含變更檔案）：`index.php`（PclZip 命名空間、匯入表單作者預設值與跳脫）、`class/pclzip.lib.php`（還原位元組字串函式）、`page.php`（未通過密碼不輸出內文與影片、觀看紀錄陣列初始化）、`html_all.php`（書籍層級群組檢查）、`function.php`（書籍表單作者預設值）。修改後的檔案以 PHP 8.3／8.4／8.5 `php -l` 通過。
- 已驗證：MC-002、MC-005、MC-007、MC-012、MC-014、MC-015、MC-016 改為「已修正且已驗證」，證據見各項。
- 重新開啟：無。
- 未執行的驗證與原因：非管理員的共同編輯者與一般會員群組帳號、群組可觀看起始日期、訪客搜尋（本站關閉）未測，故 MC-001、MC-003 維持未驗證；MC-004 只抽測；MC-006 AAA 需對比／鍵盤／螢幕閱讀器實測，未做；XOOPS 2.5.x 無測試站；`$HOME\.config\xoops-module-check\mysql.cnf` 不存在，未連資料庫執行 `SHOW INDEX`／`EXPLAIN`。
- README：未更新，頂部 5.0 已釋出，本次修正需等 MC-009 決定新版號後一併記錄。
- 建議接手順序：建立一個非管理員的共同編輯者帳號與一般會員帳號，補測 MC-001、MC-003（含起始日期）；再做 MC-006 的 AAA 瀏覽器實測；之後決定 MC-009 版號與 README，以及 MC-013、MC-010、MC-008、MC-011。

### 2026-12-10 14:26 補推後重新檢查

- 背景：使用者補推先前遺漏的 commit `21395be`（Enhance accessibility and improve UI elements across templates，18 檔），本次以該 commit 為新基準重新檢查，並將其無障礙改善合併進前次本機修正，避免互相覆蓋。
- 範圍：`21395be` 全部變更檔（css 三檔、`function.php`、`index.php`、12 個範本、`.codegraph/.gitignore`），並複查前次 MC-001 至 MC-013 修正是否仍成立。
- 合併內容：採用補推版 `css/admin.css`／`reset.css`／`module.css`（rem 單位與對比色）並保留 `prefers-reduced-motion`；目錄表格補 `thead`／`th scope` 與較深的百分比顏色；文章頁與 Markdown 頁的跳轉選單補 `aria-describedby` 提示；列操作按鈕補含文章標題的 `aria-label`（跳脫後輸出）；`doc_select()` 灰字改 `#555555`。補推版中未跳脫的 `aria-label` 標題、密碼欄 `type="text"`、舊 Bootstrap class 等未採用，維持前次修正。
- 新增發現：MC-014（`_MD_TADBOOK3_LAST_MODIFY` 未定義），已補語系常數。
- 已修正（未驗證）：MC-014；MC-001 至 MC-013 狀態不變。
- 未執行驗證與原因：同前次（無 PHP、無 XOOPS 測試站），未做執行期與 AAA 瀏覽器測試。
- README：未更新（同 MC-009，待決定版號）。
- 建議下一步順序：同前次；推送時注意上游已含 `.codegraph/.gitignore`，本機 `.gitignore` 的 `.codegraph/` 規則不影響它。
- 推送：2026-12-10 經使用者確認，41 檔（含 `AGENTS.md`、`CLAUDE.md`）已推送至 master，commit `08f3c8b`；本檔維持不進 Git。

### 2026-12-10 靜態檢查與修正

- 範圍：`index.php`、`page.php`、`post.php`／`post_function.php`、`html.php`、`html_all.php`、`markdown.php`、`ajax_file.php`、`save_book_sort.php`、`admin/`、`blocks/`、`templates/`、`function.php`、`interface.php`、`class/Tools.php`、`include/search.php`、`sql/mysql.sql`、`xoops_version.php`、`composer.json`、`css/module.css`。未檢查 `vendor/` 內部程式。
- 同步建立 `AGENTS.md`、`CLAUDE.md`（內容僅 `@AGENTS.md`），並於 `.gitignore` 補上模組指引規則（含 `*.md`，故指引檔與本檔預設不進 Git；指引檔若要推送需 force-add）。
- 新增發現：MC-001 至 MC-013。
- 已修正（未驗證）：MC-001、MC-002、MC-003、MC-004、MC-005、MC-006、MC-007、MC-012，以及 MC-008 的列表不取全文、MC-010 的 session／比較／顯示／匯出部分、MC-011 的 ffmpeg 防呆部分。
- 未執行驗證與原因：環境無 PHP，未跑 PHP 8.3／8.5 `php -l`；無 XOOPS 2.7.4／2.5.x 測試站，未做執行期、Smarty 渲染、jQuery 4、資料庫 EXPLAIN 與 AAA 瀏覽器（對比／鍵盤／螢幕閱讀器）測試。故不宣稱通過 AAA 或無漏洞。
- README：未更新。頂部為已釋出的 5.0，依慣例開啟新未釋出版本前需使用者確認（與 MC-009 一併決定）。
- 建議下一步順序：先在本機測試站驗證 MC-001 至 MC-007 與 MC-012 的修正（尤其刪除確認、排序、匯入／匯出、密碼與群組權限）；再決定 MC-009 版號與 README、MC-013 富文本清理、MC-010 密碼雜湊、MC-008 schema 遷移、MC-011 上傳政策。
