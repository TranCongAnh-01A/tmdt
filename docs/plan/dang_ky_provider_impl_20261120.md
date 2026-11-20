# 🛠️ KẾ HOẠCH TRIỂN KHAI: Đăng ký làm Provider và duyệt trong admin

> **Ngày:** 2026-11-20 · **Phiên chính:** Opus 5.5 · **Triển khai bằng:** phiên phụ, Sonnet, effort medium
> **Nhánh git:** `main` của repo `wp-content/themes/woodmart-child` · **Bật:** không cần
> Người triển khai làm đúng file này. Chỗ nào không làm được hoặc phải làm khác: ghi vào báo cáo, không tự đổi hướng.
> Nền: đăng nhập/đăng ký thật đã xong (`inc/auth.php`, `tmdt_current_member()`). Việc sau: đưa web lên host rồi làm thanh toán SePay (không làm ở đây).

## 1. Mục tiêu
- **Xong khi:**
  - Tài khoản mới đăng ký là **người thuê**, chưa phải Provider. Header vẫn có nút "Trở thành Provider"; công tắc **Người thuê / Provider** và trang **Kênh Provider** chỉ dùng được khi đã có ít nhất một dịch vụ được duyệt.
  - Người thuê gửi đơn ở `/dang-ky-provider/` (form hiện có, gửi thật), chọn **một hoặc nhiều** dịch vụ. **Mỗi dịch vụ là một đơn riêng.**
  - Trong admin có mục **"Đơn đăng ký Provider"** với **3 phần duyệt: Player, Coach, Editor**. Admin mở đơn, xem thông tin và ảnh KYC, bấm **Duyệt** hoặc **Từ chối** (có ô lý do).
  - Người dùng thấy tiến độ từng đơn trên thanh 5 bước **Gửi đơn → KYC → Admin duyệt → Ký hợp đồng → Mở hồ sơ**. Đơn được duyệt thì người dùng bấm **ký hợp đồng**, khi đó hồ sơ Provider (bài `tmdt_provider`) được **xuất bản** và xem được ngoài web.
- **Không làm:** thu phí đăng ký thật (để sau với SePay; hiện ghi "Phí đăng ký: thanh toán sau khi tích hợp cổng thanh toán"), gửi email, KYC tự động, sửa giao diện ngoài các chỗ nêu dưới.

## 2. Quyết định đã chốt
- **Loại nội dung mới `tmdt_application`** (nhãn "Đơn đăng ký Provider"), `public => false`, `show_ui => true`, `show_in_menu => true`, `supports` chỉ `title`. Mỗi đơn gán đúng một thuật ngữ `tmdt_service` (partner/coach/editor; nhãn hiển thị **Player**/Coach/Editor).
- **3 phần duyệt trong admin:** dưới menu "Đơn đăng ký Provider" có 3 mục con **"Đơn Player"**, **"Đơn Coach"**, **"Đơn Editor"**. Đây là danh sách của chính loại nội dung này, đã lọc theo dịch vụ (`edit.php?post_type=tmdt_application&tmdt_service=...`), kèm số đơn chờ duyệt. Người dùng yêu cầu rõ "3 phần để duyệt", và đây vẫn là màn hình chuẩn của loại nội dung tùy chỉnh, không phải trang cài đặt lạ. Cột danh sách gồm: Người gửi, Dịch vụ, Trạng thái, Ngày gửi.
- **Khung "Duyệt đơn"** (meta box) trong trang sửa đơn:
  - Thông tin đơn (chỉ đọc) và ảnh KYC.
  - Chọn **Duyệt / Từ chối**, ô **Lý do** (bắt buộc khi từ chối), nút Lưu.
  - Kiểm tra quyền `edit_others_posts` + nonce.
- **Trạng thái đơn** (meta `_tmdt_app_status`):
  - `pending` = Chờ duyệt.
  - `approved` = Đã duyệt, chờ ký hợp đồng.
  - `rejected` = Từ chối, có lý do.
  - `active` = Đã ký, hồ sơ mở.
  - Thêm `_tmdt_app_reason`, `_tmdt_app_reviewed_by`, `_tmdt_app_reviewed_at`, `_tmdt_app_signed_at`, `_tmdt_app_provider_id`.
