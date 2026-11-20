# 🔎 BÁO CÁO CODE REVIEW: Đăng ký làm Provider và duyệt trong admin

> **Ngày review:** 2026-11-20 16:55 · **Người review:** Opus 5.5 · **Kế hoạch gốc:** [../plan/dang_ky_provider_impl_20261120.md](../plan/dang_ky_provider_impl_20261120.md)
> **Phạm vi:** `inc/provider-apply.php` (mới), `blocks/account-apply/render.php`, `assets/js/pages/account.js`, phần thêm vào `inc/auth.php`, `header-tmdt.php`, `template-parts/account-start.php`. Chưa commit.
> **Cách thử:** curl có cookie trên `http://tmdt.test` (Apache của Laragon) với 2 tài khoản subscriber tạo riêng; bước duyệt chạy bằng PHP CLI (gọi `tmdt_save_application_review()` với nonce thật). Không cấp quyền admin cho tài khoản test. Chưa xem màn hình wp-admin thật (không có phiên admin).

## 1. Tổng quan Đánh giá (Overview)
- **Mức độ an toàn:** Tốt (sau khi sửa 1 lỗi mức trung bình trong lần review này).
- **Tóm tắt:** Nonce, quyền, sanitize/escape, kiểm tra ảnh và chặn thư mục KYC đều đúng. Lỗi đáng kể duy nhất: người dùng ký hợp đồng vẫn **xuất bản lại hồ sơ mà admin đã bỏ vào thùng rác** (hoặc tự tạo hồ sơ mới nếu admin đã xoá). Đã sửa. Thêm xoá ảnh KYC khi xoá đơn/tài khoản, và hằng `TMDT_KYC_DIR` để chuyển thư mục KYC ra ngoài web root khi host dùng Nginx.

## 2. Kết quả Review Chi tiết (Detailed Findings)

### 🔴 CRITICAL
Không có.

### 🟡 WARNING (mức trung bình)
1. **Ký hợp đồng xuất bản lại hồ sơ admin đã thu hồi** — ✅ **ĐÃ SỬA**
   - **Vị trí:** `inc/provider-apply.php`, `tmdt_handle_sign()` (khoảng dòng 1160–1165).
   - **Nguyên nhân:** handler chỉ kiểm tra bài Provider tồn tại, đúng loại, đúng tác giả rồi `wp_update_post( post_status => publish )`, không xét trạng thái. Nếu bài không còn thì gọi lại `tmdt_application_approve()` để tạo bài mới.
   - **Tái hiện (trước khi sửa):** đơn Player được duyệt → bài 275 nháp → admin bỏ bài 275 vào thùng rác → người dùng bấm "Ký và mở hồ sơ" → `302 ?tmdt_signed=partner`, bài 275 thành **publish**, user meta `tmdt_provider_services` có `partner`. Admin xoá hẳn bài thì người dùng ký sẽ tạo bài mới và xuất bản.
   - **Cách sửa:** chỉ xuất bản khi bài đúng loại, đúng tác giả **và** đang `draft`/`pending`; nếu không thì báo "Hồ sơ Provider của đơn này chưa sẵn sàng. Hãy liên hệ admin." và không tự tạo lại.
   - **Thử lại:** bài trong thùng rác → ký bị từ chối, đơn vẫn `approved`, không có user meta. Khôi phục bài (về `draft`) → ký thành công, bài `publish`.

