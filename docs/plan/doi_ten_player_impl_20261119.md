# 🛠️ KẾ HOẠCH TRIỂN KHAI: Đổi tên dịch vụ "Partner" thành "Player"

> **Ngày:** 2026-11-19 · **Phiên chính:** Opus 5.5 · **Triển khai bằng:** phiên phụ, Sonnet, effort medium
> **Nhánh git:** `main` của repo `wp-content/themes/woodmart-child` · **Bật:** không cần
> Người triển khai làm đúng file này. Chỗ nào không làm được hoặc phải làm khác: ghi vào báo cáo, không tự đổi hướng.

## 1. Mục tiêu
- **Xong khi:**
  - Ngoài web và trong admin không còn chữ "Partner" mà người dùng nhìn thấy; tất cả đổi thành **"Player"** (ví dụ "Thuê Partner" → "Thuê Player").
  - Trang `/thue-player/` hoạt động; `/thue-partner/` chuyển hướng 301 sang `/thue-player/`, giữ nguyên tham số (`?game=`, `?tim=`…).
  - 24 trang trả 200; 1440px và 375px không tràn ngang; console không lỗi.
- **Không làm:**
  - Không đổi **mã nội bộ**: slug phân loại `partner`, khoá `'partner'`, `type === 'partner'`, tên hàm, class CSS (`tmdt-listpage--partner`…), tên file (`template-partners.php`, `seed-partner-styles.php`), khoá tùy chọn (`tmdt_fee_partner`…), tên thuộc tính khối (`notePartner`…), khoá trong `tmdt_url()` (`'partners'`).
  - Không sửa file spec, nhật ký cũ (`docs/log/` trước 19/11), file phân tích/kế hoạch cũ: đó là lịch sử.
  - Không làm PPT (việc sau, có ghi chú bàn giao riêng).

## 2. Quyết định đã chốt
- Người dùng chọn tên **Player**: quen với người chơi Việt (PlayerDuo), đồng bộ kiểu với Coach và Editor.
- Chỉ đổi phần hiển thị; mã nội bộ giữ `partner` để không làm hỏng lọc, popup thanh toán, dữ liệu mẫu (giống lần đổi Highlight → Dịch vụ Editor, xem `tools/rename-editor-service.php`).
- Đường dẫn đổi thành `/thue-player/`, có chuyển hướng 301 từ đường dẫn cũ.
- Thay đổi database chỉ qua hàm WordPress trong script dòng lệnh, có lưu bản sửa đổi; chạy lại không đổi gì thêm (idempotent).

## 3. File được sửa
| File | Việc | Ghi chú |
|---|---|---|
| Mọi file `*.php`, `*.js`, `*.json`, `*.css` trong theme (trừ `docs/`) có chữ "Partner" hiển thị | sửa | Khoảng 100 dòng, nhiều nhất ở `blocks/*/block.json`, `blocks/*/fields.php`, `inc/template-helpers.php` (`tmdt_service_label()`), `inc/customizer.php`, `inc/blocks.php`, `inc/demo-data.php`, `template-parts/checkout.php`, `404.php`, `search.php`, `header-tmdt.php`. Chú thích code (comment) cũng đổi cho khớp |
| `inc/template-helpers.php` | sửa | `tmdt_url()`: `'partners' => 'thue-player'` |
| `inc/blocks.php` | sửa | Chỗ ánh xạ trang `'page' => 'thue-partner'` → `'thue-player'` |
| `inc/hooks.php` | sửa | Thêm hàm `tmdt_redirect_old_partner_url()` ở `template_redirect`: đường dẫn `/thue-partner/` → `wp_safe_redirect( tmdt_url( 'partners' ) + query string, 301 )` |
| `tools/seed-demo.php`, `tools/seed-content-pages.php`, các script `tools/` khác có chữ hiển thị | sửa | Để chạy lại từ đầu cũng ra "Player" và slug `thue-player` |
| `tools/rename-partner-player.php` | tạo | Script đổi database (bước 4) |
| `docs/PROJECT_CONTEXT.md`, `docs/plan/giao_dien_plan_20261111.md` (mục 7 hướng dẫn sửa nội dung), `docs/tmdt_setup.md` (thêm script vào bảng thứ tự), `docs/misc/quyet_dinh_thiet_ke.md` (thêm 1 dòng quyết định), `docs/INDEX.md` | sửa | Tài liệu hiện hành; tài liệu lịch sử giữ nguyên |
| `docs/log/log_20261119.md` | tạo | Nhật ký |

