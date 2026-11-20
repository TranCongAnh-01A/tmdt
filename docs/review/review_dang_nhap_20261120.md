# 🔎 BÁO CÁO CODE REVIEW: Đăng nhập, đăng ký thật (`inc/auth.php` và các file nối vào)

> **Ngày review:** 2026-11-20 15:25 · **Người review:** Opus 5.5 · **Kế hoạch gốc:** [../plan/dang_nhap_dang_ky_impl_20261120.md](../plan/dang_nhap_dang_ky_impl_20261120.md)
> **Phạm vi:** `inc/auth.php`, `template-parts/auth.php`, `assets/js/pages/auth.js`, `header-tmdt.php`, `inc/template-helpers.php` (`tmdt_checkout_data`), `template-parts/account-start.php`, `blocks/account-{profile,topup,wallet-cards}/render.php`, `assets/js/pages/checkout.js`, `tools/seed-demo-user.php`. Chưa commit.

## 1. Tổng quan Đánh giá (Overview)
- **Mức độ an toàn:** Tốt (sau khi sửa 1 lỗi mức trung bình ngay trong lần review này).
- **Tóm tắt:** Nonce, sanitize/escape, chặn vai trò, `redirect_to`, chặn wp-admin và cookie đều đúng. Lỗi duy nhất đáng kể: khoá sau 5 lần sai chỉ nằm trong form của theme nên bị bỏ qua bằng `wp-login.php` / XML-RPC; đã chuyển khoá vào filter `authenticate` và thử lại thành công.

## 2. Kết quả Review Chi tiết (Detailed Findings)

### 🔴 CRITICAL
Không có.

### 🟡 WARNING (mức trung bình)
1. **Khoá chống dò mật khẩu bị bỏ qua qua `wp-login.php`, XML-RPC và đổi email ↔ tên đăng nhập** — ✅ **ĐÃ SỬA**
   - **Vị trí:** trước đây trong `tmdt_handle_login()`; nay ở `inc/auth.php:271-330` (`tmdt_login_key`, filter `authenticate` ưu tiên 99, action `wp_login_failed`, `wp_login`).
   - **Tái hiện (trước khi sửa):** sai 6 lần qua form → bị khoá; gửi đúng mật khẩu thẳng tới `POST /wp-login.php` → `302 /wp-admin/profile.php` (đăng nhập được). `xmlrpc.php` (`wp.getUsersBlogs`) trả lời đúng/sai không giới hạn. Gõ tên đăng nhập thay email → bộ đếm mới (10 lần thay vì 5).
   - **Cách sửa:** khoá kiểm tra trong `authenticate` nên áp dụng cho mọi đường đăng nhập; đếm sai trong `wp_login_failed` (không đếm thêm khi đang khoá); xoá bộ đếm trong `wp_login`. Khoá theo IP + **ID người dùng** (nếu tài khoản tồn tại), nên email và tên đăng nhập dùng chung bộ đếm.
   - **Thử lại (sau khi sửa):** sai 5 lần, xen kẽ email và tên đăng nhập → lần 5 báo "thử lại sau 15 phút"; đúng mật khẩu qua form, `wp-login.php` (200, không đăng nhập) và XML-RPC (từ chối) đều bị chặn. Đăng nhập đúng khi chưa khoá vẫn bình thường.

