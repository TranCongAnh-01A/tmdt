# Kế hoạch tinh chỉnh và tạo giao diện — chia theo phiên

**Ngày lập:** 16/11/2026 · **Áp dụng cho:** giao diện v2 (bố cục PlayDuo, bộ màu "Đêm sao")

Người dùng sẽ tự chỉnh từng trang theo ý mình. File này chia việc thành các **phiên**: mỗi phiên là một cuộc trò chuyện mới với Claude Code, làm xong thì ghi nhật ký rồi đóng. Chia theo phiên để cuộc trò chuyện ngắn (đỡ tốn hạn mức), và để **chỉnh phần dùng chung trước, trang riêng sau**: chỉnh bên này không làm bên kia lệch.

---

## 1. Trạng thái khi bắt đầu (16/11/2026)

- Giao diện v2 đã có đủ các trang: trang chủ, 3 trang thuê, hồ sơ Provider + hộp chat trượt, Tin nhắn, Bảng xếp hạng, khu tài khoản (8 trang), Đăng nhập / Đăng ký, trang chữ. Chi tiết file ở mục "Giao diện v2" của `docs/plan/giao_dien_plan_20261111.md`.
- Màu: bộ **"Đêm sao"**, đã áp ngày 15/11 (`docs/log/log_20261115.md`). Toàn bộ màu nằm trong khối `:root` đầu file `wp-content/themes/woodmart-child/assets/css/main.css`. Font: Be Vietnam Pro.
- **Chưa có chế độ tối**: CSS còn khoảng 70 chỗ ghi thẳng `#fff`.
- Dữ liệu nghiệp vụ (ví, đơn, tin nhắn, đánh giá, xếp hạng) là **số minh họa** trong `inc/demo-data.php`. Provider, game, trang, menu, mệnh giá, phí là dữ liệu thật trong admin.
- **Chưa commit** từ `bf1dd71`. Nên commit trước khi mở Phiên 1 để có mốc quay lại.

---

## 2. Thứ tự các phiên

| Phiên | Nội dung | Ảnh hưởng tới | Model · effort · skill/plugin |
|---|---|---|---|
| **1** | Nền tảng: nút, chip, ô nhập, khung panel; header + menu avatar + footer; (tùy chọn) chế độ tối | Mọi trang | Sonnet · medium · plugin `impeccable` |
| **2** | Khối dùng chung: thẻ Provider, cột game bên trái, hộp chat | Trang chủ, 3 trang thuê, hồ sơ, Tin nhắn, hộp chat trên mọi trang | Sonnet · medium · plugin `impeccable` |
| **3** | Trang chủ + 3 trang Thuê Partner / Coach / Highlight | 4 trang | Sonnet · medium · plugin `impeccable` |
| **4** | Hồ sơ Provider + trang Tin nhắn + Bảng xếp hạng | 3 trang | Sonnet · medium · plugin `impeccable` |
| **5** | Khu tài khoản: khung + menu trái, rồi 8 trang con | 8 trang | Sonnet · medium · plugin `impeccable` |
| **6** | Đăng nhập / Đăng ký, trang chữ; kiểm tra mobile toàn bộ | Toàn site | Sonnet · low |
| **7** | Gắn plugin thanh toán vào Nạp kim cương | Nạp kim cương, Ví | Sonnet làm, **Opus review** (thanh toán) |

Quy tắc chung:
- Không bỏ qua thứ tự: Phiên 1–2 là phần dùng chung. Làm trang riêng trước rồi mới sửa phần chung thì phải sửa lại trang.
- Hạn mức tuần trên 50%: vẫn dùng Sonnet (đã đúng bảng). Trên 80%: chỉ Sonnet/Haiku, chạy một phiên một lúc.
- Bố cục và màu đã do người dùng chốt (giống ảnh PlayDuo). Khi bật `impeccable`, chỉ dùng nó để kiểm tra khoảng cách, tương phản, khả năng truy cập; **không** tự đổi bố cục, gradient hay chữ VIP/NEW mờ (CLAUDE.md: yêu cầu giống ảnh mẫu được ưu tiên).
- Hết mỗi phiên: kiểm tra (mục 4), ghi nhật ký `docs/log/log_YYYYMMDD.md`, đánh dấu phiên đã xong ở mục 5 file này, đề xuất commit.

