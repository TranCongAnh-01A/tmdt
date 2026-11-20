# Hướng dẫn sửa nội dung GGStudio trong trang quản trị WordPress

> File "sống": cập nhật mỗi khi đổi chỗ quản lý nội dung. **Cập nhật lần cuối:** 2026-11-17.
> Dành cho giảng viên và người quản trị: muốn sửa cái gì thì vào đâu, sửa thế nào, lỡ tay thì khôi phục ra sao.

---

## 1. Website được dựng thế nào
- Nền tảng: **WordPress** (bản 7.1), theme **Woodmart** và child theme tự viết **Woodmart Child** (thư mục `wp-content/themes/woodmart-child`). Không dùng page builder (Elementor) hay plugin nào thêm.
- **Mọi nội dung đều sửa trong trang quản trị** (`http://tmdt.test/wp-admin`). Code trong theme chỉ lo phần hiển thị.
- Giao diện từng Trang được chia thành **khối** (block) trong trình soạn thảo Gutenberg có sẵn của WordPress. Child theme đăng ký **28 khối riêng**, nằm trong nhóm **GGStudio** của bảng chèn khối. Mở bất kỳ Trang nào là thấy các khối đó, xem trước giống ngoài web, sửa chữ, sắp xếp, thêm hoặc bớt được.

## 2. Muốn sửa gì thì vào đâu
| Muốn sửa | Vào đâu trong admin | Ghi chú |
|---|---|---|
| Chữ, bố cục, thứ tự các phần của một trang | **Trang** → chọn trang → **Sửa** → các khối GGStudio | Xem mục 3 và bảng ở mục 5 |
| Nội dung trang chữ (Điều khoản, Chính sách bảo mật, Hỗ trợ, Quy tắc cộng đồng) | **Trang** → chọn trang → Sửa | Soạn bằng khối có sẵn của WordPress (Tiêu đề, Đoạn văn, Danh sách, Chi tiết). Mục lục bên trái tự lấy từ các tiêu đề H2 |
| Menu trên header, 2 cột menu chân trang, menu Tài khoản (cột trái khu tài khoản + menu avatar) | **Giao diện → Menu** | 4 vị trí "GGStudio: …" |
| Logo | **Giao diện → Tùy biến → Nhận diện site → Logo** | Chưa chọn logo thì header hiện chữ cái đầu của tên |
| Tên thương hiệu, phí kết nối Editor, bảng gói nạp, phí đăng ký Provider, tỷ giá rút, hộp khuyến mãi ở cột game, chân trang, link mạng xã hội | **Giao diện → Tùy biến → GGStudio** | Thiết lập dùng chung toàn site (16 ô). Tên thương hiệu đổi ở đây thì mọi chỗ ghi `{thuong_hieu}` trong khối đổi theo |
| Player, Coach, Editor (tên, ảnh, mô tả, giá, rank, vị trí, phong cách, online, thẩm định…) | **Provider** (menu bên trái) → từng người | Khung "Thông tin Provider" dưới trình soạn thảo. Hồ sơ Provider ngoài web vẽ từ dữ liệu này |
| Danh sách game, nhóm Game PC / Game Mobile, icon game | **Provider → Game** | Ô "Mô tả" của game là tên viết tắt |
| 3 dịch vụ (Player, Coach, Editor) | **Provider → Dịch vụ** | Đường dẫn tĩnh phải giữ `partner`, `coach`, `editor` |
| **Duyệt đơn làm Provider** | **Đơn đăng ký Provider** (menu bên trái) → **Đơn Player / Đơn Coach / Đơn Editor** → mở đơn → xem thông tin và ảnh KYC → **Duyệt** hoặc **Từ chối** (có lý do) → Lưu | Số bên cạnh tên mục là số đơn chờ duyệt. Duyệt xong hệ thống tạo hồ sơ Provider ở dạng **nháp**; hồ sơ chỉ xuất bản khi người dùng bấm **Ký và mở hồ sơ** ở trang Trở thành Provider. Đơn đã xử lý không đổi được quyết định. Ảnh KYC chỉ admin xem được, nằm ngoài Thư viện |
| Ảnh, video (ảnh Provider, minh chứng rank, sản phẩm Editor) | **Thư viện** | Hồ sơ mẫu chọn ảnh ở đây. Provider thật tự tải ở trang Hồ sơ Provider; file của họ cũng vào Thư viện (đính kèm bài Provider) nên admin xem và xoá được |
| Trang nào là trang chủ | **Cài đặt → Đọc** | Trang chủ tĩnh = "Trang chủ" |

