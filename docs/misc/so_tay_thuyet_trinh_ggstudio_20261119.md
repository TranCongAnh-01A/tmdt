# Sổ tay thuyết trình GGStudio (cho thành viên chưa từng mở website)

**Ngày lập:** 2026-11-19 · **Dành cho:** 4 bạn trong nhóm chưa mở website GGStudio và chưa dùng WordPress.
**Nhóm (5 người):** Trần Công Anh, Phạm Chí Bình, Nguyễn Thịnh Khang, Hà Tấn Minh, Nguyễn Minh Thái Bảo.

> **Cách dùng:** đọc từ mục 1 đến 3 để hiểu nền tảng; mục 4 và 5 để hiểu cách khách dùng và tiền chảy; mục 6 đến 8 để biết website có gì và sửa ở đâu; mục 9 đến 13 để thuyết trình và trả lời giảng viên.
> **Quy ước:** **[Đã làm]** là có thật trên website hiện tại. **[Dự kiến]** là kế hoạch, **chưa làm**. Không bao giờ nói phần dự kiến như phần đã làm.
> **Nguồn:** [báo cáo + 27 câu vấn đáp](./bao_cao_tmdt_20261119.md), [quyết định thiết kế](./quyet_dinh_thiet_ke.md), [bối cảnh dự án](../PROJECT_CONTEXT.md), [spec gốc](../spec/nen_tang_thue_game_spec_20261111.md), [kế hoạch giao diện](../plan/giao_dien_plan_20261111.md), [kiểm tra giao diện](../audit/giao_dien_audit_20261117.md), [hướng dẫn sửa nội dung admin](./huong_dan_sua_noi_dung_admin.md), ghi chú người nói 29 slide, và website `http://tmdt.test` (đã kiểm tra bằng `curl` ngày 19/11/2026). Chỗ nào spec gốc khác quyết định thiết kế thì sổ tay này theo **quyết định thiết kế**.

---

## 1. GGStudio trong 1 phút (đọc thuộc)

> GGStudio là một **sàn trung gian** cho game thủ Việt Nam từ 18 tuổi. Một bên là **người thuê**, bên kia là **người cung cấp dịch vụ**, gọi chung là **Provider**. Trên sàn có ba dịch vụ: **thuê Player** để chơi cùng cho vui, **thuê Coach** để được huấn luyện lên rank, và **kết nối với Editor** để dựng clip highlight. Cả ba dùng chung **một tài khoản và một ví kim cương**.
>
> Vấn đề nhóm giải quyết: người chơi khó tìm đồng đội hợp tính, khó tìm Coach uy tín, có clip hay nhưng không biết dựng; còn người cung cấp dịch vụ giao dịch riêng qua Facebook, Discord thì dễ bị lừa, không có bằng chứng khi tranh chấp.
>
> Điểm khác biệt: Coach được **thẩm định rank**; Editor chỉ thu **phí kết nối cố định 300 kim cương** để mở chat 1 giờ; Player và Coach **nhận đủ số kim cương niêm yết**; chỉ người **đã thuê và trả tiền** mới được đánh giá.
>
> Nền tảng kiếm tiền chủ yếu bằng **phí giao dịch**: chênh lệch tỷ giá kim cương (nạp khoảng 260 đến 274 đồng một kim cương, rút 230 đồng) và phí kết nối Editor. Phụ là phí đăng ký Provider.
>
> Về sản phẩm: nhóm đã làm **xong giao diện đầy đủ 20 trang cùng dữ liệu mẫu, quản lý được trong trang quản trị WordPress**. Cổng thanh toán VNPay/PayOS, ví thật, chat thời gian thực, đăng nhập và KYC thật là **dự kiến**.

---

## 2. Từ điển thuật ngữ

| Thuật ngữ | Giải thích dễ hiểu |
|---|---|
| **Sàn trung gian (marketplace), C2C** | Nền tảng không tự bán dịch vụ, chỉ làm chỗ cho hai bên gặp nhau, thanh toán, đánh giá, khiếu nại. C2C nghĩa là cả hai bên đều là cá nhân. |
| **Provider** | Tên gọi chung của người cung cấp dịch vụ: Player, Coach, Editor. Họ là đối tác ký hợp đồng cộng tác, không phải nhân viên. |
| **Player** | Người chơi cùng, thuê theo giờ để giải trí. **Trước đây gọi là "Partner"**; ngày 19/11 nhóm đổi tên hiển thị thành Player cho người Việt quen tai, đồng bộ kiểu với Coach và Editor. Link cũ `/thue-partner/` tự chuyển sang `/thue-player/`. |
| **Coach** | Huấn luyện viên, thuê theo giờ để cải thiện kỹ năng. Hồ sơ phải có minh chứng rank và được Admin thẩm định. Không chơi hộ. |
| **Editor** | Người dựng video highlight, montage, short video. Không tính theo giờ trên web: người thuê trả phí kết nối. |
| **Kim cương** | Tiền ảo dùng trong sàn. Người thuê nạp tiền thật để đổi ra kim cương, rồi dùng kim cương để thuê. Mọi giá trên web đều tính bằng kim cương. |
| **Phí kết nối (Editor)** | **300 kim cương mỗi lần** (khoảng 80.000đ), trả để mở khung chat 1 giờ với một Editor. Số này thuộc về nền tảng, Editor không nhận trên web. Phí dựng video hai bên tự thỏa thuận ngoài web. Admin chỉnh được trong Tùy biến. |
| **Popup thanh toán** | Cửa sổ nhỏ hiện ra trên trang khi bấm Thuê / Đặt lịch / Kết nối. Việc trả tiền diễn ra ở đây, **không diễn ra trong khung chat**. |
| **Tạm giữ** | Khi khách thuê Player/Coach, kim cương bị trừ nhưng nền tảng **giữ lại** đến khi đơn xong và hết hạn khiếu nại 48 giờ, rồi mới chuyển cho Provider. |
| **Tỷ giá nạp / tỷ giá rút** | Nạp: khách trả 260 đến 274đ cho một kim cương (gói lớn rẻ hơn). Rút: Provider đổi một kim cương ra 230đ. Phần chênh lệch là doanh thu của nền tảng. |
| **Bảng xếp hạng "Đại gia"** | Tab đầu tiên của trang Bảng xếp hạng: xếp những **người thuê chi nhiều kim cương nhất** (kèm số đơn). Ba tab còn lại xếp Player, Coach, Editor. Dữ liệu minh họa. |
| **KYC** | Xác minh danh tính: Provider nộp ảnh CCCD mặt trước, mặt sau và ảnh selfie cầm CCCD. Bắt buộc trước khi ký hợp đồng và rút tiền. Trên web chỉ có form giao diện **[Dự kiến: xác minh thật]**. |
| **Moderator** | Nhân sự kiểm duyệt: duyệt Provider, thẩm định minh chứng Coach, xử lý khiếu nại. |
| **VNPay / PayOS** | Hai cổng thanh toán Việt Nam (QR, thẻ ATM). **Chưa gắn**; sẽ gắn ở chế độ thử nghiệm (sandbox) để nạp kim cương. |
| **WordPress** | Phần mềm làm website phổ biến, có sẵn trang quản trị, quản lý trang, menu, ảnh. Website GGStudio chạy bản 7.1. |
| **Theme, child theme** | Theme là bộ giao diện của WordPress. **Woodmart** là theme cha mua sẵn; **Woodmart Child** (theme con) là phần nhóm tự code. Cập nhật Woodmart không làm mất phần của nhóm. |
| **wp-admin** | Trang quản trị WordPress, địa chỉ `http://tmdt.test/wp-admin`. Nơi sửa mọi nội dung website. |
| **Trang (Page)** | Một trang của website trong wp-admin (menu "Trang"). Website có 20 Trang. |
| **Khối Gutenberg (block)** | Trình soạn thảo của WordPress chia trang thành các "khối" như lego. Nhóm tự viết **28 khối GGStudio**, mỗi khối là một phần giao diện (banner, bảng xếp hạng, form nạp...). Mở Trang trong admin là thấy từng khối, sửa chữ, kéo sắp xếp, thêm bớt. |
| **Provider (loại nội dung)** | Trong wp-admin có mục **Provider**: mỗi Player/Coach/Editor là một bài viết kèm ảnh, giá, rank. Có hai phân loại: **Dịch vụ** (Player, Coach, Editor) và **Game**. |
| **Tùy biến (Customizer)** | Menu Giao diện → Tùy biến → **GGStudio**: nơi sửa tên thương hiệu, bảng gói nạp, tỷ giá rút, phí đăng ký Provider, phí kết nối Editor. |
| **Thư viện** | Kho ảnh và video của WordPress. Ảnh Provider, minh chứng rank, video mẫu Editor lấy từ đây. |
| **Menu** | Giao diện → Menu: menu trên header, chân trang, menu Tài khoản. |
| **Page builder / Elementor** | Công cụ kéo thả dựng trang. Nhóm **không dùng**; giao diện tự code. |
| **Laragon** | Phần mềm chạy WordPress trên máy tính cá nhân (gồm Apache và MySQL). Website chỉ chạy được khi Laragon bật. |
| **Dữ liệu mẫu** | Dữ liệu nhóm tự tạo để minh họa: 62 Provider, số dư ví, đơn, tin nhắn, bảng xếp hạng, đánh giá. Không phải người dùng thật, không có tiền thật. |
| **Responsive** | Giao diện tự co giãn đẹp trên điện thoại. Đã kiểm tra ở 375px và 1440px. |