- **Ánh xạ 5 bước:**
  - Gửi đơn: đã gửi.
  - KYC: có đủ ảnh CCCD 2 mặt và selfie khi gửi.
  - Admin duyệt: `approved` hoặc `rejected`.
  - Ký hợp đồng: `active`.
  - Mở hồ sơ: bài Provider đã xuất bản.
- **Gửi đơn** (`admin-post.php`, action `tmdt_apply`, chỉ người đã đăng nhập):
  - Có nonce; sanitize mọi trường; giữ đúng các `name` hiện có trong `blocks/account-apply/render.php` (`dich-vu[]`, `coach-game`, `coach-rank`, `coach-role`, `coach-years`, … , `kyc-*`).
  - Thêm `name` cho ô nào đang thiếu.
  - Không cho gửi lại dịch vụ đang `pending`, `approved` hoặc `active`. Đơn `rejected` thì được gửi lại.
- **Tải ảnh KYC:**
  - Chỉ nhận ảnh JPG, PNG hoặc WEBP; tối đa 5 MB mỗi file; kiểm tra kiểu file thật bằng `wp_check_filetype_and_ext`.
  - Lưu vào **thư mục riêng `wp-content/uploads/tmdt-kyc/<user_id>/`**, tên file ngẫu nhiên, kèm `.htaccess` chặn truy cập trực tiếp (`Require all denied`) và `index.php` trống.
  - **Không** đưa vào Thư viện.
  - Admin xem ảnh qua một handler có kiểm tra quyền và nonce (ví dụ `admin-post.php?action=tmdt_kyc_view&...`), không dùng link trực tiếp.
  - Ảnh minh chứng rank của Coach (công khai) thì đưa vào Thư viện như bình thường.
- **Khi admin duyệt:**
  - Tạo một bài `tmdt_provider` ở trạng thái **nháp** cho người đó và dịch vụ đó.
  - Tác giả là người dùng; tiêu đề lấy tên hiển thị; gán `tmdt_service`.
  - Gán game (nếu có) và các meta lấy từ đơn: rank, vị trí, phong cách, giá mặc định theo dịch vụ.
  - Lưu ID bài vào đơn.
- **Ký hợp đồng (phía người dùng):** đơn `approved` hiện khung "Hợp đồng cộng tác" (tóm tắt điều khoản và ô "Tôi đồng ý") cùng nút **Ký và mở hồ sơ** (action `tmdt_sign`, có nonce, chỉ đúng chủ đơn). Bấm thì đơn chuyển `active`, bài Provider được **xuất bản**, user meta `tmdt_provider_services[<service>] = <provider_id>`.
- **Quyền Provider:**
  - Hàm `tmdt_member_is_provider( $user_id = 0, $service = '' )` đọc user meta trên.
  - **Kênh Provider** (`/kenh-provider/`): chỉ Provider vào được; người khác chuyển về `/dang-ky-provider/`.
  - Công tắc Người thuê / Provider trong `account-start.php`: chưa phải Provider thì nút "Provider" dẫn tới trang đăng ký.
  - Nút header "Trở thành Provider": đã là Provider thì đổi thành "Kênh Provider".
- **Trang `/dang-ky-provider/` khi đã có đơn:**
  - Hiện **thẻ trạng thái từng dịch vụ** (nhãn, thanh 5 bước, lý do nếu bị từ chối, nút ký hợp đồng, link hồ sơ khi đã mở) ở trên form.
  - Form bên dưới chỉ cho chọn những dịch vụ chưa có đơn hoặc đã bị từ chối.
- Dữ liệu mẫu cũ (62 Provider, Kênh Provider minh họa) **giữ nguyên**. Kênh Provider của Provider thật vẫn hiện số liệu minh họa, có nhãn "Dữ liệu minh họa".

