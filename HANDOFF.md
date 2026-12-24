# 工作交接

## 目標
- 依 `MODULE-CHECK.md` 驗證並修補 tad_book3 稽核問題（XOOPS 2.7.4、PHP 8.3～8.5、Bootstrap 5、無障礙 AAA），並完成使用者決定的項目（MC-008～MC-021）。

## 已完成
- MC-001～MC-021 中 19 項「已修正且已驗證」，已精簡移入 `MODULE-CHECK.md` 的「已結案摘要」；舊稽核紀錄在 `MODULE-CHECK-archive.md`。
- tad_book3 的修改已由使用者提交（commit 48b7b0c），版號 5.1（README「Tad Book3 5.1 (尚未釋出)」共 22 項）。
- 所有變更檔已以 PHP 8.3／8.4／8.5 `php -l` 通過，並於本機 http://localhost 實測。

## 下一步（照優先順序）
1. tadtools 有未提交修改（MC-021）：`../tadtools/class/TadDataCenter.php` 與 `../tadtools/README`（4.1.2 第 8 項），請使用者確認後提交。
2. `MODULE-CHECK.md` → MC-006：模組自身已通過鍵盤焦點與對比檢查，剩螢幕閱讀器（NVDA 等）實測；佈景連結色、Bootstrap 預設按鈕、tad_adm 標頭未達 7:1，不在本模組範圍。
3. `MODULE-CHECK.md` → MC-011：需在有 ffmpeg／ffprobe 的環境（含 Linux 主機）測影片自動截圖；本機未安裝 ffmpeg。
4. XOOPS 2.5.x 回歸測試（無測試站），重點：HTMLPurifier 不存在時 `Tools::purify()` 的 FilterInput 備援、資料表升級 `go_update_51()`。
5. 兩項都結案後可再「精簡 MODULE-CHECK.md」。

## 動過的檔案
- tad_book3：已全數提交於 48b7b0c（含 `vendor/`、`composer.lock`）。
- `../tadtools/class/TadDataCenter.php` `getData()`（約 546 行）— 有資料名稱但 `col_sn` 為空字串時不加 `col_sn` 條件；`col_sn` 為 0 照舊過濾。
- `../tadtools/README` — 4.1.2 加一筆。

## 已做的決策
- MC-008 完整遷移（InnoDB＋utf8mb4），MC-010 密碼雜湊＋session 限次（清 cookie 會重置次數，使用者接受）。
- MC-013 只在儲存時淨化、管理員不淨化、既有資料不動。
- MC-021 修在 tadtools 而非模組內繞過，讓 actreg 等模組一併受益（actreg 本機無資料表未實測）。
- MC-018 採表單可見排序欄位，保留拖曳。

## 試過但行不通的方法
- `sed -i` 編輯 CRLF 檔會被改成 LF → 改用 python 以位元組讀寫並保留 CRLF。
- 瀏覽器改 CSS 後仍讀到快取 → 先開該 CSS 網址 reload 再測。

## 長期有效的知識
- 測試站留存資料（使用者同意保留）：書 15、16、18～21，分類 7、9、10，文章 175（含 XSS 字串），帳號 `mc_editor`（書 18 作者）、`mc_member`（教職員），群組「MC測試群組」（書 18 影片群組），區塊 141～145 設定改為全頁顯示，資料庫副本 `mc_migtest`。
- 本機沒有全域 composer；需要時下載 composer.phar 到暫存目錄，以 php83 執行。