### 🟢 SUGGESTION (mức thấp / thông tin)
1. **Ảnh KYC còn lại khi xoá đơn hoặc tài khoản** — ✅ **ĐÃ SỬA** (thấp, nhưng là dữ liệu CCCD nhạy cảm). Thêm `tmdt_kyc_delete_files()` trên `before_delete_post`: xoá vĩnh viễn một đơn thì xoá ảnh của đơn, trừ ảnh mà đơn khác cùng lần gửi còn dùng. Thêm `deleted_user`: xoá cả thư mục `tmdt-kyc/<user_id>/`. Thử: xoá đơn 270 thì ảnh còn (đơn 271 dùng chung); xoá 271 thì ảnh mất; xoá tài khoản thì thư mục mất. Bỏ vào thùng rác thì ảnh vẫn giữ (để khôi phục được).
2. **Host dùng Nginx: `.htaccess` không có tác dụng** — ✅ **đã thêm lựa chọn**, cần làm khi đưa lên host.
   - Trên Apache của Laragon: `uploads/tmdt-kyc/<id>/<tên>.png`, thư mục, `index.php`, `.htaccess` đều trả **403**.
   - Trên Nginx, file đọc được nếu biết tên. Tên là 32 ký tự hex ngẫu nhiên (128 bit) nên không đoán được, Nginx mặc định không liệt kê thư mục, nhưng link có thể lộ qua log hoặc sao lưu. Chọn một trong hai:
     - (Khuyên dùng) Lưu ngoài web root: thêm vào `wp-config.php` `define( 'TMDT_KYC_DIR', '/home/<user>/private/tmdt-kyc' );` (mới thêm, `tmdt_kyc_base_dir()` đọc hằng này). Handler xem ảnh vẫn chạy vì đọc bằng đường dẫn hệ thống.
     - Hoặc chặn trong cấu hình Nginx: `location ^~ /wp-content/uploads/tmdt-kyc/ { deny all; return 403; }`.
   - Sau khi lên host: thử `curl -I https://<host>/wp-content/uploads/tmdt-kyc/` phải ra 403/404.
3. **Biên tập viên (Editor) cũng duyệt đơn và xem ảnh KYC** — quyền đang là `edit_others_posts` (đúng kế hoạch). Nếu chỉ muốn Quản trị viên xem CCCD: đổi sang `manage_options` ở `admin_post_tmdt_kyc_view`, menu con và `tmdt_save_application_review()`. Cần người dùng quyết.
4. **Gửi đơn hai lần cùng lúc có thể tạo đơn trùng** (kiểm tra trùng rồi mới tạo, không khoá). JS đã khoá nút sau khi bấm. Chấp nhận được cho đồ án.
5. **Ảnh minh chứng rank (công khai, vào Thư viện) giữ nguyên metadata EXIF** (có thể có vị trí GPS) và có thể là ảnh "lai" (PNG hợp lệ có chèn chuỗi `<?php`). Lưu với đuôi ảnh nên không chạy được. Nếu muốn: dặn người dùng hoặc xoá EXIF khi tải.
6. **Token lỗi `tmdt_e`** không gắn với người dùng (giống phần đăng nhập): ai có link trong 5 phút thấy lỗi và dữ liệu cũ (rank, link…, không có ảnh). Đọc xong là xoá. Chỉ ghi nhận.

