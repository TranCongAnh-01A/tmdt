# 🔎 BÁO CÁO CODE REVIEW: Provider tự sửa hồ sơ và tải video/ảnh

> **Ngày review:** 2026-11-20 18:10 · **Người review:** Opus 5.5 · **Kế hoạch gốc:** [../plan/sua_ho_so_provider_impl_20261120.md](../plan/sua_ho_so_provider_impl_20261120.md)
> **Phạm vi:** `inc/provider-profile.php` (mới), `blocks/account-provider-profile/`, `page-templates/template-provider-profile.php`, phần sửa trong `inc/provider-apply.php` (bỏ link Editor, meta `_tmdt_owner`), `single-tmdt_provider.php`, `template-parts/account-start.php`, `inc/auth.php`, `inc/blocks.php`, `inc/template-helpers.php`, `assets/js/pages/account.js`, `tools/seed-provider-profile-page.php`. Chưa commit.
> **Cách thử:** curl có cookie trên `http://tmdt.test` với 3 tài khoản subscriber: A (Editor + Coach), B (Player), C (chưa là Provider). Bước duyệt và ký mô phỏng bằng PHP CLI (`tmdt_application_approve()` rồi xuất bản bài và ghi `tmdt_provider_services` như `tmdt_handle_sign()`). Không cấp quyền admin cho tài khoản test.

## 1. Tổng quan Đánh giá (Overview)
- **Mức độ an toàn:** Tốt.
- **Tóm tắt:** Không có lỗi mức cao hoặc trung bình, không sửa code. Handler xác định bài từ `tmdt_provider_services` của chính người đăng nhập, không tin `pid` gửi lên. Danh sách xoá/sắp xếp được lọc theo ID đang có trong hồ sơ đó. Kiểm tra file dựa vào nội dung thật và chỉ cho phép đúng đuôi trong lần tải. Tài khoản không được thêm quyền. 7 gợi ý mức thấp ở mục 2.

## 2. Kết quả Review Chi tiết (Detailed Findings)

### 🔴 CRITICAL
Không có.

### 🟡 WARNING (mức trung bình)
Không có.

### 🟢 SUGGESTION (mức thấp / thông tin)
1. **Video "lai" được nhận.** File có đầu `....ftypisom` hợp lệ, phía sau là HTML/`<script>`, đặt đuôi `.mp4` → được nhận (`finfo` báo `video/mp4`). Apache trả `Content-Type: video/mp4`, trình duyệt không hiểu nó là HTML nên không chạy được script. Muốn chặt hơn trên host: thêm header `X-Content-Type-Options: nosniff` cho `wp-content/uploads/`.
2. **Ảnh gốc giữ EXIF (có thể có GPS).** Ảnh nhỏ do WordPress tạo đã bỏ EXIF, nhưng khung phóng to mở **file gốc**. Có thể dặn Provider, hoặc xoá EXIF khi tải lên (lưu lại qua `wp_get_image_editor()`). Gợi ý này giống review đăng ký Provider.
3. **Cấu hình PHP trên host.** Video 50 MB cần `upload_max_filesize` ≥ 50M. `post_max_size` phải lớn hơn tổng các file gửi trong một lần (tối đa 12 video). Nếu yêu cầu vượt `post_max_size`, PHP làm rỗng `$_POST`, mất nonce, nên người dùng thấy lỗi 403 "Phiên làm việc đã hết hạn" khó hiểu. Có thể thêm vài dòng đầu handler: `$_POST` rỗng và `CONTENT_LENGTH` > 0 thì báo "File quá lớn".
4. **Không có giới hạn tổng dung lượng hoặc tốc độ.** Mỗi hồ sơ Editor giữ tối đa 12 × 50 MB. Xoá là xoá file thật nên dung lượng không dồn lên. Hai yêu cầu gửi cùng lúc có thể vượt giới hạn số lượng một chút (đếm trước rồi mới tải). Chấp nhận được cho đồ án.
5. **Bài Provider bị xoá thì file vẫn còn.** Admin bỏ hoặc xoá bài `tmdt_provider` thì attachment con vẫn ở lại, vẫn mở được bằng link trực tiếp. Muốn dọn: thêm `before_delete_post` cho `tmdt_provider` để xoá attachment có `_tmdt_pp_kind`.
6. **Provider thật tạo trước khi có `_tmdt_owner`.** Bài 280, 281, 282 ("sorakami", tác giả ID 19) không có meta này. Vì vậy họ không sửa được hồ sơ, và trang công khai của họ vẫn hiện ảnh/video mẫu. Đây không phải lỗi bảo mật. Nếu đó là tài khoản thật, thêm `_tmdt_owner` = 19 cho 3 bài bằng `update_post_meta` (cần người dùng đồng ý).
7. **Token lỗi `tmdt_e` không gắn với người dùng** (giống phần đăng nhập). Ai có link trong 5 phút sẽ thấy lỗi và dữ liệu cũ (tên, giới thiệu, rank, không có file). Đọc xong là xoá. Chỉ ghi nhận.

