# Ghi chép quyết định thiết kế và kỹ thuật

> File này ghi lại các quyết định đã chốt trong quá trình làm dự án, kèm lý do, để sau này (hoặc khi trình bày với giảng viên) giải thích được vì sao làm như vậy.

**Ngày lập:** 2026-11-12

---

## Nội dung

| Ngày | Quyết định | Lý do | Thay cho |
|---|---|---|---|
| 11/11 | Code giao diện trong child theme `woodmart-child`, không dùng kéo thả | Người dùng muốn tự code; child theme không bị ghi đè khi Woodmart cập nhật; plugin vẫn hoạt động nếu giữ `wp_head()`, `wp_footer()`, The Loop | Page builder (Elementor/WPBakery) |
| 11/11 | Không cài Elementor dù Woodmart nhắc | Giao diện tự code, không cần page builder | — |
| 11/11 | Phạm vi: đồ án cho giảng viên, chỉ dùng plugin thanh toán, làm sau cùng | Bối cảnh môn học | Spec bản 0.3 hướng tới nhà đầu tư, đề xuất Next.js |
| 11/11 | Màn nghiệp vụ (chat, ví, nạp…) chỉ làm giao diện với dữ liệu mẫu | Chức năng thật (WebSocket, sổ cái, KYC) vượt phạm vi đồ án | — |
| 11/11 | Không bắt buộc WooCommerce | Sản phẩm là dịch vụ thuê theo giờ, không có giỏ hàng | — |
| 11/11 | Header/footer riêng (`header-tmdt.php`, `footer-tmdt.php`) và gỡ CSS/JS của Woodmart trên trang giao diện mới | Style của Woodmart đè giao diện và làm trang nặng | Override `header.php` của Woodmart |
| 11/11 | Font tiêu đề: bỏ Russo One | Không có dấu tiếng Việt | — |
| 11/11 | Đổi từ nền tối + tím neon sang **nền sáng + xanh chanh** | PlayerDuo, E-Pal dùng tím; nền tối + neon là kiểu giao diện AI hay sinh ra (impeccable); việc chính của người thuê là đọc và so sánh | Bản dark ban đầu |
| 11/11 | Font Bricolage Grotesque (tiêu đề) + Be Vietnam Pro (nội dung) | Có nét riêng, đủ dấu tiếng Việt | Exo 2 + Chakra Petch |
| 11/11 | Không dùng phong cách 3D/WebGL do UI UX Pro Max gợi ý | Spec yêu cầu tải < 2,5 giây trên 4G, mobile-first | — |
| 11/11 | Hero là "sàn" (thanh tìm + bảng đang online) | Người dùng vào là thấy người có thể thuê ngay | Banner quảng cáo + số liệu |
| 11/11 | Bỏ số liệu "500+ Provider, 12.400 đơn" | Số tự đặt, không có thật | — |
| 11/11 | Thẻ Partner có ảnh lớn 4:5, thứ tự ảnh → tên → mô tả → giá → nút Nhắn tin | Yêu cầu của người dùng: người thuê thấy đủ thông tin cần chọn | Thẻ avatar nhỏ |
| 11/11 | 6 ảnh minh họa dùng lại cho nhiều người, căn theo khuôn mặt | Ảnh gốc là hình toàn thân; chỉ có 6 ảnh | Avatar chữ cái |
| 12/11 | Nội dung quản lý trong admin: Provider (post type), Game, Dịch vụ (taxonomy), menu, Tùy biến | Giảng viên kiểm tra admin; theme đúng chuẩn WordPress | Dữ liệu viết cứng trong `inc/demo-data.php` |
| 12/11 | Tạo dữ liệu bằng script dòng lệnh, không thêm nút trong admin | Người dùng không muốn có nút lạ mà WordPress gốc không có | Trang "Thiết lập dữ liệu mẫu" có nút bấm |
| 12/11 | Cho phép AI ghi database qua hàm WordPress | Cần tạo trang, menu, Provider | Quy tắc cấm ghi database trước đó |
| 12/11 | Bỏ lọc theo game ở trang Thuê Partner; chỉ Coach và Highlight lọc theo game. Editor được gắn game | Partner thuê theo giờ, chơi game gì do hai bên trao đổi qua chat (spec mục 13) | Thanh lọc game ở cả 3 trang danh sách |
| 12/11 | Gỡ toàn bộ code giao diện v1, giữ phần admin | Người dùng muốn làm lại giao diện khác | Giao diện v1 (nền sáng, xanh chanh) |
| 12/11 | Giao diện v2 dựng theo bố cục ảnh chụp PlayDuo; màu gom ở `:root` | Người dùng gửi ảnh PlayDuo, muốn giống bố cục rồi tự đổi màu | Tự thiết kế lại theo impeccable |
| 12/11 | Thêm menu "Tài khoản" (2 cấp) và game cha Game PC / Game Mobile | Cột trái khu tài khoản và cột game phải sửa được trong admin | Viết cứng danh sách trong PHP |
| 12/11 | `docs/` theo cấu trúc mẫu của MCP `agents-mcp-server` | Thống nhất với công cụ người dùng đang dùng | `docs/README.md` tự đặt |
| 17/11 | Coach có thêm hình thức chơi cùng người thuê kiểu tryhard để luyện (vừa chơi vừa chỉ, có nhận xét sau trận), ngoài xem lại trận / chỉ lỗi; vẫn không chơi hộ. Partner là chơi vui, giải trí | Người dùng yêu cầu. Mở rộng so với spec mục 4.3 (không sửa file spec) | Coach chỉ xem lại trận |
| 17/11 | Đổi tên dịch vụ "Highlight" thành "Dịch vụ Editor", đổi đường dẫn `/highlight/` → `/dich-vu-editor/` (slug phân loại `editor` giữ nguyên). Chữ "highlight" mô tả việc Editor làm vẫn giữ | Người dùng yêu cầu; tên theo người làm (Partner, Coach, Editor) cho đồng bộ | Tên "Highlight" |
| 17/11 | Trang Dịch vụ Editor có bố cục riêng: dải đầu trang + 3 bước + phí kết nối, ô phong cách, thẻ portfolio 16:9 (video mẫu, phong cách, nút Kết nối · N kim cương); bỏ nhóm HOT, không có tab Giá thấp | Editor trả phí kết nối cố định, chọn theo portfolio và phong cách, khác Partner (dọc) và Coach (ngang) | Trang giống Partner/Coach cũ |
| 17/11 | **Thanh toán bằng popup trên web, không qua chat.** Partner/Coach: nhắn tin chốt trước, rồi bấm Thuê / Đặt lịch (thẻ, hồ sơ, xếp hạng, khung chat) → popup chọn số giờ (Coach thêm hình thức và game) → Thanh toán. Editor: bấm Kết nối → popup trả phí kết nối → mở khóa chat 1 giờ; **không có nút chat Editor ở ngoài**, khung chat Editor bị khóa tới khi kết nối (`template-parts/checkout.php`, `assets/js/pages/checkout.js`) | Người dùng yêu cầu; đổi so với spec 4.2/9 ("nút Thanh toán trong khung chat") | Nút Thanh toán trong khung chat |
| 17/11 | Lưới trang và chữ tiêu đề thống nhất bằng biến trong `:root`: lề `--tmdt-gutter` khớp header; 3 độ rộng `--tmdt-w-wide` 1720 (trang chủ, trang thuê, tài khoản) / `--tmdt-w-main` 1400 (hồ sơ, tin nhắn, xếp hạng) / `--tmdt-w-narrow` 1120 (đăng nhập, trang chữ); tiêu đề trang `--tmdt-fs-page` 28px (điện thoại 24px), tiêu đề khối `--tmdt-fs-section` 20px | Rà nhất quán toàn site: khu tài khoản lệch trái, mỗi nhóm trang một độ rộng và cỡ tiêu đề | Mỗi trang tự đặt độ rộng |
| 17/11 | **Partner thuê tự do, không chọn game**: popup và hồ sơ Partner chỉ chọn số giờ, chơi game gì hai bên tự thỏa thuận qua chat. Chỉ Coach chọn game (Coach thuê theo game) | Người dùng yêu cầu; khớp spec mục 13 (Partner chơi gì do hai bên trao đổi) | Popup Partner có ô chọn game |
| 17/11 | Bảng xếp hạng Editor chỉ tính **lượt kết nối**, không tính kim cương | Phí kết nối thuộc nền tảng, Editor không nhận kim cương trên web (spec mục 5) | Kim cương = lượt × phí |
| 17/11 | Bỏ thẻ "Đặt đơn" trong khung chat | Đặt và trả tiền chỉ ở popup trên trang Provider (quyết định popup thanh toán) | Thẻ đặt đơn trong chat |
| 17/11 | Bỏ số "N video mẫu" ở thẻ Editor và hồ sơ; hồ sơ Editor hiện 5 sản phẩm mới nhất + nút "Xem tất cả (N)" / "Thu gọn" | Người dùng yêu cầu; danh sách dài làm trang hồ sơ quá dài | Hiện hết 12 sản phẩm, kèm số đếm |
| 17/11 | Nhãn game ở Thông tin cá nhân (người thuê) **không giới hạn** số lượng (`data-pick-max="0"`); form Trở thành Provider vẫn tối đa 3 | Người thuê chỉ đánh dấu game mình chơi; Provider cần giới hạn để hồ sơ tập trung | Tối đa 3 nhãn ở cả hai |
| 17/11 | Khung ảnh hồ sơ Provider chỉ hiện ảnh của chính Provider (ảnh đại diện + ảnh đính kèm trong Thư viện); thiếu ảnh thì 5 ô nhỏ là các góc nhìn (toàn thân, cận mặt, nửa trên, nửa dưới) của chính ảnh đại diện | Người dùng yêu cầu: ảnh nhân vật khác trong hồ sơ gây hiểu nhầm | Ghép ảnh mới nhất của người khác |
| 17/11 | Minh chứng rank (Coach) và 5 sản phẩm đầu (Editor: 2 video + 3 ảnh) dùng file thật của người dùng, nạp vào Thư viện bằng `tools/seed-proof-works.php`; mọi hồ sơ mẫu dùng chung | Người dùng cung cấp ảnh rank và video thật; quản lý được trong Thư viện | Ảnh nhân vật minh họa |
| 17/11 | CSS/JS riêng theo nhóm trang ở `assets/css/pages/`, `assets/js/pages/` (messages, auth, account, content, checkout, profile), tự nạp nếu file tồn tại | Nhiều phiên sửa song song không ghi đè `main.css`/`main.js` của nhau | Gom hết vào `main.css`/`main.js` |
| 17/11 | **Đưa giao diện vào admin bằng khối Gutenberg (hướng B), chuyển toàn bộ**: mỗi phần giao diện là một khối GGStudio trong trình soạn thảo Trang; sửa chữ, sắp xếp, thêm/bớt khối được. Nhóm khối "GGStudio" trong bảng chèn khối được chấp nhận (là chỗ WordPress vốn có); không thêm menu, nút, trang cài đặt mới | Người dùng chọn: giảng viên mở Trang trong admin thấy trống ([phân tích](../plan/dua_giao_dien_vao_admin_analysis_20261117.md)) | Giữ page template, chỉ viết tài liệu (hướng A); Elementor |
| 17/11 | **Không cài plugin, không công cụ build** cho khối: JS trình soạn thảo viết thuần (`wp.blocks`, `wp.element`, `wp.serverSideRender`) trong một file `assets/js/editor-blocks.js`; mỗi khối một thư mục `blocks/<tên>/` (`block.json`, `render.php`, `fields.php`) | Người dùng yêu cầu; đúng phạm vi "chỉ plugin thanh toán" | ACF Blocks, `@wordpress/scripts` |
| 17/11 | **Mọi khối GGStudio là khối động (render bằng PHP)**, kể cả phần chữ tĩnh như Cách hoạt động, Vì sao an toàn. Chữ sửa được 2 cách: bấm vào chữ trên bản xem trước rồi gõ (`tmdt_block_edit()`), hoặc ở cột phải; danh sách (các bước, các ý) thêm/xoá/đổi thứ tự ở cột phải | Khối có sẵn của WordPress (Tiêu đề, Đoạn văn, Nhóm) không tạo được đúng HTML hiện có (`ol > li`, icon SVG, link tới Trang khác), nên web sẽ lệch so với hiện nay. PHP vẽ thì ngoài web và bản xem trước giống hệt. Khối có sẵn vẫn chèn được xen giữa các khối GGStudio | Phân tích mục 5.1: khối tĩnh dùng khối có sẵn + mẫu khối |
| 17/11 | Mỗi Trang có một **mẫu khối "GGStudio: <Trang> (bố cục đầy đủ)"** (tab Mẫu khối, nhóm GGStudio) để chèn lại khi lỡ xoá; Trang chưa có khối nào thì web tự vẽ bố cục mặc định | Giảng viên xoá nhầm không làm trang trống; dựng lại được bằng `tools/seed-page-blocks.php --force` | — |
| 17/11 | Trình soạn thảo nạp `main.css` + CSS nhóm trang (`add_editor_style`) và bỏ CSS trình soạn thảo của Woodmart **chỉ trong vùng soạn thảo** (bộ lọc `block_editor_settings_all`), để khối trong admin cùng màu, cùng font với ngoài web | CSS Woodmart (font Poppins, màu tiêu đề) đè lên bản xem trước; tắt hẳn bằng `woodmart_disable_gutenberg_backend_css` làm lệch hộp tùy chọn của Slider Revolution bên dưới | Tắt toàn bộ CSS trình soạn thảo Woodmart |
| 17/11 | Trang chủ = 9 khối riêng (không gộp thành một khối "hàng Provider" chung như phân tích mục 5.2). Danh sách Provider của 4 khối tính một lần ở `tmdt_home_lists()`, nên mỗi người vẫn chỉ xuất hiện một lần dù sắp xếp lại hay bỏ khối. Mục "GGStudio: nội dung trang chủ" và 4 ô chữ banner gỡ khỏi Tùy biến; giá trị mặc định cũ giữ trong `tmdt_home_fields()` cho script chép và trang Đăng nhập | Giữ y HTML và quy tắc không lặp người như trang chủ cũ; chữ chỉ sửa ở một nơi | Khối `provider-row` chọn dịch vụ/tiêu chí |
| 17/11 | 3 trang thuê dùng chung 2 khối "Trang thuê: Dải đầu trang" và "Trang thuê: Danh sách Provider" (chọn dịch vụ trong khối). **Các bước Coach/Editor chỉ sửa một nơi**: khối Dải đầu trang của Trang Thuê Coach / Dịch vụ Editor; hồ sơ Provider (2 bước đầu của Coach là 2 hình thức, các bước Editor ở khung Kết nối) và popup thanh toán đọc lại qua `tmdt_rent_steps()`. 21 ô chữ dải đầu gỡ khỏi Tùy biến | Tránh sửa ở hai nơi; giảng viên sửa trên Trang thuê là hồ sơ và popup đổi theo | Để các bước ở Tùy biến, khối chỉ đọc |

## Còn để ngỏ
- Tên thương hiệu chính thức (đang tạm là GGStudio, đổi trong Tùy biến).
- Dark mode (spec có yêu cầu; màu đã viết bằng biến nên thêm được).
- Ảnh được phép dùng nếu đưa web lên mạng.
- Mức phí đăng ký Provider và tỷ giá rút (spec mục 13).
