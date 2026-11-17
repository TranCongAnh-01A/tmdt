# Kiểm tra toàn bộ giao diện trước khi đưa nội dung vào admin

**Ngày:** 2026-11-17 · **Phạm vi:** 21 trang + hồ sơ Provider (3 dịch vụ) + trang tìm kiếm + 404 · **Cách kiểm tra:** tải HTTP từng trang, quét bằng trình duyệt ở 1440px và 375px, dò link nội bộ, đối chiếu code.

---

## 1. Kết quả chung
| Hạng mục | Kết quả |
|---|---|
| Mã trả về | 25 trang GGStudio đều 200; trang không tồn tại trả 404 đúng |
| Cảnh báo PHP trong HTML | Không có (`WP_DEBUG` đang tắt, không có `debug.log`) |
| Lỗi JavaScript | Không có |
| Tràn ngang 1440px / 375px | Không trang nào. Hai chỗ rộng hơn màn hình là cố ý: dòng "vừa thuê" chạy ngang (trang chủ), hàng phong cách cuộn ngang (Dịch vụ Editor) |
| Ảnh hỏng | Không. Hai cảnh báo là báo nhầm: logo chân trang tải chậm (lazy), ảnh tạm 1×1 trong popup thanh toán đang đóng |
| Link nội bộ | 126 link khác nhau, tất cả 200 |

## 2. Đã sửa trong lần kiểm tra này
| Vấn đề | Sửa |
|---|---|
| Ô tìm ở header ghi "Tìm Partner, Coach, Editor…" nhưng chỉ tìm trong trang Thuê Partner | Form gửi về tìm kiếm của WordPress (`?s=`); `search.php` mới hiện kết quả của cả 3 dịch vụ theo nhóm, dùng thẻ Provider có sẵn; không có kết quả thì hiện gợi ý 3 trang thuê. Trang Thuê Partner vẫn hiểu `?tim=` |
| Trang tìm kiếm và 404 còn giao diện Woodmart (header/footer cũ, link trống) | Thêm `search.php`, `404.php` dùng header/footer GGStudio; `tmdt_is_app_page()` tính cả `is_search()`, `is_404()` |

## 3. Cần người dùng quyết
Người dùng đồng ý mục 1 và 2, đã làm ngày 17/11: `blogname` đổi "Website Thương Mại" → "GGStudio" (`update_option`), "Trang mẫu" #2 chuyển vào Thùng rác (`wp_trash_post`, khôi phục được). Mục 3 giữ nguyên.

| # | Vấn đề | Đề xuất |
|---|---|---|
| 1 | Tên site (Cài đặt → Tổng quan → Tiêu đề) vẫn là **"Website Thương Mại"**, hiện trên tab trình duyệt mọi trang | Đổi thành "GGStudio" trong admin (hoặc nhờ AI đổi bằng `update_option`) |
| 2 | Trang **"Trang mẫu"** (`/trang-mau/`, trang mặc định của WordPress) vẫn còn, dùng giao diện Woodmart | Chuyển vào Thùng rác nếu không dùng |
| 3 | Gói nạp test 2.000đ đang được chọn sẵn | Giữ tới khi xong plugin thanh toán, rồi xoá ([bàn giao](../plan/plugin_thanh_toan_ban_giao_20261117.md)) |

## 4. Nội dung còn viết trong code (việc cho bước "đưa vào admin")
Đã quản lý trong admin: Provider (ảnh, giá, game, dịch vụ, phong cách), Game, Dịch vụ, 4 menu, các Trang, nội dung 4 trang chữ, mục GGStudio trong Tùy biến (thương hiệu, chữ trang chủ, chữ 3 trang thuê, phí kết nối, bảng gói nạp, tỷ giá rút).

Còn nằm trong code, chia theo loại:

**a. Dữ liệu nghiệp vụ mẫu** (`inc/demo-data.php`): bản thật cần tài khoản, đơn, ví, chat; đồ án chỉ cần minh họa, nên giữ nguyên hoặc chỉ chuyển phần muốn sửa được.
| Hàm | Dùng ở |
|---|---|
| `tmdt_demo_user()`, `tmdt_demo_account()` | header (số dư, tên), khu tài khoản, nạp, ví |
| `tmdt_demo_account_orders()` | Lịch sử đặt đơn |
| `tmdt_demo_ledger()` | Ví, Lịch sử ví |
| `tmdt_demo_messages()` | Tin nhắn, hộp chat |
| `tmdt_demo_rankings()` | Bảng xếp hạng, khối xếp hạng trang chủ |
| `tmdt_demo_reviews()`, `tmdt_demo_profile_stats()` | Hồ sơ Provider (đánh giá, số theo dõi, ngày tham gia) |
| `tmdt_demo_provider_stats()`, `tmdt_demo_income_by_service()`, `tmdt_demo_provider_inbox()` | Kênh Provider, Ví |
| `tmdt_demo_ticker()` | Dòng "vừa thuê" ở trang chủ |
| `tmdt_demo_gallery()` | Ảnh minh họa sản phẩm Editor / minh chứng rank khi chưa có file thật |
| `tmdt_demo_orders()`, `tmdt_demo_transactions()` | **Không còn nơi nào dùng** (có thể xoá) |

**b. Danh sách cố định trong template** (nên chuyển vào Tùy biến nếu giảng viên cần sửa):
- `template-topup.php`: 3 phương thức thanh toán (QR, ATM, Visa) — sẽ đổi theo plugin thanh toán.
- `template-provider-apply.php`: 5 bước đăng ký Provider, phí từng dịch vụ.
- `template-profile-edit.php`: danh sách tỉnh/thành, ngôn ngữ, múi giờ, kênh thông báo.
- `front-page.php`: 3 bước "cách hoạt động", khối "vì sao an toàn", "kiếm tiền cùng GGStudio" (một phần đã có trong Tùy biến).
- `template-parts/auth.php`: khối giới thiệu đăng nhập/đăng ký (tiêu đề dịch vụ đã lấy từ Tùy biến).
- `template-wallet.php`: ghi chú về nạp/rút.

**c. Nhãn giao diện** (tên tab, nút, tiêu đề cột: "Tất cả", "Thuê ngay", "Đặt lịch"…): để trong code, bọc `__()` là đúng chuẩn WordPress, không cần đưa vào admin.

## 5. Ghi nhận khác (không chặn)
- HTML mỗi trang 270–400 KB: khoảng 120 KB là 400+ icon SVG viết thẳng vào trang, 15 KB dữ liệu popup thanh toán (mọi Provider). Chạy local không ảnh hưởng; nếu đưa lên mạng nên dùng SVG sprite và chỉ nạp dữ liệu popup khi cần.
- Slider Revolution vẫn in một đoạn script nội tuyến (13 KB) dù CSS/JS của nó đã gỡ trên trang GGStudio.
- Code cũ không còn dùng trong `main.js`: đoạn `[data-unfollow]`, đoạn "Bảng xếp hạng" (`[data-rank]`).
- Ảnh và video thật chỉ có cho minh chứng rank (3 ảnh) và sản phẩm Editor (2 video); mọi Coach/Editor mẫu dùng chung.
