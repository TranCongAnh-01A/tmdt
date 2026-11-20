# 🛠️ KẾ HOẠCH TRIỂN KHAI: Provider tự chỉnh sửa hồ sơ sau khi được duyệt

> **Ngày:** 2026-11-20 · **Phiên chính:** Opus 5.5 · **Triển khai bằng:** phiên phụ, Sonnet, effort medium
> **Nhánh git:** `main` của repo `wp-content/themes/woodmart-child` · **Bật:** không cần
> Người triển khai làm đúng file này. Chỗ nào không làm được hoặc phải làm khác: ghi vào báo cáo, không tự đổi hướng.
> Nền: luồng đăng ký Provider + duyệt admin + ký hợp đồng đã xong và đã review (`inc/provider-apply.php`, `docs/review/review_dang_ky_provider_20261120.md`). Thay đổi của 2 phiên đó **chưa commit**: không đụng tới phần đã review ngoài các chỗ nêu dưới.

## 1. Mục tiêu
- **Xong khi:**
  - Form "Trở thành Provider": phần **Editor không còn ô "Link video mẫu"** (chỉ chọn phong cách dựng). Máy chủ cũng không đòi trường này.
  - Provider đã **ký hợp đồng** có trang **"Hồ sơ Provider"** trong khu tài khoản: mỗi dịch vụ đang `active` một tab (Player / Coach / Editor), sửa được hồ sơ của dịch vụ đó và **thêm/xoá sản phẩm, ảnh**.
  - Trang hồ sơ công khai (`single-tmdt_provider.php`) của **Provider thật** hiện đúng dữ liệu họ nhập: ảnh, giới thiệu, sản phẩm đã làm (Editor), minh chứng rank (Coach).
  - **62 hồ sơ mẫu hiện có không thay đổi gì** (giao diện, ảnh, video mẫu giữ nguyên).
- **Không làm:** thanh toán, nhận đơn thật, chat thật, đổi giao diện trang hồ sơ (chỉ đổi nguồn dữ liệu cho Provider thật).

## 2. Quyết định đã chốt
- **Phân biệt Provider thật với hồ sơ mẫu:** khi admin duyệt đơn và tạo bài `tmdt_provider` (`inc/provider-apply.php`, chỗ `wp_insert_post` trong hàm tạo bài), thêm meta `_tmdt_owner` = ID người dùng. Hàm `tmdt_provider_is_real( $post_id )` trả về true khi có `_tmdt_owner` và trùng `post_author`. Mọi thay đổi hiển thị chỉ áp dụng khi hàm này đúng; hồ sơ mẫu giữ nguyên nhánh code cũ.
- **Trang sửa hồ sơ:**
  - Trang WordPress mới **"Hồ sơ Provider"**, slug `ho-so-provider`, template `page-templates/template-provider-profile.php` (`Template Name: GGStudio: Hồ sơ Provider`), dùng khung tài khoản `account-start`/`account-end` và một khối Gutenberg mới `tmdt/account-provider-profile` (chữ hướng dẫn sửa được trong admin như các khối khác).
  - Tạo Trang bằng script `tools/seed-provider-profile-page.php` (chỉ thêm, chạy lại không trùng). Thêm mục vào **menu Tài khoản** (nhóm Provider) cùng script.
  - Thêm `'provider_profile' => 'ho-so-provider'` vào `tmdt_url()`.
