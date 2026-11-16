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