---

## 3. Chi tiết từng phiên

### Phiên 1 — Nền tảng

| Việc | File | Ghi chú |
|---|---|---|
| Biến màu, font, bo góc, bóng | `assets/css/main.css` mục 1 (`:root`), `inc/enqueue.php` (font) | Đã áp "Đêm sao", chỉ chỉnh thêm nếu người dùng muốn |
| Nút, chip, ô nhập, panel | `main.css` mục 2–3 (`.tmdt-btn`, `.tmdt-chip`, `.tmdt-field`, `.tmdt-panel`) | Class dùng chung: sửa ở đây là đổi mọi trang |
| Header, menu avatar | `header-tmdt.php`, `main.css` mục 4 | Menu lấy từ admin: "Menu chính", "Tài khoản" |
| Footer, nút chat nổi | `footer-tmdt.php`, `main.css` mục 5 và `.tmdt-chatfab` | Chữ chân trang: Tùy biến → DuoHub |
| (Tùy chọn) Chế độ tối | `main.css`: đổi `#fff` → `var(--tmdt-surface)`, thêm khối `[data-theme="dark"]` | Lấy màu tối từ file xuất của Bảng chỉnh màu; cần nút bật/tắt trên header |

Trang phải xem lại sau khi xong: trang chủ, một trang thuê, hồ sơ, Ví, Đăng nhập.

### Phiên 2 — Khối dùng chung

| Việc | File |
|---|---|
| Thẻ Provider (ảnh, điểm, tên, mô tả, giá, ô game) | `template-parts/card-provider.php`, `main.css` mục 6–7 |
| Cột game bên trái | `template-parts/game-sidebar.php`, `main.css` mục 8 ("Cột game bên trái") |
| Hộp chat (trượt + trang Tin nhắn) | `template-parts/chat.php`, `main.css` mục 11, `assets/js/main.js` ("Hộp trò chuyện") |

Lưu ý: kích thước thẻ quyết định số cột lưới (`.tmdt-grid--4`, `--5`). Chỉnh thẻ xong mới chỉnh lưới ở Phiên 3.

### Phiên 3 — Trang chủ và 3 trang thuê

| Việc | File |
|---|---|
| Trang chủ: banner, dòng "vừa thuê", Đang online, 3 khối thẻ | `front-page.php`, `main.css` mục 8 |
| Thuê Partner / Coach / Highlight | `template-parts/list-page.php` (cả 3 trang dùng chung); `page-templates/template-partners.php`, `template-coaches.php`, `template-editors.php` chỉ gọi file này |

Lưu ý: Partner **không** lọc theo game (spec 4.2). Muốn 3 trang khác nhau thì thêm điều kiện theo `$tmdt_type` trong `list-page.php`. Chữ banner sửa ở Tùy biến → DuoHub.

### Phiên 4 — Hồ sơ, Tin nhắn, Bảng xếp hạng

| Việc | File |
|---|---|
| Hồ sơ Provider | `single-tmdt_provider.php`, `main.css` mục 10 |
| Trang Tin nhắn | `page-templates/template-chat.php` (phần chat đã chỉnh ở Phiên 2) |
| Bảng xếp hạng | `page-templates/template-ranking.php`, `main.css` mục 12, `main.js` ("Bảng xếp hạng") |

Số liệu hồ sơ / đánh giá / xếp hạng: `inc/demo-data.php` (`tmdt_demo_profile_stats`, `tmdt_demo_reviews`, `tmdt_demo_rankings`).

### Phiên 5 — Khu tài khoản

Làm **khung chung trước**: `template-parts/account-start.php`, `account-end.php`, `main.css` mục 13. Sau đó lần lượt:

1. Tổng quan: `template-provider-dashboard.php`
2. Thông tin cá nhân: `template-profile-edit.php`
3. Danh sách theo dõi: `template-following.php`
4. Lịch sử đặt đơn: `template-orders.php`
5. Ví: `template-wallet.php`, rồi Lịch sử ví: `template-wallet-history.php`
6. Trở thành Provider: `template-provider-apply.php` (phí đăng ký lấy từ Tùy biến)
7. Nạp kim cương: `template-topup.php`, để **cuối**: Phiên 7 gắn plugin vào form này, giữ nguyên `<form data-topup>` và các ô `name="goi"`, `name="phuong-thuc"`.

Menu trái lấy từ admin: Giao diện → Thiết lập Menu → "Tài khoản".

### Phiên 6 — Hoàn thiện

- Đăng nhập / Đăng ký: `template-parts/auth.php`. Trang chữ: `page-templates/template-content.php`, `main.css` mục 14.
- Kiểm tra mobile 375px toàn site: `main.css` mục 15.
- Rà lại chữ hiển thị: bọc `__()` / `esc_html_e()`, không viết cứng nội dung quản lý được trong admin.

### Phiên 7 — Plugin thanh toán

Theo CLAUDE.md, mục "Quy tắc gắn plugin": cài VNPay hoặc PayOS từ nguồn chính hãng, code tích hợp đặt trong `inc/plugin-<tên>.php` và bọc kiểm tra plugin đang bật. Phải review bằng Opus trước khi coi là xong.

---

## 4. Tạo màn hình mới (khi cần thêm trang)

1. Tạo `page-templates/template-<ten>.php` có dòng `Template Name: DuoHub: <Tên>`, gọi `get_header( 'tmdt' )` / `get_footer( 'tmdt' )`. Trang thuộc khu tài khoản thì bọc nội dung giữa `get_template_part( 'template-parts/account-start' )` và `account-end`.
2. Lấy dữ liệu qua hàm trong `inc/data.php`, `inc/template-helpers.php`, `inc/demo-data.php`. Template không tự truy vấn.
3. Thêm slug vào `tmdt_url()` (`inc/template-helpers.php`) nếu trang khác cần link tới. Thêm icon menu ở `tmdt_menu_icon()` nếu trang nằm trong menu.
4. Tạo Trang trong admin: thêm vào mảng `$pages` của `tools/seed-demo.php` rồi chạy `C:/laragon/bin/php/php-8.3.30-Win32-vs16-x64/php.exe tools/seed-demo.php` (chỉ thêm, không xóa). Gắn vào menu cần thiết.
5. CSS mới viết vào `main.css` đúng mục, dùng biến `--tmdt-*`, không ghi thẳng mã màu.

---

## 5. Kiểm tra sau mỗi phiên

- `php -l` từng file PHP đã sửa (PHP 8.3.30).
- Mở các trang bị ảnh hưởng (cột "Ảnh hưởng tới" ở mục 2) trên desktop và mobile 375px; console không lỗi JS.
- Không tràn ngang: nếu khung trình duyệt của app bị ẩn và không chụp được ảnh, đo bằng iframe trong JS (cách đã dùng ở Phiên 6 ngày 12/11).
- Nút, tab, ô chọn vẫn hoạt động: hộp chat, menu avatar, tab, thư viện ảnh, form minh họa.

## 6. Tiến độ

| Phiên | Trạng thái | Ngày | Ghi chú |
|---|---|---|---|
| 1 — Nền tảng | Chưa làm | | Màu "Đêm sao" đã áp 15/11 |
| 2 — Khối dùng chung | Chưa làm | | |
| 3 — Trang chủ + 3 trang thuê | Chưa làm | | |
| 4 — Hồ sơ, Tin nhắn, Xếp hạng | Chưa làm | | |
| 5 — Khu tài khoản | Chưa làm | | |
| 6 — Hoàn thiện | Chưa làm | | |
| 7 — Plugin thanh toán | Chưa làm | | |

## 7. Câu mở đầu cho mỗi phiên mới

Dán vào ô nhắn của phiên mới, đổi số phiên:

> Đọc `docs/plan/tinh_chinh_giao_dien_plan_20261116.md` và làm **Phiên N**. Tôi sẽ nói từng chỗ muốn chỉnh trong phạm vi phiên này. Xong thì kiểm tra theo mục 5, ghi nhật ký, cập nhật bảng tiến độ ở mục 6.