- **Quyền truy cập:** chỉ Provider có ít nhất một dịch vụ `active` (`tmdt_member_is_provider()`). Người khác: chưa đăng nhập thì về Đăng nhập; chưa là Provider thì về `/dang-ky-provider/`. Thêm template mới vào danh sách trang riêng tư trong `inc/auth.php`.
- **Nội dung mỗi tab** (chỉ sửa bài `tmdt_provider` có `post_author` = người đang đăng nhập và đúng dịch vụ):
  - **Chung:**
    - Tên hiển thị trên hồ sơ (tiêu đề bài, 2–40 ký tự) và ảnh đại diện (ảnh nổi bật).
    - Ảnh hồ sơ: tối đa 4 ảnh thêm, tức 4 ô nhỏ trong khung ảnh; ảnh đính kèm vào bài nên `tmdt_provider_gallery()` tự lấy.
    - Giới thiệu (excerpt, ≤ 300 ký tự), game (chọn từ `tmdt_game`), trạng thái **Đang nhận khách** (`_tmdt_online`).
  - **Player:** giá kim cương/giờ (số nguyên 10–10.000), phong cách chơi (`_tmdt_styles`, chọn từ danh sách phong cách Player hiện có).
  - **Coach:**
    - Giá/giờ, rank, vị trí (`_tmdt_rank`, `_tmdt_role`).
    - **Minh chứng rank**: tối đa 3 ảnh, lưu meta `_tmdt_proofs` = mảng ID. Ảnh mang từ đơn đăng ký sang thì giữ.
  - **Editor:**
    - Phong cách dựng (`_tmdt_styles`).
    - **Sản phẩm đã làm**: thêm **video (mp4/webm, ≤ 50 MB)** hoặc **ảnh (jpg/png/webp, ≤ 5 MB)**, tối đa 12 mục. Xoá được, sắp xếp được bằng nút lên/xuống. Lưu meta `_tmdt_works` = mảng ID theo thứ tự.
    - **Phí kết nối không sửa được** (cố định 300, do nền tảng đặt).
- **Tải file:**
  - Đưa vào Thư viện qua `media_handle_upload` với `post_parent` = bài Provider, vì đây là nội dung công khai.
  - Kiểm tra kiểu file thật (`wp_check_filetype_and_ext` / `wp_get_image_editor` cho ảnh), giới hạn dung lượng như trên, chỉ người đăng nhập đúng chủ bài.
  - Subscriber không có quyền `upload_files`: dùng `media_handle_upload` trong handler riêng sau khi đã kiểm tra quyền sở hữu, **không** cấp `upload_files` cho vai trò.
  - Xoá sản phẩm thì `wp_delete_attachment` (chỉ khi file đó thuộc bài của chính người dùng).
- **Gửi form:**
  - `admin-post.php`, action `tmdt_provider_profile_save` (một tab mỗi lần gửi, trường ẩn `service`), có nonce.
  - Sanitize mọi trường; lỗi và dữ liệu cũ trả về form như kiểu `tmdt_auth_back()`.
  - Lưu xong quay lại đúng tab, báo "Đã lưu".
- **Hiển thị ở trang hồ sơ công khai** (`single-tmdt_provider.php`), chỉ khi `tmdt_provider_is_real()`:
  - Khung ảnh dùng `tmdt_provider_gallery()` như hiện nay (đã lấy ảnh đính kèm).
  - **Minh chứng rank** = `_tmdt_proofs`; rỗng thì ẩn cả mục, **không** dùng ảnh mẫu.
  - **Sản phẩm đã làm** = `_tmdt_works` (video và ảnh, dùng chung khung phóng to hiện có); rỗng thì ghi "Editor chưa thêm sản phẩm". Không trộn ảnh mẫu; nút "Xem tất cả" chỉ hiện khi > 5 mục.
  - Hồ sơ mẫu: giữ đúng code hiện tại (`tmdt_seed_media`, `tmdt_demo_gallery`).
- **Liên kết:**
  - Thẻ trạng thái đơn `active` ở `/dang-ky-provider/` có nút **"Sửa hồ sơ"**.
  - Kênh Provider và menu tài khoản có mục **"Hồ sơ Provider"**.
  - Mỗi tab có link **"Xem hồ sơ công khai"**.