---

## 3. Ba dịch vụ khác nhau thế nào

| | **Player** | **Coach** | **Editor** |
|---|---|---|---|
| Dùng để làm gì | Chơi cùng, giải trí, trò chuyện khi chơi | Cải thiện kỹ năng, lên rank | Dựng clip highlight, montage, short video |
| Tính tiền | Theo giờ, giá Player tự đặt (mẫu 80 đến 210 kim cương/giờ) | Theo giờ, giá Coach tự đặt (mẫu 250 đến 500 kim cương/giờ) | **Phí kết nối cố định 300 kim cương/lần**; phí dựng hai bên tự thỏa thuận |
| Người thuê chọn gì | **Chỉ số giờ.** Không chọn game; chơi game gì hai bên thỏa thuận qua chat | Hình thức, game, số giờ | Chỉ bấm Kết nối |
| Nút bấm | **Thuê ngay / Thuê nhanh** (thẻ), **Đặt đơn** (trang hồ sơ) | **Đặt lịch** | **Kết nối · 300** |
| Điểm đặc biệt | Thuê tự do, nhẹ nhàng | Có **minh chứng rank được thẩm định** (nhãn "Đã thẩm định rank"). Hai hình thức: **Xem lại trận, chỉ lỗi** hoặc **Chơi cùng, luyện tryhard** (vừa chơi vừa chỉ, nhận xét sau trận). Không chơi hộ | **Không có nút chat ở ngoài**: phải kết nối mới chat được. Chat mở 1 giờ, thoát ra vào lại trong giờ đó không mất phí. Xem portfolio trước khi chọn |
| Hồ sơ mẫu | 40 | 13 | 9 |
| Nền tảng thu gì | Chênh lệch tỷ giá khi Provider rút | Như Player | Toàn bộ 300 kim cương phí kết nối |

Điểm chung: **nhắn tin chốt trước, rồi mới bấm nút trên web, trả tiền trong popup**.

---

## 4. Hành trình từng vai (đúng tên nút, đúng trang)

> Trên website, góc phải header luôn hiện một **tài khoản mẫu "Gà Mờ Leo Rank"** với 1.910 kim cương, vì chưa có đăng nhập thật. Đây là dữ liệu mẫu, đừng nói là người dùng thật.

### 4.1 Người thuê Player / Coach
1. Vào **Thuê Player** (`/thue-player/`) hoặc **Thuê Coach** (`/thue-coach/`). Lọc, sắp xếp theo **Phù hợp / Đánh giá cao / Được thuê nhiều** (Coach thêm **Giá thấp**), Player có ô phong cách và lọc đang online. Bấm tên game ở cột trái trang chủ để tìm theo game.
2. Bấm vào thẻ để xem **hồ sơ** (ảnh, giá, đánh giá; Coach có **minh chứng rank**).
3. Bấm **Nhắn tin cho ...** (hoặc **Trò chuyện** trong hồ sơ) để chốt giờ với Provider.
4. Bấm **Thuê ngay / Đặt đơn** (Player) hoặc **Đặt lịch** (Coach). Popup hiện ra. Player: chọn số giờ. Coach: chọn **Hình thức**, **Game**, **Số giờ**. Popup ghi **Đơn giá, Tổng thanh toán, Số dư ví**. Nếu thiếu kim cương hiện "Số dư không đủ" kèm link **Nạp kim cương**.
5. Bấm **Thanh toán · N kim cương**. Thông báo: "Đã thuê ... Đơn đã nằm trong Đơn của tôi". **Popup ghi rõ "Bản minh họa: không trừ kim cương thật"**.
6. Hai bên chơi hoặc học. Đơn nằm ở **Đơn của tôi** (`/don-cua-toi/`, có tab trạng thái Đợi nhận đơn / Đang tiến hành / Đã hoàn thành / Đã hủy) và **Lịch sử ví**.
7. Người đã trả tiền được **đánh giá**. Có vấn đề thì khiếu nại (mục 4.4).

### 4.2 Người kết nối Editor
1. Vào **Dịch vụ Editor** (`/dich-vu-editor/`), lọc theo game và **phong cách** (Montage, Cinematic, Meme, Short video, Phân tích, Highlight), xem thẻ portfolio.
2. Mở hồ sơ Editor xem 5 sản phẩm mới nhất, bấm **Xem tất cả (12)** để xem hết.
3. Bấm **Kết nối · 300**. Popup ghi **"Phí kết nối (mở chat 1 giờ)"**, nút **Thanh toán và mở chat · 300**.
4. Trả xong: "Đã mở phiên chat 1 giờ ...". Bấm **Mở khung chat**. Bàn yêu cầu, gửi footage, chốt giá dựng ngay trong chat (footage gửi qua link ngoài web, ví dụ Google Drive).
5. Phí dựng trả ngoài web, nền tảng không thu. Người đã trả phí kết nối được đánh giá Editor.