### Đã kiểm tra, không có lỗi
| Mục | Kết quả |
|---|---|
| Nonce | `tmdt_apply` không nonce → 403. `tmdt_sign` dùng nonce của người khác hoặc của đơn khác → 403. `tmdt_kyc_view` sai nonce → 403; khách → 400 (admin-post không có handler nopriv). Meta box: `wp_verify_nonce( 'tmdt_review_app_<id>' )` + quyền |
| Kiểm tra ảnh | `<?php` đổi tên `.jpg` → từ chối. SVG gửi với tên `.png` → từ chối. PNG lai đặt tên `shell.php` → từ chối (đuôi không cho phép). PNG lai đặt tên `.png` → nhận nhưng lưu `<32 hex>.png` (đuôi lấy từ kiểu thật, không lấy từ tên gửi). Mảng lồng (`kyc-front[]`) → từ chối. Giới hạn 5 MB ở máy chủ |
| Path traversal | Đường dẫn lưu trong meta do máy chủ tạo; handler xem ảnh chỉ nhận `^\d+/[a-f0-9]{32}\.(jpg|png|webp)$` và `realpath` phải nằm trong thư mục KYC. Tham số `f` chỉ nhận `front/back/selfie`; `app` phải là đơn `tmdt_application` |
| Chặn truy cập thẳng (Apache) | 5 đường dẫn trong `uploads/tmdt-kyc/` → 403 |
| Handler xem ảnh | Cần `edit_others_posts`; trả `X-Content-Type-Options: nosniff`, CSP `sandbox`, `no-store` |
| Ký hợp đồng | Người khác ký đơn của A (nonce hợp lệ của chính họ, chạy CLI) → 403 "Bạn không có quyền ký đơn này". Đơn bị từ chối / đã ký → bị chặn. Ký lại lần hai → bị chặn |
| Duyệt | Đơn đã xử lý không đổi được quyết định (gửi "từ chối" cho đơn đã duyệt → vẫn `approved`). Duyệt → bài Provider **draft**, tác giả là người gửi, đúng `tmdt_service`; bài nháp xem ngoài web → 404 |
| Quyền người dùng | Subscriber vào `post.php?post=<đơn>` hoặc `<bài Provider>` → 302 về `/tai-khoan/`. Meta đều có tiền tố `_` (không sửa qua Custom Fields), CPT chỉ `title`, `create_posts => do_not_allow`. Không có đường nào để người dùng tự đổi `_tmdt_app_status` hay `tmdt_provider_services` |
| Kênh Provider | Chưa ký → `/kenh-provider/` 302 về `/dang-ky-provider/`; sau khi ký → 200, header hiện "Kênh Provider"; tài khoản khác vẫn bị chuyển |
| Đơn trùng | Gửi lại Player khi đang `pending` → báo lỗi, không tạo đơn. `dich-vu[]=coach` gửi 2 lần → chỉ 1 đơn |
| Sanitize / XSS | `coach-rank=<script>…` → lưu `Cao thu`; `coach-role="><img onerror>` → `">` và in bằng `esc_html`; lý do từ chối `<script>` → bị cắt; link `javascript:alert(1)` → `esc_url_raw` trả rỗng → báo lỗi; tên hiển thị có `<img onerror>` → WordPress lọc khi lưu. Mọi chỗ in trong meta box, thẻ trạng thái, cột danh sách đều qua `esc_html`/`esc_url`/`esc_attr` |
| CPT không công khai | `?post_type=tmdt_application&p=<id>`, `?p=<id>` → 404; `/wp-json/wp/v2/tmdt_application` → 404; `/?s=` và `/wp-json/wp/v2/search` không trả đơn; trang đính kèm của ảnh minh chứng → 404 (file ảnh thì công khai, đúng kế hoạch) |

## 3. Đề xuất Code Mẫu (đoạn đã áp dụng)
```php
// tmdt_handle_sign(): chỉ xuất bản đúng bài nháp admin tạo khi duyệt.
$prov = $pid ? get_post( $pid ) : null;
if ( ! $prov || 'tmdt_provider' !== $prov->post_type || (int) $prov->post_author !== (int) $user->ID
	|| ! in_array( $prov->post_status, array( 'draft', 'pending' ), true ) ) {
	tmdt_apply_back( array( 'form' => __( 'Hồ sơ Provider của đơn này chưa sẵn sàng. Hãy liên hệ admin.', 'woodmart-child' ) ), array() );
}

// tmdt_kyc_base_dir(): cho phép lưu ngoài web root (host Nginx).
if ( defined( 'TMDT_KYC_DIR' ) && TMDT_KYC_DIR ) {
	return untrailingslashit( wp_normalize_path( TMDT_KYC_DIR ) );
}
```

## 4. Checklist Hành động (Next Steps)
- [x] Sửa lỗi 🟡 1 (ký xuất bản lại hồ sơ đã thu hồi) và thử lại.
- [x] Xoá ảnh KYC khi xoá đơn / tài khoản.
- [ ] Khi đưa lên host: nếu Nginx, đặt `TMDT_KYC_DIR` ngoài web root (hoặc thêm `location … deny all`) và thử truy cập thẳng.
- [ ] Người dùng quyết: chỉ Quản trị viên được xem KYC (gợi ý 3).
- [ ] Mở wp-admin bằng tài khoản admin để xem menu 3 mục con và meta box (review này chưa xem giao diện admin).

## 5. Dữ liệu tạo ra khi thử
- 2 tài khoản subscriber `rvtest_a` (ID 23), `rvtest_b` (ID 24); đơn 270, 271, 274; bài Provider 273, 275; ảnh minh chứng (attachment 272); ảnh KYC trong `uploads/tmdt-kyc/23/`, `24/`. **Đã xoá hết** (PHP CLI: `wp_delete_post`, `wp_delete_attachment`, `wp_delete_user`; ảnh KYC xoá bằng chính hook mới).
- Còn lại `uploads/tmdt-kyc/.htaccess` và `index.php` (file bảo vệ thư mục, site cần dùng). Transient `tmdt_auth_*` tự hết hạn sau 5 phút.