## 3. File được sửa
| File | Việc | Ghi chú |
|---|---|---|
| `inc/provider-apply.php` | tạo | CPT `tmdt_application`, 3 mục con, cột danh sách, meta box duyệt, handler `tmdt_apply`/`tmdt_sign`/`tmdt_kyc_view`, tạo/xuất bản bài Provider, `tmdt_member_is_provider()`, thư mục KYC an toàn |
| `functions.php` | sửa | `require` file mới |
| `blocks/account-apply/render.php`, `assets/js/pages/account.js`, `assets/css/pages/account.css` | sửa | form gửi thật (`method="post"`, `enctype="multipart/form-data"`, `action`, nonce, `name` đủ); thẻ trạng thái + thanh 5 bước theo đơn; khung ký hợp đồng; hiện lỗi máy chủ |
| `inc/auth.php` | sửa | thêm chặn Kênh Provider cho người chưa là Provider (chỉ thêm, không đổi phần đã review) |
| `header-tmdt.php`, `template-parts/account-start.php` | sửa | nút "Trở thành Provider" ↔ "Kênh Provider"; công tắc Người thuê / Provider |
| `docs/log/log_20261120.md`, `docs/INDEX.md`, `docs/misc/quyet_dinh_thiet_ke.md`, `docs/misc/huong_dan_sua_noi_dung_admin.md` (mục duyệt đơn Provider) | sửa | |

> Chỉ sửa các file trong bảng. Cần sửa file khác: hỏi phiên chính trước.

## 4. Các bước
1. [ ] `git status` sạch? Laragon đang chạy (`curl http://tmdt.test/` → 200)?
2. [ ] Đọc `blocks/account-apply/`, `inc/post-types.php` (meta Provider và cách lưu), `inc/auth.php`, `assets/js/pages/account.js` (đoạn form Provider).
3. [ ] Viết `inc/provider-apply.php` và nối vào form, header, khu tài khoản.
4. [ ] Cập nhật docs, gồm hướng dẫn cho giảng viên: "Duyệt đơn Provider: menu Đơn đăng ký Provider → Đơn Player/Coach/Editor → mở đơn → Duyệt/Từ chối".

## 5. Kiểm tra trước khi báo xong
- [ ] `php -l` mọi file PHP đã sửa; `node --check` file JS đã sửa.
- [ ] Bằng `curl` (cookie jar), với một tài khoản test:
  - Gửi đơn 2 dịch vụ (Player + Coach) kèm ảnh KYC → tạo 2 đơn `pending`.
  - Gửi lại Player → bị chặn. Không có nonce → 403. File `.php` đổi tên thành `.jpg` → bị từ chối.
  - Truy cập trực tiếp `/wp-content/uploads/tmdt-kyc/...` → bị chặn (403).
- [ ] Duyệt/từ chối bằng PHP CLI hoặc qua handler meta box (đăng nhập admin trong trình duyệt nếu người dùng cho):
  - Duyệt Player → có bài Provider **nháp**. Từ chối Coach có lý do → người dùng thấy lý do.
  - Ký hợp đồng Player → bài **xuất bản**, `/kenh-provider/` vào được, header hiện "Kênh Provider".
  - Người khác gửi `tmdt_sign` cho đơn không phải của mình → bị từ chối.
- [ ] Trình duyệt 1440px và 375px: trang `/dang-ky-provider/` ở 3 trạng thái (chưa có đơn, chờ duyệt, đã duyệt chờ ký); không tràn, console sạch.
- [ ] wp-admin (nếu có phiên admin): menu "Đơn đăng ký Provider" có 3 mục con đếm đúng; meta box hiện thông tin + ảnh KYC.
- [ ] Xoá dữ liệu test: đơn, bài Provider, tài khoản, file KYC. Ghi vào báo cáo.

## 6. Báo cáo (dòng đầu đúng mẫu)
`XONG: Đăng ký Provider + duyệt admin | File: <file đã đổi> | Kiểm tra: <đã chạy gì: kết quả> | Khác kế hoạch: <không / gì> | Còn lại: <không / gì>`

Chưa commit; hỏi người dùng. Sau đó phiên chính cho review bảo mật bằng Opus (có tải file KYC).