### 4.3 Người muốn làm Provider
1. Bấm **Trở thành Provider** (header, hoặc `/dang-ky-provider/`).
2. Form có 5 bước theo dõi: **Gửi đơn, KYC, Admin duyệt, Ký hợp đồng, Mở hồ sơ**.
3. **Chọn dịch vụ** (chọn được nhiều): Player (phí đăng ký **50.000đ**), Coach (**100.000đ**), Editor (**50.000đ**).
4. Điền thông tin theo dịch vụ: Coach nhập game, rank cao nhất, vị trí sở trường, số năm chơi, cách tìm lỗi, **ảnh minh chứng rank**; Editor nhập link video mẫu và phong cách (tối đa 3).
5. **KYC**: ảnh CCCD hai mặt và ảnh selfie cầm CCCD. Tích "Tôi đủ 18 tuổi và đồng ý", bấm **Gửi đơn đăng ký**. Admin từ chối thì **hoàn phí đăng ký**.
6. **Nhận khách:** trang **Kênh Provider** (`/kenh-provider/`) có công tắc **Đang nhận khách**, chỉ số (điểm đánh giá, đơn tháng này, thời gian trả lời, chat thành đơn), thu nhập theo ngày và theo dịch vụ, **Tin nhắn khách thuê**. Provider nhận đủ kim cương niêm yết, không hoa hồng.
7. **Rút tiền:** trang **Ví kim cương** (`/vi/`), mục kim cương nhận được, nút **Rút tiền**, ghi "Cần KYC, xử lý 1 đến 3 ngày làm việc", tỷ giá rút **230đ/kim cương**. Trên web ghi rõ **"Bản minh họa: chức năng rút tiền chưa hoạt động"**.

Toàn bộ 4.3 là **giao diện + dữ liệu mẫu**; duyệt đơn, ký hợp đồng, KYC thật là **[Dự kiến]**.

### 4.4 Khi có khiếu nại
- Trang **Trung tâm hỗ trợ** (`/ho-tro/`), mục **Khiếu nại và an toàn**, ghi: mở khiếu nại trong **48 giờ** sau khi đơn hoàn thành, kèm ảnh chụp màn hình và lịch sử chat; đội kiểm duyệt trả lời trong **72 giờ**, có thể hoàn kim cương toàn phần hoặc một phần.
- Quy trình nội bộ: chăm sóc khách hàng nhận khiếu nại → Moderator xem log chat và bằng chứng → quyết định hoàn toàn phần, một phần hoặc giữ nguyên → bộ phận tài chính điều chỉnh ví.
- **Trạng thái:** quy trình và chính sách đã **viết** (trong báo cáo và trang hỗ trợ). Chưa có form mở khiếu nại hoạt động và chưa có xử lý tranh chấp vận hành thật **[Dự kiến]**.

---

## 5. Tiền chảy thế nào

### 5.1 Gói nạp (cấu hình trong Giao diện → Tùy biến → GGStudio)
| Gói (VNĐ) | Kim cương | Đơn giá (đ/kim cương) |
|---|---|---|
| 20.000 (Bonus) | 73 | 274 |
| 50.000 | 185 | 270 |
| 100.000 (Bonus) | 375 | 267 |
| 500.000 (Bonus) | 1.910 | 262 |
| 1.000.000 | 3.830 | 261 |
| 2.000.000 trở lên | ... | 260 |

Bảng có 13 gói từ 20.000đ đến 100.000.000đ; **gói càng lớn đơn giá càng rẻ**. Nhãn **Bonus** gắn cho gói 20.000, 100.000, 500.000. Gói **2.000đ = 7 kim cương** chỉ để **thử cổng thanh toán**, sẽ xóa khi chạy thật (hiện đang được chọn sẵn ở trang Nạp, đơn giá 286đ). Bảng tham khảo trang nạp của PlayerDuo.

### 5.2 Ví dụ tính số cụ thể (slide 19)
| Bước | Số liệu | Ai nhận |
|---|---|---|
| Khách nạp gói **100.000đ** | Nhận **375 kim cương** (khoảng 266,7đ/kim cương) | 100.000đ vào nền tảng |
| Khách thuê Player **140 kim cương/giờ × 2 giờ** | **280 kim cương** (khoảng 74.700đ giá trị nạp) | Player nhận **đủ 280 kim cương** |
| Player **rút 280 kim cương** | 280 × 230đ = **64.400đ** | Player |
| **Chênh lệch** | 74.700 − 64.400 = khoảng **10.300đ** (khoảng 13,8% giá trị đã dùng) | **Nền tảng** |
| Khách **kết nối 1 Editor** | **300 kim cương** (khoảng 80.000đ) | **Nền tảng, 100%** |
| Người muốn làm Coach **nộp đơn** | **100.000đ** (hoàn nếu bị từ chối) | **Nền tảng** |

Tỷ lệ nền tảng giữ trên giá trị nạp: (260 − 230) / 260 = 11,5% đến (274 − 230) / 274 = 16,1%, tức mỗi kim cương nền tảng giữ **30 đến 44đ**.

### 5.3 Nền tảng kiếm tiền ở bước nào
| Bước | Nền tảng có thu không? |
|---|---|
| Khách nạp tiền | Chưa tính doanh thu: kim cương chưa dùng vẫn là **số dư của khách** |
| Khách bấm Thuê, trả kim cương | **Chưa**: nền tảng chỉ **tạm giữ** đến khi đơn xong |
| Provider rút kim cương ra tiền | **Có**: phần chênh lệch tỷ giá nạp và rút |
| Khách kết nối Editor | **Có**: 300 kim cương thuộc nền tảng ngay khi trả |
| Người nộp đơn làm Provider | **Có**: phí đăng ký một lần (phụ), hoàn nếu bị từ chối |

### 5.4 Thuộc mô hình nào trong 5 mô hình doanh thu
| Mô hình | GGStudio |
|---|---|
| 1. Bán hàng sỉ và lẻ | **Phụ**: phí đăng ký Provider (bán dịch vụ thẩm định hồ sơ và ký hợp đồng) |
| 2. Liên kết (Affiliate) | **Không dùng** (hợp tác KOL nếu có chỉ là chi phí tiếp thị) |
| 3. Quảng cáo | **[Dự kiến]**: đẩy hồ sơ nổi bật, banner hãng phụ kiện |
| 4. Phí định kỳ (Subscription) | **[Dự kiến]**: gói VIP theo tháng |
| 5. Phí giao dịch | **CHÍNH**: chênh lệch tỷ giá kim cương + phí kết nối Editor |

Vì sao chọn phí giao dịch: sàn trung gian chỉ có giá trị khi có giao dịch. Thay vì cắt phần trăm trên giờ thuê (Provider thấy bị trừ tiền), nhóm thu qua chênh lệch tỷ giá khi tiền vào và tiền ra.

---

## 6. Tham quan website

Địa chỉ gốc `http://tmdt.test`. Cột "Chỉ vào đâu" là gợi ý khi demo.