## 3. Cách sửa một trang bằng khối GGStudio
1. Vào **Trang**, bấm tên trang (ví dụ "Trang chủ"). Trình soạn thảo hiện các khối, mỗi khối là bản xem trước thật của phần đó trên web.
2. **Sửa chữ trực tiếp:** rê chuột lên chữ, chữ nào có **khung nét đứt** là sửa được. Bấm vào, gõ chữ mới; **Enter** để lưu vào khối, **Esc** để bỏ. Bản xem trước tự vẽ lại.
3. **Sửa ở cột phải:** bấm chọn khối, mở tab **Khối** ở cột phải. Mọi chữ của khối nằm ở khung "Nội dung". Các danh sách (các bước, các ý, phương thức thanh toán, tỉnh/thành…) có khung riêng: sửa từng mục, **thêm mục**, **xoá** (thùng rác), **đổi thứ tự** (mũi tên lên/xuống). Một số khối có công tắc ẩn/hiện (ví dụ "Hiện 3 số liệu" ở banner).
4. **Sắp xếp các khối:** chọn khối rồi bấm mũi tên lên/xuống trên thanh công cụ của khối, hoặc kéo khối trong **Xem dạng danh sách** (nút ba gạch ở góc trên bên trái).
5. **Thêm khối:** bấm nút **+** (góc trên bên trái) → nhóm **GGStudio** đứng đầu. Có thể chèn cả khối có sẵn của WordPress (Đoạn văn, Ảnh, Tiêu đề…) xen giữa các khối GGStudio.
6. **Xoá khối:** chọn khối → nút ba chấm (⋮) → **Xoá**.
7. Bấm **Lưu thay đổi** (hoặc **Cập nhật**), rồi **Xem trang** để thấy ngoài web.

Lưu ý:
- Bản xem trước chỉ để nhìn: link, nút, tab, popup không bấm được trong trình soạn thảo. Tương tác thử ngoài web.
- Vùng soạn thảo hẹp hơn cửa sổ trình duyệt, nên một số phần tự chuyển sang kiểu màn hẹp (ví dụ thẻ Provider xoay vòng ở banner trang chủ bị ẩn khi vùng soạn thảo dưới khoảng 1200px). Thu cột phải lại hoặc dùng màn hình rộng hơn để thấy đầy đủ.
- Số liệu nghiệp vụ (số dư, đơn, ví, tin nhắn, bảng xếp hạng, đánh giá) là **dữ liệu minh họa** trong code (`inc/demo-data.php`), vì đồ án chưa có hệ thống đơn/ví thật. Khối hiển thị số liệu đó, còn chữ xung quanh thì sửa được.

## 4. Lỡ tay xoá hay sửa sai thì sao
- **Bản sửa đổi:** cột phải → tab **Trang** → **Lịch sử sửa đổi** (Bản sửa đổi) → chọn bản cũ → **Khôi phục**.
- **Mẫu khối:** nút **+** → tab **Mẫu khối** → nhóm **GGStudio** → "GGStudio: <tên trang> (bố cục đầy đủ)" chèn lại toàn bộ bố cục mặc định của trang.
- **Trang trống:** nếu xoá hết khối mà chưa chèn gì, ngoài web tự vẽ bố cục mặc định, trang không bị trắng.
- **Dựng lại bằng lệnh** (người làm đồ án): `tools/seed-page-blocks.php --force` ghi lại bố cục mặc định cho mọi trang (xem `docs/tmdt_setup.md`).