### 🟢 SUGGESTION (mức thấp / thông tin — chưa sửa, cần người dùng quyết)
1. **Đăng ký cho biết email đã tồn tại, và không giới hạn số lần đăng ký** — `inc/auth.php:429`. Người ngoài dò được email nào có tài khoản; có thể tạo hàng loạt tài khoản rác (không captcha). Đây là hành vi mặc định của WordPress và kế hoạch muốn báo trùng. Nếu muốn chặt hơn: giới hạn ~5 lần đăng ký / IP / giờ bằng transient. (Đổi thiết kế → hỏi người dùng.)
2. **Đăng ký bỏ qua tuỳ chọn "Bất kỳ ai cũng có thể đăng ký"** (Cài đặt → Tổng quan, `users_can_register`). Admin tắt ô này vẫn đăng ký được. Nếu muốn giảng viên tắt được: thêm `if ( ! get_option( 'users_can_register' ) ) wp_die(...)` đầu `tmdt_handle_register()` (khi đó phải bật ô này trong admin).
3. **Khoá theo IP + tài khoản không chặn dò rải (password spraying)**: một IP thử 4 mật khẩu × nhiều tài khoản, hoặc nhiều IP thử một tài khoản. Đổi lại, người khác không thể cố tình khoá tài khoản nạn nhân từ IP của họ (chỉ khoá chính IP đó). Đủ cho đồ án; bản thật nên thêm giới hạn tổng theo IP.
4. **Thời gian phản hồi**: tài khoản không tồn tại trả lời nhanh hơn (không băm mật khẩu) — hành vi lõi WordPress, thông báo lỗi thì đã chung một câu.
5. **Bộ đếm sai không nguyên tử** (đọc-ghi transient): gửi song song có thể vượt 5 lần một chút. Chấp nhận được.
6. **Login CSRF**: nonce của khách giống nhau cho mọi khách (WordPress dùng user 0), nên không chống được việc ép nạn nhân đăng nhập vào tài khoản kẻ tấn công. `wp-login.php` lõi cũng vậy. Chỉ ghi nhận.
7. **Seed script nhận mật khẩu qua tham số dòng lệnh** — `tools/seed-demo-user.php:18`: mật khẩu nằm trong lịch sử shell / danh sách tiến trình. Có thể đọc từ biến môi trường hoặc STDIN. Script đã chặn chạy qua web (`PHP_SAPI !== 'cli'` → thoát), không in mật khẩu.
8. **UX**: link chuyển qua lại Đăng nhập ↔ Đăng ký làm mất `redirect_to`.

### Đã kiểm tra, không có lỗi
| Mục | Kết quả |
|---|---|
| Nonce `tmdt_login` / `tmdt_register` | Thiếu nonce → 403, sai nonce → 403 |
| Đăng xuất | `wp_logout_url()` có `_wpnonce`; gọi `?action=logout` không nonce → 403 (trang xác nhận của WP) |
| Escape đầu ra | Lỗi và dữ liệu cũ in bằng `esc_html` / `esc_attr`; gửi `nick="><svg onload=…>` → bị `sanitize_text_field` cắt, giá trị trả về đã mã hoá, không chạy script. Mật khẩu không bao giờ trả về form. Token lỗi `tmdt_e` 14 ký tự ngẫu nhiên, đọc xong xoá |
| `redirect_to` | `//evil.com`, `https://example.com`, `http://tmdt.test@evil.com/`, `/\evil.com` ở GET trang đăng nhập, POST form, và khi đã đăng nhập → đều ở lại `tmdt.test` (`wp_validate_redirect` + `wp_safe_redirect`) |
| Vai trò | Gửi thêm `role=administrator&user_login=admin&ID=1` → user mới là `subscriber`, user ID 1 không đổi (vai trò gắn cứng, không đọc từ POST) |
| `user_login` | Sinh từ phần trước @ qua `sanitize_user(…, true)`, cắt 50 ký tự, thêm số nếu trùng (`test+…` → `test…`) |
| Máy chủ kiểm tra | Dưới 18 tuổi, mật khẩu yếu (`aaaaaaaa`), ngày `2000-13-45`, email trùng → đều bị từ chối. Biệt danh 2–20 ký tự, mật khẩu 8–100 ký tự |
| Cookie / "Ghi nhớ" | `wp_signon` + `is_ssl()`; có "Ghi nhớ" → cookie 14 ngày |
| wp-admin / admin bar | Subscriber vào `/wp-admin/` → 302 `/thong-tin-ca-nhan/`; `admin-ajax.php` và `admin-post.php` không bị chặn; REST, cron không qua `admin_init`; quyền `edit_posts` trở lên (admin) không bị ảnh hưởng; không có `#wpadminbar` cho subscriber |
| `window.tmdtCheckout` | Chỉ có số dư của chính người đang xem, `guest`, `loginUrl`, phí, dữ liệu Provider công khai; không có email, ID WordPress hay dữ liệu người khác |
| Khách vào trang riêng | `/vi/` → 302 `/dang-nhap/?redirect_to=http://tmdt.test/vi/`; đăng nhập xong quay lại đúng trang |