| Trang | Đường dẫn | Có gì | Chỉ vào đâu khi demo |
|---|---|---|---|
| Trang chủ | http://tmdt.test/ | Cột game bên trái (Game PC / Game Mobile), banner, dòng "vừa thuê", 3 ô dịch vụ, Đang online, Nổi bật, Cách hoạt động, Bảng xếp hạng tháng, Vì sao an toàn, Kiếm kim cương từ điều bạn giỏi | 3 ô **Thuê Player / Đặt lịch Coach / Xem Editor**; hàng **Đang online** |
| Thuê Player | http://tmdt.test/thue-player/ | Tiêu đề "Tìm bạn chơi cùng", lưới thẻ Player (ảnh, giá, online, đánh giá), ô phong cách, sắp xếp | Nút **Thuê ngay**, **Nhắn tin cho ...**; **không có lọc game** (đúng nghiệp vụ) |
| Thuê Coach | http://tmdt.test/thue-coach/ | Tiêu đề "Lên rank bằng kỹ năng của chính bạn", thẻ ngang, cột game | Nhãn **Đã thẩm định rank**; nút **Đặt lịch Coach** |
| Dịch vụ Editor | http://tmdt.test/dich-vu-editor/ | Tiêu đề "Chọn Editor theo portfolio", 3 bước, phí kết nối, ô phong cách, thẻ video | Nút **Kết nối · 300**; **không có nút chat** |
| Hồ sơ Player (ví dụ) | http://tmdt.test/provider/bong-bong/ | Ảnh, giá, đánh giá, khung đặt đơn dính bên cạnh | Nút **Đặt đơn**, **Trò chuyện** |
| Hồ sơ Coach (ví dụ) | http://tmdt.test/provider/coach-minh-thu/ | Minh chứng rank, hai hình thức, game, khung đặt lịch | **Minh chứng rank**; nút **Đặt lịch** mở popup |
| Hồ sơ Editor (ví dụ) | http://tmdt.test/provider/kai-montage/ | 5 sản phẩm + **Xem tất cả (12)** | Nút **Kết nối** |
| Bảng xếp hạng | http://tmdt.test/bang-xep-hang/ | 4 tab: **Đại gia**, Player, Coach, Editor; kỳ Tuần này / Tháng này / Tháng trước | Tab **Đại gia**; ghi chú "Dữ liệu minh họa" |
| Tin nhắn | http://tmdt.test/tin-nhan/ | Danh sách hội thoại + khung chat, tab Player / Coach / Editor | Cuộc chat Player; chat Editor chỉ mở khi đã kết nối |
| Đăng nhập | http://tmdt.test/dang-nhap/ | Form đăng nhập, cột giới thiệu 3 dịch vụ | Chỉ giao diện |
| Đăng ký | http://tmdt.test/dang-ky/ | Form có **ngày sinh** và xác nhận **18 tuổi** | Dòng "chỉ nhận người từ 18 tuổi"; "Bản minh họa: chưa nối chức năng đăng ký" |
| Nạp kim cương | http://tmdt.test/nap-kim-cuong/ | ID tài khoản + **Tìm kiếm**, 3 phương thức (QR VietQR, thẻ ATM, Visa/Mastercard), lưới gói, **Chi tiết đơn hàng**, ô đồng ý, nút **Thanh toán ngay** | Chọn gói rồi nhìn Chi tiết đơn; ô đồng ý mở khóa nút; cảnh báo 18+ và chống lừa đảo |
| Ví kim cương | http://tmdt.test/vi/ | Số dư, kim cương nhận được (Provider), tỷ giá nạp (từ 260đ) và rút (230đ), nút Rút tiền, chi tiêu theo dịch vụ, giao dịch gần đây | Hai tỷ giá 260 và 230 |
| Lịch sử ví | http://tmdt.test/lich-su-vi/ | Bảng giao dịch, lọc Tất cả / Chi / Nhận / Hoàn | Dòng nạp, chi, nhận |
| Đơn của tôi | http://tmdt.test/don-cua-toi/ | Đơn theo trạng thái, lọc theo dịch vụ | Mã đơn, "2 giờ × 180/giờ" |
| Danh sách theo dõi | http://tmdt.test/theo-doi/ | Tab Theo dõi / Người hâm mộ, thẻ Provider, Hủy theo dõi | Chỉ giữ chân khách |
| Thông tin cá nhân | http://tmdt.test/thong-tin-ca-nhan/ | Biệt danh, giới tính, ngày sinh, tỉnh/thành, ngôn ngữ, múi giờ, thông báo | Chỉ giao diện |
| Trở thành Provider | http://tmdt.test/dang-ky-provider/ | Form 5 bước, chọn dịch vụ kèm phí, KYC, minh chứng | Phí 50.000 / 100.000 / 50.000; nút **Gửi đơn đăng ký** |
| Kênh Provider | http://tmdt.test/kenh-provider/ | Công tắc Đang nhận khách, chỉ số, thu nhập, tin nhắn khách thuê | Dòng "nhận đủ, không hoa hồng" |
| Điều khoản sử dụng | http://tmdt.test/dieu-khoan/ | Trang chữ có mục lục | Sửa bằng khối có sẵn của WordPress |
| Chính sách bảo mật | http://tmdt.test/chinh-sach-bao-mat/ | Trang chữ | — |
| Quy tắc cộng đồng | http://tmdt.test/quy-tac-cong-dong/ | Trang chữ | Cấm giao dịch ngoài sàn |
| Trung tâm hỗ trợ | http://tmdt.test/ho-tro/ | Hỏi đáp, mục **Khiếu nại và an toàn** | Quy trình 48 giờ và 72 giờ |
| Tìm kiếm | http://tmdt.test/?s=coach | Kết quả gom theo 3 dịch vụ | Ô tìm trên header |

Ngoài ra trang không tồn tại trả về **404** có giao diện GGStudio (không phải giao diện Woodmart).

**Menu header:** Trang chủ, Thuê Player, Thuê Coach, Dịch vụ Editor, Bảng xếp hạng; ô hiện số dư kèm **Nạp kim cương**; nút **Trở thành Provider**; bấm avatar mở menu Tài khoản (Tổng quan, Thông tin cá nhân, Danh sách theo dõi, Lịch sử đặt đơn, Ví, Lịch sử ví, Nạp kim cương).

---

## 7. Phần quản trị: muốn sửa gì thì vào đâu

Vào `http://tmdt.test/wp-admin`. Hướng dẫn đầy đủ: [huong_dan_sua_noi_dung_admin.md](./huong_dan_sua_noi_dung_admin.md).