### Đã kiểm tra, không có lỗi
| Mục | Kết quả |
|---|---|
| Quyền vào trang | Khách → 302 Đăng nhập; C (chưa là Provider) → 302 `/dang-ky-provider/`; A, B → 200. `admin-post` của khách → về Đăng nhập |
| Nonce | Thiếu nonce → 403; `service[]` dạng mảng → 403 |
| IDOR bài | B gửi `service=editor&pid=310` (bài của A) → 403; B gửi `service=partner&pid=310` → 403 (pid khác bài của mình). Bài được chọn theo `tmdt_provider_services` của chính người dùng + `publish` + đúng tác giả + `_tmdt_owner` + đúng thuật ngữ dịch vụ |
| IDOR attachment | B xoá `remove_photo/work/proof` = ID của A → không xoá. A ở tab Coach xoá ảnh của bài Editor (cùng chủ, khác bài) → không xoá. A sắp xếp `work_order` có ID lạ (ảnh hồ sơ, ID 5) → bị loại, chỉ giữ ID trong `_tmdt_work_ids`. `_tmdt_proofs` / `_tmdt_work_ids` chỉ do máy chủ ghi (danh sách cũ ∩ ID gửi lên + file vừa tải) |
| Thu hồi | Admin chuyển bài Editor về nháp → gửi form Editor 403, tab Editor biến mất. Bỏ bài cuối vào thùng rác → `/ho-so-provider/` 302 về đăng ký |
| Kiểu file | `<?php` đặt tên `.jpg` → từ chối; `.svg` (cả khi đổi tên `.png`, `type=image/png`) → từ chối (safe-svg không lọt vì ảnh phải qua `getimagesize`); `.html` → từ chối; HTML đặt tên `.mp4` / `type=video/mp4` → từ chối (kiểm tra byte đầu); PNG lai đặt tên `shell.php` → từ chối; ảnh đại diện SVG → từ chối. Lần tải chỉ cho phép jpg/png/webp (+ mp4/webm với sản phẩm), qua bộ lọc `upload_mimes` tạm thời |
| Dung lượng / số lượng | Ảnh 6 MB → "Ảnh quá lớn (tối đa 5 MB)"; video 51 MB → "Video quá lớn (tối đa 50 MB)"; 4 minh chứng (giới hạn 3) → báo lỗi, không lưu gì. Kiểm tra hết trước khi lưu, tải lỗi giữa chừng thì xoá các file vừa tải |
| Quyền WordPress | Sau khi tải: `upload_files`, `edit_posts` = false; `edit_post` / `delete_post` trên attachment của mình và bài Provider = false. `wp-admin/upload.php` → 403; `async-upload.php` → 302, không tạo file |
| Xoá file | Xoá sản phẩm → attachment và file mất; đổi ảnh đại diện → ảnh cũ (do người dùng tải, loại `avatar`) bị xoá. File không phải của người dùng chỉ được gỡ khỏi hồ sơ (`post_parent = 0`), không xoá |
| XSS | Tên `<img onerror>Co"ach` → lưu `Co"ach`, in `Co&#8221;ach`; rank `<script>…"><b>Rank` → `">Rank` in `&quot;&gt;Rank`; vị trí `"><svg onload>` → `">`; giới thiệu `<a href="javascript:">` → bị cắt thẻ; giờ `"><script>` → báo lỗi định dạng; ngày `9` → bị bỏ; giá `1e3` → báo lỗi. Trang công khai và form đều dùng `esc_html`/`esc_attr`/`esc_textarea`/`esc_url`; JS hiện tên file bằng `textContent` |
| Hook khác | `tmdt_save_provider` (meta box admin) và RevSlider `on_save_post` cần nonce riêng + `edit_post` → `wp_update_post` của handler không kích hoạt chúng. Không đụng `_tmdt_works` (ô số video mẫu của admin) |
| Trang đính kèm / REST | `?attachment_id=<video>` → 301 thẳng tới file; `/wp-json/wp/v2/media/<id>` → 401 |
| `tools/seed-provider-profile-page.php` | Mở qua web → thoát ngay (`'cli' !== PHP_SAPI`) |
| Bỏ link video Editor | Không còn tham chiếu trường link trong `inc/provider-apply.php`, `blocks/account-apply/render.php`, `account.js` |
| Hồ sơ mẫu không đổi | So HTML của `single-tmdt_provider.php` bản HEAD và bản hiện tại (PHP CLI, bỏ nonce/ver) với Player 15, Coach 23, Editor 27: Coach và Editor **giống hệt**; Player chỉ mất 2 dòng Rank/Vị trí (người dùng đã yêu cầu) |
| Cú pháp | `php -l` 7 file PHP, `node --check account.js` → sạch |