## 3. Đề xuất Code Mẫu (đoạn đã áp dụng)
```php
add_filter( 'authenticate', function ( $user, $username ) {
	if ( '' === (string) $username ) { return $user; }
	$lock = get_transient( tmdt_login_key( $username ) );   // IP + ID người dùng
	if ( is_array( $lock ) && ! empty( $lock['until'] ) && $lock['until'] > time() ) {
		return new WP_Error( 'tmdt_locked', tmdt_lock_message( $lock['until'] ) );
	}
	return $user;
}, 99, 2 );
// wp_login_failed: +1 lần sai (bỏ qua lỗi tmdt_locked), đủ 5 → until = now + 15 phút.
// wp_login: xoá bộ đếm.
```

## 4. Checklist Hành động (Next Steps)
- [x] Sửa lỗi 🟡 1 (khoá bị bỏ qua) và thử lại.
- [ ] Người dùng quyết: giới hạn số lần đăng ký / theo `users_can_register` (gợi ý 1, 2).
- [ ] (Tuỳ chọn) seed script đọc mật khẩu từ biến môi trường (gợi ý 7).

## 5. Dữ liệu tạo ra khi thử
- Tạo 1 user test `test1795162892` (ID 8, email `test+<số>@ggstudio.test`, subscriber, mật khẩu ngẫu nhiên không in ra) → **đã xoá** bằng `wp_delete_user` (PHP CLI), kèm xoá transient khoá của nó.
- User `demo` (ID 7) có sẵn từ trước, không đụng tới.
- Transient `tmdt_auth_*` (lỗi form, 5 phút) và `tmdt_lk_*` cũ (định dạng khoá cũ, 15 phút) tự hết hạn.

## Cập nhật sau review (2026-11-20): người dùng đồng ý sửa gợi ý 1 và 2
- **Gợi ý 1, đã sửa (sau đó người dùng chọn tắt giới hạn: `TMDT_REGISTER_LIMIT` = 0, vì là bản demo chạy local):** giới hạn tối đa 5 tài khoản mỗi IP trong 1 giờ (`TMDT_REGISTER_LIMIT`, transient `tmdt_reg_<md5 IP>`, chỉ đếm khi tạo thành công). Vượt giới hạn: "Bạn đã tạo quá nhiều tài khoản. Hãy thử lại sau 1 giờ." Thông báo "Email này đã có tài khoản" **giữ nguyên** vì người dùng thật cần biết để chuyển sang đăng nhập; giới hạn theo IP làm việc dò email chậm lại.
- **Gợi ý 2, đã sửa:** handler đăng ký kiểm tra `users_can_register`; trang `/dang-ky/` hiện "Đăng ký tài khoản mới đang tạm đóng" khi tắt; header ẩn nút Đăng ký. Tuỳ chọn trong DB đang **tắt (0)** → đã bật (`update_option( 'users_can_register', 1 )`) để web vẫn đăng ký được; giảng viên bật/tắt ở **Cài đặt → Tổng quan → Thành viên: Bất kỳ ai cũng có thể đăng ký**.
- Kiểm tra (curl): khi tắt → đăng ký bị từ chối, không tạo user, nút header ẩn; khi bật → 5 lần đầu tạo được, lần 6 bị chặn. Đã xoá 5 tài khoản test và bộ đếm.