| Muốn sửa | Vào đâu trong wp-admin |
|---|---|
| Chữ, bố cục, thứ tự các phần của một trang | **Trang** → chọn trang → Sửa → các **khối GGStudio**. Bấm vào chữ có khung nét đứt để gõ trực tiếp (Enter lưu, Esc bỏ), hoặc sửa ở cột phải. Kéo mũi tên lên/xuống để sắp xếp; nút **+** → nhóm **GGStudio** để thêm khối; ba chấm → Xoá để bỏ khối |
| Lỡ tay xoá | Tab Trang → **Lịch sử sửa đổi** → Khôi phục; hoặc nút **+** → **Mẫu khối** → nhóm GGStudio → "GGStudio: tên trang (bố cục đầy đủ)" chèn lại bố cục mặc định |
| Nội dung 4 trang chữ (Điều khoản, Chính sách, Hỗ trợ, Quy tắc) | **Trang** → Sửa, dùng khối có sẵn của WordPress |
| Player, Coach, Editor (tên, ảnh, giá, rank, online) | **Provider** (menu bên trái) → chọn từng người; khung "Thông tin Provider" |
| Dịch vụ (Player, Coach, Editor) | **Provider → Dịch vụ** |
| Game, nhóm Game PC / Game Mobile, icon | **Provider → Game** |
| Menu header, chân trang, menu Tài khoản | **Giao diện → Menu** (4 vị trí "GGStudio: ...") |
| Tên thương hiệu, bảng gói nạp, tỷ giá rút, phí đăng ký Provider, phí kết nối Editor, chân trang, mạng xã hội | **Giao diện → Tùy biến → GGStudio** |
| Logo | **Giao diện → Tùy biến → Nhận diện site → Logo** |
| Ảnh, video | **Thư viện** |

Điều nên nói với giảng viên: nhóm **không thêm nút hay trang cài đặt lạ** vào admin, chỉ dùng chỗ WordPress vốn có (Trang, Provider, Menu, Tùy biến, Thư viện).

Lưu ý khi demo admin: có dòng thông báo "This theme requires the following plugin: Elementor" ở đầu admin. Đó là thông báo của theme cha Woodmart, nhóm không dùng Elementor, bỏ qua được (bấm Dismiss). Một số mục menu như Layouts, HTML Blocks, Slides cũng của Woodmart, nhóm không dùng. **Chỉ xem, không bấm lưu thay đổi** khi đang trình bày.

---

## 8. Cách mở website trên máy

1. Mở phần mềm **Laragon**, bấm **Start All** (bật Apache và MySQL).
2. Mở trình duyệt vào **`http://tmdt.test`** (trang khách) hoặc **`http://tmdt.test/wp-admin`** (quản trị).
3. **Tài khoản admin:** hỏi **Công Anh**. Không ghi mật khẩu vào tài liệu hay gửi trong nhóm chat công khai.

**Website chỉ chạy trên máy đã cài dự án** (thư mục `C:\laragon\www\tmdt` có Laragon và database). Máy bạn nào chưa có thì không mở được `tmdt.test`, đó là bình thường vì địa chỉ này chỉ có trên máy đó. Cách xử lý:
- Trình bày trên máy của Công Anh (hoặc máy đã cài dự án).
- Dự phòng: bộ PPT đã có **7 ảnh chụp thật** của website (trang chủ, Thuê Player, hồ sơ Coach, popup thanh toán, Nạp kim cương, trình soạn thảo khối, danh sách Provider trong admin) lưu ở `C:\laragon\www\tmdt\_bao_cao\anh`. Nếu website không lên thì chiếu slide 23 đến 25.
- Nếu `tmdt.test` không vào được: kiểm tra Laragon đã bấm Start All chưa, rồi nhờ Công Anh.

---

## 9. Đã làm / chưa làm

| | Trạng thái | Nói thế nào khi bị hỏi |
|---|---|---|
| 20 trang giao diện, responsive | **Đã làm** | Mở website cho xem |
| 28 khối GGStudio, nội dung sửa được trong admin | **Đã làm** | Mở một Trang trong admin |
| Provider, Dịch vụ, Game quản lý trong admin; 62 hồ sơ mẫu (40 Player, 13 Coach, 9 Editor), 9 game | **Đã làm** | Mở mục Provider |
| Popup Thuê / Đặt lịch / Kết nối | **Đã làm (minh họa, không trừ kim cương thật)** | "Luồng và giao diện đã hoàn chỉnh; phần trừ ví thật thuộc giai đoạn sau" |
| Trang Nạp kim cương có đủ form để gắn cổng | **Đã làm (giao diện)** | "Form đã sẵn sàng để nối cổng thanh toán" |
| Gói nạp, phí, tỷ giá cấu hình trong Tùy biến | **Đã làm** | Mở Tùy biến |
| Cổng thanh toán VNPay/PayOS | **Dự kiến**, làm sau cùng | "Luồng đã thiết kế: kiểm tra chữ ký, cộng kim cương đúng một lần. Nhóm làm sau để giao diện ổn định trước" |
| Ví và sổ cái thật, trừ kim cương thật, rút tiền thật | **Dự kiến** | "Đồ án tập trung vào giao diện và mô hình kinh doanh; ví thật cần hệ thống sổ cái và đối soát, là bước tiếp theo" |
| Chat thời gian thực, thông báo | **Dự kiến** | "Hiện là giao diện chat với hội thoại mẫu; chat thật cần máy chủ thời gian thực" |
| Đăng nhập thật (OTP, Google), KYC, hợp đồng điện tử | **Dự kiến** | "Form KYC và đăng ký đã có giao diện; xác minh thật cần dịch vụ bên ngoài và tư vấn pháp lý" |
| Khiếu nại, tranh chấp vận hành thật | **Dự kiến** | "Quy trình 48 giờ và 72 giờ đã viết ở Trung tâm hỗ trợ" |
| Quảng cáo / Boost, gói VIP, voucher, KOL | **Dự kiến** | "Là hướng mở rộng doanh thu, chưa tính vào số liệu hiện tại" |
| Dark mode | Chưa làm | "Màu đã viết bằng biến nên thêm được" |

**Công thức nói khéo:** (1) nói rõ "đây là phần dự kiến"; (2) nói **vì sao** chưa làm (ngoài phạm vi đồ án, cần dịch vụ thật); (3) nói **đã chuẩn bị gì** (giao diện, form, luồng thiết kế); (4) nói **bước tiếp theo** là gì. Đừng xin lỗi dài, cũng đừng chối.

---

## 10. Đi theo bộ PPT (29 slide)

File PPT: `C:\laragon\www\tmdt\_bao_cao\GGStudio_bao_cao_TMDT_20261119.pptx`. Mỗi slide khoảng 1,5 đến 2 phút (tổng 45 đến 60 phút). Nhóm bốn chương: chương 1 (slide 3 đến 5), chương 2 (6 đến 15), chương 3 (16 đến 20), chương 4 (21 đến 25), chương 5 (26 đến 28). Slide 1, 2, 29 là mở và kết.

### Mở đầu
| # | Tiêu đề slide | Ý chính phải nói | Demo |
|---|---|---|---|
| 1 | GGStudio: nền tảng thuê Player, Coach & Editor game ("Một sàn, ba dịch vụ, một ví kim cương") | Giới thiệu tên đề tài, môn học, nhóm 5 người, ngày 19/11/2026. Hứa sẽ phân biệt rõ **đã làm** và **dự kiến** | Không |
| 2 | Nội dung trình bày | Năm chương theo đề cương: tổng quan, mô hình kinh doanh 8 thành phần, hoạt động TMĐT, website, đánh giá. Chương 2 và 3 nặng phân tích, chương 4 là minh chứng | Không |

