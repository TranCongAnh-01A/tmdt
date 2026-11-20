# Cài đặt và chạy dự án `tmdt`

**Cập nhật lần cuối:** 2026-11-12

## 1. Yêu cầu
- Laragon (Apache + MySQL), site đặt tại `C:\laragon\www\tmdt`, tên miền `http://tmdt.test`.
- PHP 8.3.30 (bản Laragon đang dùng cho web). Bản 8.3.36 chưa bật MySQL nên không dùng để chạy script.
- Theme Woodmart 8.2.7 và plugin Woodmart Core đã có sẵn trong `wp-content`.

## 2. Chạy site
1. Mở Laragon, bấm **Start All** (bật Apache và MySQL).
2. Mở `http://tmdt.test/`. Trang quản trị: `http://tmdt.test/wp-admin/`.
3. Theme đang dùng: **Woodmart Child** (Giao diện → Giao diện).

## 3. Tạo dữ liệu mẫu (khi dựng lại trên máy khác hoặc DB trống)
Script tạo dịch vụ, game, 6 ảnh trong Thư viện, 15 Provider, các trang, 3 menu và đặt trang chủ tĩnh. Chạy lại không tạo trùng, chỉ thêm chứ không xoá.

```bash
cd C:/laragon/www/tmdt
```

```bash
C:/laragon/bin/php/php-8.3.30-Win32-vs16-x64/php.exe wp-content/themes/woodmart-child/tools/seed-demo.php
```

`seed-demo.php` chỉ tạo trang khi chưa có, và vẫn chứa nội dung **cũ** của 4 trang chữ. Muốn dữ liệu giống site hiện tại (17/11/2026) thì chạy tiếp các script dưới đây, **đúng thứ tự** (cùng thư mục `C:/laragon/www/tmdt`, cùng `php.exe` như trên). Script nào chạy lại cũng không tạo trùng.

| Thứ tự | Script trong `wp-content/themes/woodmart-child/tools/` | Làm gì |
|---|---|---|
| 1 | `seed-demo.php` | Dịch vụ, game, trang, menu, trang chủ tĩnh |
| 2 | `seed-zzz.php` | Ảnh nhân vật làm Provider mẫu + icon game (cần thư mục ảnh gốc ghi trong đầu file) |
| 3 | `seed-partner-styles.php` | Gán phong cách cho Player mẫu |
| 4 | `rename-editor-service.php` | Đổi tên "Highlight" → "Dịch vụ Editor", slug `/dich-vu-editor/` |
| 5 | `seed-content-pages.php` | Viết lại nội dung 4 trang chữ (Điều khoản, Chính sách, Hỗ trợ, Quy tắc) |
| 6 | `seed-proof-works.php "<thư mục>"` | Ảnh minh chứng rank (hồ sơ Coach) + 2 video, 3 ảnh sản phẩm (hồ sơ Editor). Cần thư mục có `hinh1..3.png`, `video1..2.mp4` (mặc định ghi trong đầu file) |
| 7 | `seed-page-blocks.php` | Ghi khối GGStudio vào nội dung các Trang (bố cục ở `tmdt_block_layouts()` trong `inc/blocks.php`). Chỉ ghi Trang chưa có khối GGStudio; thêm `--force` để dựng lại bố cục mặc định, thêm tên bố cục (vd `ranking`) để chỉ ghi một Trang. Bản cũ nằm trong Bản sửa đổi của Trang |
| 8 | `rename-partner-player.php` | Đổi chữ "Partner" → "Player" trong database (Dịch vụ, Trang, nội dung khối), slug `/thue-player/`; chạy lại không đổi gì thêm |
| 9 | `seed-provider-profile-page.php` | Tạo Trang "Hồ sơ Provider" (`/ho-so-provider/`, khối GGStudio) và mục menu trong nhóm Provider của Menu Tài khoản. Chỉ thêm, chạy lại không trùng |

Tài khoản demo cho thuyết trình (không nằm trong thứ tự trên, tự chọn mật khẩu khi chạy, chạy lại để đổi mật khẩu):

```bash
C:/laragon/bin/php/php-8.3.30-Win32-vs16-x64/php.exe wp-content/themes/woodmart-child/tools/seed-demo-user.php "<mật khẩu của bạn>"
```

Tạo user `demo` (demo@ggstudio.test), tên "Gà Mờ Leo Rank", số dư 1.910 kim cương.

### Ví kim cương và WooCommerce (20/11/2026)
```bash
php wp-content/themes/woodmart-child/tools/setup-woocommerce.php   # VND, tắt Sắp ra mắt, BACS giả lập (chỉ local), 14 sản phẩm gói
php wp-content/themes/woodmart-child/tools/sync-topup-products.php # chỉ đồng bộ sản phẩm gói sau khi đổi bảng gói
```
Bảng sổ cái `wp_tmdt_ledger` tự tạo khi site chạy. Lên host: xem [misc/trien_khai_host_sepay.md](./misc/trien_khai_host_sepay.md).

## 4. Lấy code và lưu thay đổi
Code nằm trong repo GitHub https://github.com/TranCongAnh-01A/tmdt (chỉ thư mục `woodmart-child`, gồm cả `docs/`).

Lưu thay đổi (chạy trong `wp-content/themes/woodmart-child`):
```bash
git add -A
```
```bash
git commit -m "Mô tả thay đổi"
```
```bash
git push
```

## 5. Debug
Bật tạm trong `wp-config.php`: `WP_DEBUG` = true, `WP_DEBUG_LOG` = true, `WP_DEBUG_DISPLAY` = false, rồi xem `wp-content/debug.log`. Tắt lại khi xong.

Kiểm tra cú pháp PHP:
```bash
C:/laragon/bin/php/php-8.3.30-Win32-vs16-x64/php.exe -l <file>
```

## 6. Công cụ hỗ trợ thiết kế
- **UI UX Pro Max:** sub-server của MCP `agents-mcp-server` tại `D:\mcp_server\mcp_modules\sub_server\ui-ux-pro-max-skill\`, gọi qua `call_sub_server` (`search_ui_ux`, `search_stack_guidelines`, `generate_design_system`).
- MCP `agents-mcp-server` khai báo trong `C:\laragon\www\tmdt\.mcp.json`, chỉ chạy khi mở dự án này.
- Hướng dẫn chống giao diện "AI": bộ skill impeccable (https://github.com/pbakaus/impeccable), đã tóm tắt vào [plan giao diện](./plan/giao_dien_plan_20261111.md).