## 3. File được sửa
| File | Việc | Ghi chú |
|---|---|---|
| `blocks/account-apply/render.php`, `assets/js/pages/account.js` | sửa | bỏ ô link video mẫu của Editor |
| `inc/provider-apply.php` | sửa | bỏ đọc/kiểm tra trường link Editor; thêm meta `_tmdt_owner` khi tạo bài; nút "Sửa hồ sơ" trên thẻ trạng thái; `tmdt_provider_is_real()` |
| `inc/provider-profile.php` | tạo | handler lưu, tải/xoá/sắp xếp file, đọc dữ liệu cho form |
| `functions.php` | sửa | `require` file mới |
| `page-templates/template-provider-profile.php` | tạo | template trang |
| `blocks/account-provider-profile/` (`block.json`, `fields.php`, `render.php`) | tạo | khối form theo tab; đăng ký như các khối `account-*` khác trong `inc/blocks.php` |
| `inc/blocks.php` | sửa | đăng ký khối mới + bố cục mặc định của trang mới |
| `inc/template-helpers.php` | sửa | `tmdt_url()` thêm `provider_profile` |
| `inc/auth.php` | sửa | thêm template mới vào trang riêng tư (chỉ thêm) |
| `single-tmdt_provider.php` | sửa | nhánh hiển thị cho Provider thật (mục 2) |
| `assets/css/pages/account.css`, `assets/js/pages/account.js` | sửa | giao diện tab, danh sách sản phẩm, xem trước file |
| `tools/seed-provider-profile-page.php` | tạo | tạo Trang + mục menu |
| `docs/log/log_20261120.md`, `docs/INDEX.md`, `docs/misc/quyet_dinh_thiet_ke.md`, `docs/misc/huong_dan_sua_noi_dung_admin.md`, `docs/tmdt_setup.md` | sửa | |

> Chỉ sửa các file trong bảng. Cần sửa file khác: hỏi phiên chính trước.

## 4. Các bước
1. [ ] `git status`: các thay đổi của phiên đăng ký Provider và phiên review **chưa commit**. Hỏi người dùng có commit trước không, để việc này là commit riêng.
2. [ ] Laragon đang chạy? Đọc `inc/provider-apply.php`, `blocks/account-apply/`, `single-tmdt_provider.php`, một khối `blocks/account-*` mẫu, `inc/blocks.php`.
3. [ ] Làm theo mục 2 và 3; chạy `tools/seed-provider-profile-page.php`.
4. [ ] Cập nhật docs (hướng dẫn cho giảng viên: Provider sửa hồ sơ ở đâu).

## 5. Kiểm tra trước khi báo xong
- [ ] `php -l`, `node --check`, `block.json` hợp lệ.
- [ ] Mô phỏng đủ luồng bằng `curl` và PHP CLI (**không** cấp quyền admin cho tài khoản test):
  - Tạo user test → gửi đơn Editor + Coach (không còn trường link) → duyệt bằng PHP CLI → ký hợp đồng → vào `/ho-so-provider/`.
  - Editor: thêm 1 video nhỏ + 2 ảnh, đổi thứ tự, xoá 1. Trang hồ sơ công khai hiện đúng và **không** có ảnh/video mẫu.
  - Coach: thêm 2 ảnh minh chứng, sửa giá/rank. Hồ sơ hiện đúng.
- [ ] Bảo mật:
  - User khác gửi form sửa bài không phải của mình → bị từ chối.
  - Xoá attachment của bài khác → bị từ chối. File `.php` đổi tên → bị từ chối. Quá dung lượng → báo lỗi. Thiếu nonce → 403.
  - Người chưa là Provider vào `/ho-so-provider/` → chuyển đi.
- [ ] **Hồ sơ mẫu không đổi:** so HTML của 3 hồ sơ mẫu (một Player, một Coach, một Editor) trước và sau khi sửa (bỏ qua nonce/thời gian) → giống nhau.
- [ ] Trình duyệt 1440px và 375px: trang sửa hồ sơ (3 tab), hồ sơ công khai Provider thật. Không tràn, console sạch.
- [ ] Xoá dữ liệu test (user, đơn, bài, file). Ghi vào báo cáo.

## 6. Báo cáo (dòng đầu đúng mẫu)
`XONG: Provider sửa hồ sơ | File: <file đã đổi> | Kiểm tra: <đã chạy gì: kết quả> | Khác kế hoạch: <không / gì> | Còn lại: <không / gì>`

Chưa commit; hỏi người dùng. Có tải file công khai nên phiên chính sẽ cho review bảo mật bằng Opus sau.