### Chương 1. Tổng quan dự án
| # | Tiêu đề slide | Ý chính phải nói | Demo |
|---|---|---|---|
| 3 | Bốn vấn đề của game thủ dẫn tới một ý tưởng: sàn trung gian | Bốn vấn đề: khó tìm đồng đội, khó tìm Coach uy tín, có clip không biết dựng, giao dịch riêng dễ bị lừa. Ý tưởng: sàn trung gian có thanh toán, đánh giá, khiếu nại | Không |
| 4 | GGStudio là sàn C2C: ba dịch vụ trong một tài khoản | C2C, nền tảng không tự bán dịch vụ. Ba dịch vụ Player, Coach, Editor (phí kết nối 300 kim cương). Khách 18+ | Có thể mở trang chủ chỉ 3 ô dịch vụ |
| 5 | Mục tiêu: dựng đủ luồng kinh doanh của sàn, quản lý toàn bộ nội dung trong admin | Mục tiêu và phạm vi: giao diện đầy đủ, màn nghiệp vụ là dữ liệu mẫu, thanh toán gắn sau; năm điểm nổi bật | Không |

### Chương 2. Mô hình kinh doanh (8 thành phần)
| # | Tiêu đề slide | Ý chính phải nói | Demo |
|---|---|---|---|
| 6 | Mô hình kinh doanh GGStudio gồm 8 thành phần | Điểm qua 8 thành phần: giá trị, doanh thu, thị trường, đối thủ, lợi thế, tiếp thị, tổ chức, quản lý | Không |
| 7 | (1) Mỗi nhóm khách nhận một lợi ích cụ thể | Bốn nhóm: người chơi cùng, người lên rank, game thủ cần clip, Provider; mỗi nhóm có khó khăn và lợi ích riêng | Không |
| 8 | (2) Phí giao dịch là mô hình chính trong 5 mô hình đã học | **Chính:** phí giao dịch. **Phụ:** bán dịch vụ (phí đăng ký). **Dự kiến:** quảng cáo, phí định kỳ. **Không dùng:** liên kết. Giải thích vì sao thu qua chênh lệch tỷ giá | Không |
| 9 | (2) Nền tảng giữ khoảng 11,5 đến 16,1% giá trị nạp qua chênh lệch tỷ giá kim cương | Nạp 260 đến 274đ, rút 230đ, giữ 30 đến 44đ mỗi kim cương; phí kết nối Editor 300 kim cương; phí đăng ký 50k/100k/50k; người thuê là người trả chính | Có thể mở **Ví** (tỷ giá 260 và 230) |
| 10 | (3) Hơn 55 triệu người chơi game ở Việt Nam, nhưng Coach và Editor chưa có sàn riêng | 55 triệu người chơi 2024 (Niko Partners), doanh thu 2025 dự kiến vượt 430 triệu USD (VietnamNews); khoảng trống Coach, Editor; kênh khách hàng. Nhớ đọc tên **nguồn** | Không |
| 11 | (4) Khác PlayerDuo: Coach thẩm định, Editor và ví chung | So với PlayerDuo (BTG) và nhóm Facebook/Discord; ba khác biệt; **nói cả hạn chế**: mới, chưa có người dùng, thanh toán và chat thật chưa làm. Nguồn: playerduo.net, xem 19/11/2026 | Không |
| 12 | (5) Sáu lợi thế biến thành lợi ích cụ thể cho khách | Một ví cho ba dịch vụ, Coach thẩm định, Editor phí cố định, Provider nhận đủ, trả tiền trong popup, đánh giá thật | Không |
| 13 | (6) Tiếp thị: từ kênh game thủ đến giữ chân bằng bán chéo | Kênh (Facebook, TikTok/YouTube, Google, Discord, streamer nhỏ); thu hút (tuyển Provider trước, gói Bonus); giữ chân; KPI. Voucher và VIP là dự kiến | Không |
| 14 | (7) Năm bộ phận vận hành, Provider là đối tác ký hợp đồng | Năm bộ phận; luồng "khi có đơn" và "khi có vấn đề" | Không |
| 15 | (8) Nhóm sáng lập 5 người cùng quản lý và quyết định | Đọc tên 5 người, **không nói vai trò riêng**; cách ra quyết định (cả nhóm biểu quyết, chỉnh trong Tùy biến); tranh chấp lớn do nhóm quyết | Không |

### Chương 3. Hoạt động thương mại điện tử
| # | Tiêu đề slide | Ý chính phải nói | Demo |
|---|---|---|---|
| 16 | Người thuê trả tiền; Provider dùng sàn để nhận tiền | Người dùng và người trả tiền không trùng nhau hoàn toàn; khách chưa đăng nhập vẫn xem được | Không |
| 17 | Gói nạp càng lớn càng rẻ; giá giờ do Provider tự đặt | Ba tầng giá: gói nạp, giá giờ (Player 80 đến 210, Coach 250 đến 500), phí kết nối Editor 300 | Có thể mở **Nạp kim cương** |
| 18 | Hai luồng đặt dịch vụ và bước phát sinh doanh thu | Luồng Player/Coach 8 bước, luồng Editor 4 bước. Nhấn: bước trừ kim cương chỉ **tạm giữ**, chưa là doanh thu | Có thể bấm popup thanh toán |
| 19 | Ví dụ: khách nạp 100.000đ, Player rút 64.400đ, nền tảng giữ khoảng 10.300đ | Đi đúng số của mục 5.2; Editor 300 kim cương (khoảng 80.000đ) thuộc nền tảng | Không |
| 20 | Giao diện nạp kim cương đã xong; cổng VNPay/PayOS là bước tiếp theo | **Đã làm:** form nạp, popup minh họa. **Dự kiến:** luồng nạp thật (kiểm tra chữ ký, cộng một lần), hoàn tiền, khiếu nại 48/72 giờ | Có thể mở **Nạp kim cương** |

### Chương 4. Thiết kế, xây dựng và triển khai website
| # | Tiêu đề slide | Ý chính phải nói | Demo |
|---|---|---|---|
| 21 | WordPress + theme con: nội dung nằm trong admin | WordPress 7.1, theme Woodmart + child tự code, không page builder, không sửa lõi; chỉ plugin thanh toán (dự kiến) | Không |
| 22 | 20 trang, 28 khối giao diện, 62 hồ sơ Provider mẫu | Ba nhóm trang: công khai, người thuê, Provider; 9 game; kiểm tra 375px và 1440px | Có thể mở vài trang |
| 23 | Trang chủ và Thuê Player: tìm, lọc Provider ngay từ đầu | Ảnh chụp thật: cột game, banner, Đang online; Thuê Player có lọc và sắp xếp. Mức giao diện + dữ liệu mẫu | **Demo website** (mục 11) |
| 24 | Hồ sơ Coach dẫn tới popup chọn giờ, game, hình thức | Khung đặt đơn dính, minh chứng rank; popup chọn hình thức, game, giờ; trả tiền trong popup, không trong chat; popup ghi "bản minh họa" | **Demo popup** |
| 25 | Giảng viên sửa mọi nội dung ngay trong wp-admin | Bảng "sửa gì ở đâu" (mục 7); khối sửa trực tiếp; không thêm nút lạ; ảnh chụp chỉ để xem | **Demo admin** |