## 3. Đề xuất Code Mẫu (Refactored Snippets)
Không sửa code trong lần review này. Mẫu cho gợi ý 3 (đặt ở đầu `tmdt_handle_profile_save()`, trước `tmdt_auth_check_nonce()`):

```php
// Yêu cầu vượt post_max_size: PHP làm rỗng $_POST, báo rõ thay vì "phiên hết hạn".
if ( empty( $_POST ) && ! empty( $_SERVER['CONTENT_LENGTH'] ) ) {
	wp_safe_redirect( add_query_arg( 'tab', isset( $_GET['tab'] ) ? sanitize_key( $_GET['tab'] ) : '', tmdt_url( 'provider_profile' ) ) );
	exit; // hoặc tmdt_profile_back() với câu "File quá lớn so với giới hạn máy chủ".
}
```

## 4. Checklist Hành động (Next Steps)
- [ ] Khi lên host: kiểm tra `upload_max_filesize` ≥ 50M và `post_max_size` đủ lớn; thêm `X-Content-Type-Options: nosniff` cho `uploads/` (gợi ý 1, 3).
- [ ] Người dùng quyết: thêm `_tmdt_owner` cho 3 bài "sorakami" (280–282) nếu đó là Provider thật (gợi ý 6).
- [ ] Tùy chọn: xoá EXIF ảnh tải lên (gợi ý 2), dọn attachment khi xoá bài Provider (gợi ý 5).

## 5. Dữ liệu tạo ra khi thử
- 3 tài khoản subscriber `rvpp_a` (ID 29), `rvpp_b` (30), `rvpp_c` (31); đơn 309, 311, 313; bài Provider 310, 312, 314; attachment 315–322 (ảnh, video thử, minh chứng). **Đã xoá hết** bằng PHP CLI (`wp_delete_attachment`, `wp_delete_post`, `wp_delete_user`). Số bài `tmdt_provider` trở lại 66, không còn file thử trong `uploads/2026/11/`.
- Transient `tmdt_auth_*` tự hết hạn sau 5 phút.
