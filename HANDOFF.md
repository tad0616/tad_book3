# 工作交接

## 目標
- 依 `MODULE-CHECK.md` 完成 tad_book3 稽核修補並釋出（XOOPS 2.7.4、PHP 8.3～8.5、Bootstrap 5、無障礙 AAA）。

## 已完成
- 5.2 已於 2026-12-25 打包並上架 XOOPS 輕鬆架官網（module_sn 25、update_sn 2190），訂閱通知已發送；已確認 ZIP 內容與官網頁面，未從官網下載安裝測試。
- MC-001～MC-025 已結案，摘要與驗證日期見 `MODULE-CHECK.md`，較舊的稽核紀錄在 `MODULE-CHECK-archive.md`。
- 5.2 程式已提交（a70c735）並推送；MC-021 的 tadtools 修改也已提交，官網已有 TadTools 4.1.4。

## 下一步（照優先順序）
1. `MODULE-CHECK.md` → MC-026：編輯文章時直接上傳新影片是否要取代舊影片，待使用者決定。
2. `MODULE-CHECK.md` → MC-027：刪除書籍時是否一併刪除封面圖與觀看紀錄，待使用者決定。
3. XOOPS 2.5.x 回歸測試（阻礙：無測試站），重點：沒有 HTMLPurifier 時 `Tools::purify()` 的 FilterInput 備援、資料表升級 `go_update_51()`。
4. 在有 ffmpeg／ffprobe 的環境（含 Linux 主機）測影片自動截圖（阻礙：本機未安裝）。

## 已做的決策
- 附件改用 TadFiles，因此最低需求為 TadTools 4.1.3；正式站要先更新 TadTools 再更新本模組。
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
