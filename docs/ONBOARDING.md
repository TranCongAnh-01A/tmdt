# ONBOARDING — Tài liệu Hướng dẫn Thành viên Mới

> ⚠️ File nằm trong danh sách ngoại lệ (G.2) — **luôn ghi đè/cập nhật trực tiếp**, không đính kèm ngày tháng.
> Nội dung được tạo/cập nhật tự động khi dùng trigger `#onboard` (xem E.13).

**Cập nhật lần cuối:** 2026-11-12

---

## 1. Tổng quan Kiến trúc Dự án
- Mô hình kiến trúc: child theme WordPress (Woodmart Child). Code chỉ lo hiển thị; nội dung (trang, menu, Provider, game, chữ ở hero) quản lý trong wp-admin.
- Sơ đồ tổng quan:
```mermaid
flowchart TD
    A[Template: front-page.php, page-templates/, single-tmdt_provider.php] --> B[Hàm lấy dữ liệu: inc/data.php, inc/setup.php, inc/customizer.php]
    B --> C[WordPress: post type tmdt_provider, taxonomy tmdt_service và tmdt_game, menu, theme_mod]
```

## 2. Danh sách Tech Stack Đang Sử Dụng
| Thành phần | Công nghệ | Phiên bản |
|---|---|---|
| CMS | WordPress | 6.9 |
| Theme | Woodmart + Woodmart Child | 8.2.7 |
| Ngôn ngữ | PHP / CSS / JavaScript thuần | PHP 8.3.30 |
| Môi trường local | Laragon (Apache + MySQL) | — |

## 3. Quy ước Viết Code của Team
- **Naming convention:** tiền tố `tmdt_` cho hàm/hook/handle, `tmdt-` cho class CSS, text domain `woodmart-child`. Chuỗi hiển thị bọc trong `__()` / `esc_html_e()`.
- **Cấu trúc thư mục:**
```
wp-content/themes/woodmart-child/
├── functions.php        # Chỉ require các file trong inc/
├── inc/                 # Logic: setup, customizer, post-types, data, template-helpers, enqueue
├── page-templates/      # Template gán cho Trang trong admin
├── template-parts/      # Thành phần dùng lại
├── assets/css|js|images/
└── tools/               # Script dòng lệnh (seed-demo.php)
```
- **Quy tắc code khác:** không gắn cứng nội dung vào PHP; escape khi in ra, sanitize khi nhận; CSS/JS nạp qua `wp_enqueue_*`. Chi tiết tại `CLAUDE.md` và [LOCAL_RULE.md](./LOCAL_RULE.md).
- **Thiết kế:** giao diện v2 theo bố cục PlayDuo, bộ màu "Đêm sao" (biến trong `:root` của `main.css`). Tinh chỉnh theo [lộ trình phiên](./plan/tinh_chinh_giao_dien_plan_20261116.md).

## 4. Luồng Làm việc với Git
- Repo: chỉ thư mục `woodmart-child`, nhánh `main`, GitHub https://github.com/TranCongAnh-01A/tmdt
- `docs/` và `CLAUDE.md` nằm **ngoài** repo.
- Quy tắc commit: `<Loại_commit>: <Mô tả bằng Tiếng Việt>`. Chỉ commit khi người dùng yêu cầu.
- Dữ liệu trong database (trang, menu, Provider) không nằm trong git; dựng lại bằng `tools/seed-demo.php` (xem [tmdt_setup.md](./tmdt_setup.md)).

## 5. Danh sách File/Module Trọng yếu Cần Đọc Trước
| Thứ tự | File/Module | Lý do cần đọc |
|---|---|---|
| 1 | [PROJECT_CONTEXT.md](./PROJECT_CONTEXT.md) | Nắm bối cảnh & ràng buộc dự án |
| 2 | [LOCAL_RULE.md](./LOCAL_RULE.md) và `CLAUDE.md` | Quy tắc riêng của dự án |
| 3 | [spec/nen_tang_thue_game_spec_20261111.md](./spec/nen_tang_thue_game_spec_20261111.md) | Nghiệp vụ: 3 dịch vụ, kim cương, quy trình thuê |
| 4 | [plan/giao_dien_plan_20261111.md](./plan/giao_dien_plan_20261111.md) | Hệ thống thiết kế, danh sách màn hình, nội dung nào sửa ở đâu |
| 5 | [plan/tinh_chinh_giao_dien_plan_20261116.md](./plan/tinh_chinh_giao_dien_plan_20261116.md) | Lộ trình tinh chỉnh giao diện theo phiên (đang làm) |
| 5 | `woodmart-child/inc/data.php`, `inc/post-types.php` | Cách lấy và lưu dữ liệu Provider |

## 6. Câu hỏi Thường gặp (FAQ)
- **Q:** Sửa tên thương hiệu, tiêu đề trang chủ ở đâu?
  **A:** Tên thương hiệu: wp-admin → Giao diện → Tùy biến → GGStudio. Chữ của từng trang (kể cả trang chủ): Trang → chọn trang → Sửa → khối GGStudio. Xem [hướng dẫn sửa nội dung](./misc/huong_dan_sua_noi_dung_admin.md).
- **Q:** Thêm một Partner mới?
  **A:** wp-admin → Provider → Thêm mới; chọn Dịch vụ, Game, ảnh, điền khung "Thông tin Provider".
- **Q:** Chạy script bằng PHP dòng lệnh báo "không hỗ trợ MySQL"?
  **A:** Dùng `C:/laragon/bin/php/php-8.3.30-Win32-vs16-x64/php.exe`, không dùng bản 8.3.36.