### Chương 5. Đánh giá và kết luận
| # | Tiêu đề slide | Ý chính phải nói | Demo |
|---|---|---|---|
| 26 | Giao diện và quản trị đã xong; thanh toán thật, ví và chat là bước tiếp theo | Hai cột **Đã làm** và **Dự kiến** (mục 9). Nói "không trình bày phần dự kiến như đã làm" | Không |
| 27 | Hạn chế còn lại và lộ trình năm bước phát triển | Hạn chế: dữ liệu mẫu, chưa khảo sát người dùng thật, ảnh nhân vật là tranh game thương mại chỉ dùng local, chưa dark mode. Lộ trình: VNPay/PayOS sandbox → ví và sổ cái → chat thật → KYC → Boost, VIP, PWA (toàn **dự kiến**) | Không |
| 28 | Năm câu trả lời cho đề cương môn học | Kinh doanh gì; bán cho ai; kiếm tiền thế nào; vì sao khách chọn; hoạt động và phát triển ra sao | Không |

### Kết
| # | Tiêu đề slide | Ý chính phải nói | Demo |
|---|---|---|---|
| 29 | Cảm ơn thầy cô đã lắng nghe, mời đặt câu hỏi | Cảm ơn, nói website chạy local ở `tmdt.test`, sẵn sàng mở admin cho giảng viên xem, mời hỏi | Mở website và admin nếu giảng viên yêu cầu |

---

## 11. Kịch bản demo 5 phút trên website

Chuẩn bị trước giờ: bật Laragon (Start All), mở sẵn các tab `http://tmdt.test/` và `http://tmdt.test/wp-admin` (đã đăng nhập sẵn, hỏi Công Anh). Mở thêm 7 ảnh dự phòng.

| Phút | Việc làm (thứ tự bấm) | Nói gì |
|---|---|---|
| 0:00 | Mở **Trang chủ** `http://tmdt.test/`, chỉ cột game trái, hàng **Đang online**, 3 ô dịch vụ | "Một sàn, ba dịch vụ. Dữ liệu là 62 Provider mẫu, không phải người dùng thật" |
| 0:45 | Bấm **Thuê Player**, bấm ô sắp xếp **Đánh giá cao**; chỉ nút **Nhắn tin cho ...** và **Thuê ngay**. Nhắc "không lọc theo game" | "Player thuê tự do, chơi game gì thì chat chốt trước" |
| 1:30 | Bấm **Thuê Coach** → mở **Coach Minh Thư** (`/provider/coach-minh-thu/`), chỉ **Minh chứng rank**, bấm **Đặt lịch** | "Coach được thẩm định rank, có hai hình thức học" |
| 2:15 | Trong popup chọn **Hình thức**, **Game**, **Số giờ**; chỉ **Tổng thanh toán, Số dư ví**; bấm **Thanh toán**; chỉ dòng **"Bản minh họa"** | "Trả tiền trong popup, không qua chat. Đây là bản minh họa, chưa trừ kim cương thật" |
| 3:00 | Bấm **Dịch vụ Editor** → mở **Kai Montage**, bấm **Kết nối · 300**, trả xong bấm **Mở khung chat** | "Editor trả 300 kim cương phí kết nối để mở chat 1 giờ; không có nút chat ngoài" |
| 3:40 | Bấm **Nạp kim cương**, chọn gói, chỉ **Chi tiết đơn hàng**; bấm **Ví** chỉ tỷ giá 260 và 230 | "Nền tảng thu chênh lệch tỷ giá. Cổng VNPay/PayOS là dự kiến" |
| 4:15 | Bấm **Trở thành Provider**, chỉ 5 bước và phí 50.000 / 100.000 / 50.000 | "Provider nộp đơn, KYC, Admin duyệt; hiện là giao diện" |
| 4:40 | Chuyển sang **wp-admin** → **Trang → Trang chủ** (xem các khối GGStudio), rồi **Provider** (62 hồ sơ). Không bấm lưu | "Giảng viên sửa mọi nội dung ở đây, không cần động vào code" |

Mẹo: nếu hết giờ, bỏ bước Nạp và Provider, giữ Coach popup và admin vì đó là phần giảng viên quan tâm nhất.

---

## 12. Câu hỏi hay gặp

### 12.1 27 câu vấn đáp trong báo cáo
Đáp án đầy đủ ở [Phụ lục B của bao_cao_tmdt_20261119.md](./bao_cao_tmdt_20261119.md) (mỗi câu 30 đến 60 giây). Hãy đọc hết; dưới đây là danh sách chủ đề để học.

| Nhóm | Câu hỏi |
|---|---|
| 1. Sản phẩm và tuyên bố giá trị | 1.1 Bán sản phẩm/dịch vụ gì · 1.2 Ý tưởng xuất phát từ đâu · 1.3 Điểm nổi bật · 1.4 Giải quyết nhu cầu nào · 1.5 Vì sao khách chọn |
| 2. Mô hình doanh thu và định giá | 2.1 Kiếm tiền bằng cách nào · 2.2 Doanh thu đến từ đâu · 2.3 Ai dùng, ai trả tiền · 2.4 Mô hình nào trong 5 mô hình · 2.5 Định giá dựa trên yếu tố nào · 2.6 Nhiều Provider thì thu tiền thế nào |
| 3. Thị trường và đối thủ | 3.1 Thị trường mục tiêu · 3.2 Tìm hiểu nhu cầu bằng cách nào · 3.3 Đối thủ trực tiếp · 3.4 Giá và tính năng khác đối thủ · 3.5 Lợi thế cạnh tranh |
| 4. Tiếp thị | 4.1 Khách biết đến bằng cách nào · 4.2 Quảng cáo nền tảng nào · 4.3 Vì sao Facebook, Google · 4.4 Thu hút khách mới · 4.5 Giữ khách quay lại |
| 5. Vận hành và chức năng | 5.1 Khách đặt dịch vụ thế nào · 5.2 Có chức năng TMĐT nào · 5.3 Quy trình thanh toán, xác nhận · 5.4 Ai xử lý đơn · 5.5 Lỗi giao dịch, khiếu nại · 5.6 Phát triển thêm gì |
| Câu thêm (cuối Phụ lục B) | Vì sao không thu hoa hồng trên giờ thuê · Vì sao dùng kim cương · Provider hẹn khách ngoài sàn thì sao |

Số nên nhớ để trả lời nhanh: nạp 260 đến 274đ, rút 230đ, giữ 11,5 đến 16,1%; ví dụ 100.000đ → 375 kim cương → 280 → 64.400đ → nền tảng giữ khoảng 10.300đ; Editor 300 kim cương; phí đăng ký 50.000 / 100.000 / 50.000; 20 trang, 28 khối, 62 Provider, 9 game; khiếu nại 48 giờ, xử lý 72 giờ; rút tiền 1 đến 3 ngày làm việc.

### 12.2 Câu hỏi kỹ thuật và thêm

**Vì sao chọn WordPress?**
WordPress có sẵn trang quản trị, quản lý trang, menu, thư viện ảnh và phân loại nội dung, nên giảng viên kiểm tra và sửa nội dung được ngay mà nhóm không phải dựng backend từ đầu. Đồ án tập trung vào giao diện và mô hình kinh doanh; các phần như chat thời gian thực hay sổ cái đã được xác định là ngoài phạm vi đồ án.