> Chỉ sửa các file trong bảng. Cần sửa file khác: hỏi phiên chính trước.

## 4. Các bước
1. [ ] **Trước khi làm:** chạy `git status` trong `woodmart-child`. Đang có thay đổi chưa commit từ phiên chuyển khối Gutenberg (12 file) và một sửa CSS ở `assets/css/pages/account.css`. Hỏi người dùng có commit chúng trước không, để việc đổi tên là một commit riêng.
2. [ ] Kiểm tra Laragon đang chạy (`curl http://tmdt.test/` trả 200). Nếu không, nhờ người dùng bấm **Start All** trong Laragon.
3. [ ] Sửa code: tìm `grep -rIn "Partner\|partner" --include=*.php --include=*.js --include=*.json --include=*.css . | grep -v "^./docs"`, đổi chữ hiển thị (cả viết thường trong câu tiếng Việt nếu có), giữ mã nội bộ như mục 1.
4. [ ] Viết `tools/rename-partner-player.php` (mẫu: `tools/rename-editor-service.php`). Script làm các việc sau và in ra từng thay đổi:
   - Thuật ngữ `partner` của `tmdt_service`: tên → "Player" (`wp_update_term`, giữ slug); mô tả có chữ Partner thì đổi.
   - Trang `thue-partner`: tiêu đề → "Thuê Player", slug → `thue-player` (`wp_update_post`).
   - Mục menu có chữ Partner (cả 4 menu): đổi tiêu đề.
   - Nội dung mọi Trang: `parse_blocks()` → đi qua từng khối, chỉ đổi **giá trị chuỗi** trong `attrs` và chữ trong `innerHTML` / `innerContent` có "Partner"; **không đổi tên khoá** (`notePartner`) và giá trị `partner` viết thường (khoá dịch vụ) → `serialize_blocks()` → `wp_update_post` (có bản sửa đổi). Chỉ ghi khi có thay đổi.
   - `get_theme_mods()`: giá trị chuỗi có "Partner" → đổi (`set_theme_mod`).
   - Mô tả ngắn (excerpt) của Provider có chữ Partner → đổi.
   - Chạy lần hai phải báo "không có gì thay đổi".
5. [ ] Chạy script bằng `C:/laragon/bin/php/php-8.3.30-Win32-vs16-x64/php.exe wp-content/themes/woodmart-child/tools/rename-partner-player.php` (từ `C:/laragon/www/tmdt`), lưu kết quả để báo người dùng.
6. [ ] Thêm chuyển hướng 301 trong `inc/hooks.php`.
7. [ ] Cập nhật docs (mục 3).

## 5. Kiểm tra trước khi báo xong
- [ ] `php -l` mọi file PHP đã sửa; `node --check` mọi file JS đã sửa; `block.json` là JSON hợp lệ.
- [ ] `grep -rIn "Partner" . --include=*.php --include=*.js --include=*.json | grep -v "^./docs"`: chỉ còn mã nội bộ (nếu có), ghi danh sách còn lại vào báo cáo.
- [ ] Trong database: không còn "Partner" trong tiêu đề Trang, menu, tên thuật ngữ, nội dung Trang (trừ khoá thuộc tính), theme mods.
- [ ] `curl -I http://tmdt.test/thue-partner/?game=lmht` → 301 tới `/thue-player/?game=lmht`; `/thue-player/` 200.
- [ ] Mở bằng trình duyệt ở 1440px và 375px: trang chủ, `/thue-player/`, hồ sơ một Player, `/bang-xep-hang/` (tab Player), popup Thuê, `/?s=a` (nhóm "Player"), `/dang-nhap/`, `/vi/`, `/dang-ky-provider/`: chữ đúng, không tràn, console sạch. Lọc game, sắp xếp, "Xem thêm" ở trang Thuê Player vẫn chạy.
- [ ] wp-admin: Provider → Dịch vụ hiện "Player"; mở Trang chủ và Thuê Player trong trình soạn thảo, khối xem trước hiện "Player"; nhóm khối GGStudio, nhãn trong cột phải không còn "Partner".

## 6. Báo cáo (dòng đầu đúng mẫu)
`XONG: Đổi tên Partner → Player | File: <file đã đổi> | Kiểm tra: <đã chạy gì: kết quả> | Khác kế hoạch: <không / gì> | Còn lại: <không / gì>`

Sau dòng đó: liệt kê thay đổi database script đã in ra. Chưa commit; hỏi người dùng có commit không.