## 5. Trang nào có những khối nào
| Trang (admin) | Đường dẫn | Các khối (theo thứ tự) | Sửa được gì nổi bật |
|---|---|---|---|
| Trang chủ | `/` | Banner · 3 ô dịch vụ · Đang online · Nổi bật · Dịch vụ Editor · Cách hoạt động · Bảng xếp hạng tháng · Vì sao an toàn · Kêu gọi làm Provider | Chữ banner, 2 nút, nhãn số liệu; tên/mô tả/nút 3 ô dịch vụ; các bước; các ý an toàn; các cách kiếm kim cương. Mỗi Provider chỉ hiện một lần dù đổi thứ tự khối |
| Thuê Player, Thuê Coach, Dịch vụ Editor | `/thue-player/`, `/thue-coach/`, `/dich-vu-editor/` | Trang thuê: Dải đầu trang · Trang thuê: Danh sách Provider | Dòng nhỏ, tiêu đề, mô tả, **các bước** (Coach, Editor), dòng phí kết nối; thanh sắp xếp, ô phong cách, số thẻ mỗi lần "Xem thêm". **Các bước Coach/Editor dùng chung với hồ sơ Provider và popup thanh toán**: 2 bước đầu của Coach là 2 hình thức khi Đặt lịch |
| Bảng xếp hạng | `/bang-xep-hang/` | Bảng xếp hạng | Tiêu đề, dòng ghi chú, bảng và khoảng thời gian mở sẵn |
| Tin nhắn | `/tin-nhan/` | Tin nhắn: Hộp trò chuyện | Tiêu đề |
| Đăng nhập, Đăng ký | `/dang-nhap/`, `/dang-ky/` | Đăng nhập / Đăng ký | Chế độ, tiêu đề, cột giới thiệu (3 dịch vụ, ví), chữ nút, dòng an toàn |
| Danh sách theo dõi | `/theo-doi/` | Tài khoản: Danh sách theo dõi | Tiêu đề, tên 2 tab, chữ nút |
| Đơn của tôi | `/don-cua-toi/` | Tài khoản: Tiêu đề trang · Tài khoản: Lịch sử đặt đơn | Tiêu đề, mô tả; ẩn/hiện lọc dịch vụ |
| Kênh Provider | `/kenh-provider/` | Tiêu đề trang · Nhận khách · Chỉ số · Thu nhập · Tin nhắn khách thuê | Tiêu đề, gợi ý, ghi chú từng phần |
| Ví kim cương | `/vi/` | Tiêu đề trang · Số dư và tỷ giá · Chi tiêu theo dịch vụ · Giao dịch gần đây | Chữ trên thẻ ví, điều kiện rút, số giao dịch hiện |
| Lịch sử ví | `/lich-su-vi/` | Tiêu đề trang · Lịch sử ví | Ẩn/hiện ô chọn ngày |
| Nạp kim cương | `/nap-kim-cuong/` | Tiêu đề trang · Nạp kim cương | Tiêu đề các phần, **phương thức thanh toán** (mã, icon, tên), chữ nút, các dòng lưu ý. Gói nạp sửa ở Tùy biến |
| Thông tin cá nhân | `/thong-tin-ca-nhan/` | Tiêu đề trang · Thông tin cá nhân | **Tỉnh/thành, ngôn ngữ, múi giờ, kênh thông báo** (bật sẵn hay không), tiêu đề các phần |
| Trở thành Provider | `/dang-ky-provider/` | Tiêu đề trang · Đăng ký Provider | Banner, **5 bước đăng ký**, mô tả 3 dịch vụ, tiêu đề và gợi ý từng phần. Phí đăng ký sửa ở Tùy biến |
| Hồ sơ Provider | `/ho-so-provider/` | Tiêu đề trang · Hồ sơ Provider | Dòng hướng dẫn đầu trang, gợi ý phần ảnh, sản phẩm (Editor), minh chứng rank (Coach), chữ nút lưu. **Provider đã ký hợp đồng tự sửa hồ sơ công khai ở đây** (mỗi dịch vụ một tab); người khác vào sẽ bị chuyển đi. Mục menu nằm trong nhóm Provider của Menu Tài khoản |
| Điều khoản, Chính sách bảo mật, Hỗ trợ, Quy tắc cộng đồng | `/dieu-khoan/` … | Khối có sẵn của WordPress | Toàn bộ nội dung |

## 6. Những phần không nằm trong khối, và vì sao
| Phần | Sửa ở đâu | Lý do |
|---|---|---|
| Header (logo, menu, ô tìm), chân trang | Giao diện → Menu, Tùy biến | Dùng chung mọi trang, theo cách chuẩn của theme WordPress |
| Cột chọn game bên trái (trang chủ, trang thuê), cột trái khu tài khoản | Provider → Game; Giao diện → Menu (menu Tài khoản) | Là khung trang, lấy từ dữ liệu |
| Hồ sơ từng Provider | Provider → từng người | Mỗi Provider là một bài của loại nội dung Provider |
| Popup thanh toán (Thuê / Đặt lịch / Kết nối), hộp chat trượt | Dữ liệu Provider; các bước Coach/Editor ở Trang thuê; phí kết nối ở Tùy biến | Dùng chung mọi trang, mở bằng nút |
| Nhãn giao diện (tên tab trạng thái đơn, chữ "Tất cả", "Thuê ngay"…) | Trong code (bọc hàm dịch `__()`) | Đúng chuẩn WordPress cho nhãn giao diện |