**Vì sao không dùng Elementor hay page builder?**
Nhóm chọn tự code giao diện trong child theme để kiểm soát hoàn toàn bố cục, nhẹ hơn và không phụ thuộc plugin. Để vẫn sửa được trong admin, nhóm tự viết 28 khối Gutenberg. Dòng nhắc Elementor trong admin là của theme cha Woodmart, không phải nhóm dùng.

**Khối Gutenberg là gì? Khác gì page builder?**
Gutenberg là trình soạn thảo có sẵn của WordPress, chia trang thành các khối. Nhóm đăng ký 28 khối riêng, mỗi khối là một phần giao diện, hiển thị trong admin giống hệt ngoài web, sửa chữ trực tiếp, sắp xếp, thêm bớt. Khác page builder ở chỗ không cài plugin nào thêm, chỉ dùng chức năng có sẵn của WordPress.

**Dữ liệu trên website có thật không?**
Không. 62 Provider, số dư ví, đơn, tin nhắn, bảng xếp hạng, đánh giá đều là dữ liệu mẫu nhóm tự tạo. Ảnh nhân vật minh họa là tranh game thương mại, chỉ dùng cho đồ án chạy local. Riêng ảnh minh chứng rank và video mẫu Editor là file thật nhóm đưa vào Thư viện. Nhóm nói rõ điều này ở slide 5, 23 và 27.

**Thanh toán đã chạy chưa?**
Chưa. Trang Nạp kim cương và popup thanh toán dịch vụ mới ở mức giao diện, popup ghi rõ không trừ kim cương thật. Cổng VNPay/PayOS là bước cuối kế hoạch: chế độ thử nghiệm, kiểm tra chữ ký, cộng kim cương đúng một lần để chống gọi lặp.

**Website có bảo mật không?**
Hiện không có tài khoản hay tiền thật nên chưa có dữ liệu nhạy cảm. Code tuân theo quy tắc WordPress: lọc dữ liệu khi in ra, không sửa lõi hay plugin, và nhóm đã rà soát bảo mật 28 khối ngày 18/11. Khi gắn thanh toán thật, nhóm sẽ dùng mã nonce cho form, kiểm tra chữ ký của cổng và chỉ tin số liệu tra từ máy chủ, không tin số gửi lên từ trình duyệt.

**Vì sao đổi Partner thành Player?**
Người dùng Việt quen với từ Player; tên mới đồng bộ kiểu với Coach và Editor. Ngày 19/11 nhóm đổi tên hiển thị trên toàn website, mã nội bộ giữ nguyên, đường dẫn mới `/thue-player/` và link cũ `/thue-partner/` tự chuyển hướng 301.

**Vì sao phí kết nối Editor là 300 kim cương?**
Đây là mức phí cố định do nền tảng đặt, khoảng 80.000đ mỗi lần, thuộc về nền tảng 100% và Editor không tự đặt giá. Spec ban đầu nêu ví dụ 10 đến 20 kim cương; ngày 19/11 nhóm nâng lên 300 (ghi trong quyết định thiết kế). Mức này chỉnh được trong Tùy biến, chưa kiểm chứng với người dùng thật nên nhóm sẵn sàng điều chỉnh. Đừng bịa thêm lý do ngoài những điều này.

**Vì sao Editor không có nút chat bên ngoài?**
Theo quyết định thiết kế, Editor trả phí kết nối trước thì mới được chat; Editor không tự đặt giá trên web. Chat mở 1 giờ, thoát ra vào lại trong giờ đó không mất phí; muốn chat lại ở lần sau phải kết nối mới.

**Vì sao thanh toán trong popup chứ không trong chat?**
Để mọi giao dịch được ghi nhận rõ ràng trên web, dễ đối chiếu khi khiếu nại. Chat chỉ dùng để chốt giờ và yêu cầu. Quyết định này đổi so với spec ban đầu (nút Thanh toán trong khung chat), theo [quyết định thiết kế](./quyet_dinh_thiet_ke.md) ngày 17/11.

**Nếu Provider hẹn khách giao dịch ngoài sàn?**
Quy tắc cộng đồng cấm. Chat sẽ có cảnh báo khi trao đổi liên lạc ngoài sàn (**dự kiến**), vi phạm bị cảnh cáo, đóng băng ví, khóa tài khoản. Riêng Editor được trao đổi ngoài sàn sau khi đã trả phí kết nối.

**Tại sao Player nhận đủ kim cương mà nền tảng vẫn có lời?**
Vì nền tảng thu ở hai đầu quy đổi: khách nạp với giá 260 đến 274đ mỗi kim cương, còn Provider rút chỉ được 230đ. Provider thấy số nhận bằng số niêm yết, nền tảng giữ phần chênh lệch (khoảng 11,5 đến 16,1%).

---

## 13. Lưu ý khi thuyết trình

1. **Luôn phân biệt Đã làm và Dự kiến.** Mỗi khi nhắc VNPay/PayOS, ví thật, chat thật, KYC thật, quảng cáo, VIP: thêm chữ "dự kiến". Không bao giờ nói "đã có" cho phần đó. Trên slide, hai trạng thái có màu khác nhau.
2. **Nói "giao diện và dữ liệu mẫu"** khi chỉ vào Ví, Đơn, Tin nhắn, Kênh Provider, Bảng xếp hạng. Đừng nói "người dùng đã nạp" hay "có X đơn".
3. **Số liệu thị trường phải có nguồn:** Niko Partners (hơn 55 triệu người chơi 2024, khoảng 54,4% dân số) và VietnamNews (doanh thu 2025 dự kiến vượt 430 triệu USD, tăng 36,4%); thông tin PlayerDuo lấy từ playerduo.net, xem ngày 19/11/2026. Báo cáo ghi hai số liệu thị trường được lấy qua công cụ tìm kiếm, nên **mở link ở Phụ lục A của báo cáo kiểm tra lại trước giờ nộp**.
4. **Không hứa điều chưa có.** Không hứa ngày làm xong cổng thanh toán, không hứa số người dùng. Nếu bị hỏi, nói theo công thức ở mục 9.
5. **Không nói vai trò riêng của từng thành viên.** Chỉ nói "nhóm 5 người cùng quản lý và quyết định".
6. **Dùng đúng tên:** Player (không nói Partner), phí kết nối Editor là **300 kim cương**, Provider là tên gọi chung.
7. **Không so sánh quá đà với PlayerDuo.** Nhóm không đối đầu trực diện ở mảng chơi cùng; GGStudio cạnh tranh bằng hệ sinh thái ba dịch vụ và độ tin cậy. Điều khoản PlayerDuo không công bố mức hoa hồng, nên không nêu con số đó.
8. **Khi demo admin: chỉ xem, không lưu.** Nếu lỡ sửa, dùng Lịch sử sửa đổi để khôi phục.
9. **Nếu website lỗi giữa chừng:** bình tĩnh chuyển sang ảnh chụp dự phòng (mục 8), không loay hoay sửa trước giảng viên.
10. **Ai cũng nên đọc hết mục 12** trước khi trình bày, vì giảng viên có thể hỏi bất kỳ ai.