Dòng "This theme requires the following plugin: Elementor" ở đầu admin là thông báo của theme cha Woodmart (các trang demo của Woodmart dùng Elementor). GGStudio không dùng Elementor; có thể bấm "Dismiss this notice". Các mục Layouts, HTML Blocks, Slides, Sidebars, Projects trong menu admin cũng là của Woodmart, GGStudio không dùng.

### Người dùng
Người đăng ký trên web nằm trong **wp-admin → Người dùng** (vai trò Subscriber, không vào được wp-admin). Sửa tên, email, đổi mật khẩu ở đó. Số dư, ID, ngày sinh là trường tùy chỉnh `tmdt_balance`, `tmdt_member_id`, `tmdt_birthday` (chưa có ô sửa trong admin). Tài khoản demo tạo bằng `tools/seed-demo-user.php "<mật khẩu>"`.

## 6b. Ví kim cương và nạp tiền (20/11/2026)
- **Tùy biến → GGStudio**: Bảng mệnh giá nạp (sửa xong sản phẩm gói WooCommerce tự đồng bộ) và Phí đăng ký Player/Coach/Editor (đơn vị **kim cương**, trừ vào ví khi gửi đơn, hoàn khi từ chối).
- **WooCommerce → Đơn hàng**: mỗi lần nạp là một đơn; ghi chú đơn cho biết đã cộng kim cương chưa. Webhook không về: đổi đơn Tạm giữ sang Đang xử lý để cộng (đúng một lần). Hoàn tiền sau khi đã cộng: ghi chú "CẦN XỬ LÝ TAY" (xem [triển khai host](./trien_khai_host_sepay.md) mục 6).
- Sản phẩm gói (SKU `tmdt-pack-<VNĐ>`) là sản phẩm ẩn, không sửa tay.

## 7. Cho người đọc code
- Mỗi khối một thư mục `blocks/<tên>/`: `block.json` (tên, nhóm, thuộc tính và chữ mặc định, theo chuẩn WordPress), `render.php` (HTML, dùng chung cho ngoài web và bản xem trước), `fields.php` (các ô ở cột phải).
- Mọi khối là **khối động** (dynamic block): nội dung Trang chỉ lưu thuộc tính, ví dụ `<!-- wp:tmdt/ranking {"board":"coach"} /-->`; HTML do PHP vẽ, nên trình soạn thảo và ngoài web giống hệt nhau.
- `assets/js/editor-blocks.js` (JS thuần, không công cụ build) dựng phần soạn thảo chung cho mọi khối: bản xem trước (ServerSideRender), cột phải, sửa chữ trực tiếp.
- `inc/blocks.php`: đăng ký khối, nhóm và mẫu khối GGStudio, bố cục mặc định từng trang (`tmdt_block_layouts()`), CSS trình soạn thảo.
- Template trang (`page-templates/`) chỉ còn khung: `get_header` → (cột trái) → `tmdt_the_blocks()` → `get_footer`.
- Chi tiết thiết kế: [phân tích và tiến độ](../plan/dua_giao_dien_vao_admin_analysis_20261117.md), [quyết định thiết kế](./quyet_dinh_thiet_ke.md).

## 8. Đoạn tóm tắt để báo cáo
> Website GGStudio dùng WordPress với theme Woodmart và child theme tự viết. Toàn bộ nội dung quản lý trong trang quản trị: loại nội dung **Provider** (Player/Coach/Editor) kèm phân loại Dịch vụ và Game, 4 menu, Thư viện ảnh/video, 16 thiết lập chung trong Tùy biến, và **20 Trang**. Mỗi Trang được dựng bằng **khối Gutenberg**: child theme đăng ký 28 khối GGStudio (khối động, HTML vẽ bằng PHP, dùng lại code giao diện), nên mở Trang trong admin là thấy bản xem trước giống ngoài web, sửa chữ ngay trên bản xem trước hoặc ở cột phải, sắp xếp, thêm, bớt khối, chèn lại bố cục mặc định bằng mẫu khối. Không cài page builder hay plugin nào thêm; plugin duy nhất sẽ gắn là cổng thanh toán cho trang Nạp kim cương.
