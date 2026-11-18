# Báo cáo đồ án: GGStudio, nền tảng thuê Player, Coach và Editor game

**Môn học:** Xây dựng & Triển khai Ứng dụng Thương mại điện tử
**Nhóm (5 người):** Trần Công Anh, Phạm Chí Bình, Nguyễn Thịnh Khang, Hà Tấn Minh, Nguyễn Minh Thái Bảo
**Ngày lập:** 2026-11-19 · **Website:** WordPress chạy local `http://tmdt.test` (Laragon)

> File này là **nội dung gốc** của báo cáo thuyết trình (PPT) và là tài liệu ôn vấn đáp. Bố cục theo đề cương 5 chương trong file yêu cầu của giảng viên (`Bo_yeu_cau_bao_cao_TMDT_va_van_dap.md`).
> Quy ước: **[Đã làm]** là có thật trên website hiện tại; **[Dự kiến]** là kế hoạch, chưa triển khai. Không trình bày phần dự kiến như phần đã làm.
> Số liệu lấy từ website (Tùy biến, dữ liệu mẫu) ghi rõ; số liệu thị trường và đối thủ có nguồn ở Phụ lục A.

---

## Chương 1. Tổng quan dự án

### 1.1 Giới thiệu đề tài
- **Tên dự án:** GGStudio (tên thương hiệu tạm, đổi được trong admin: Giao diện → Tùy biến).
- **Là gì:** sàn trung gian (marketplace) kết nối **người thuê** (game thủ) với **người cung cấp dịch vụ** (gọi chung là Provider) trong một tài khoản, một ví kim cương.
- **Loại mô hình:** nền tảng trung gian **C2C**: cả người thuê và Provider đều là cá nhân; nền tảng không tự bán dịch vụ mà cung cấp nơi gặp nhau, thanh toán, đánh giá và xử lý khiếu nại.

### 1.2 Ba dịch vụ chính
| Dịch vụ | Người thuê nhận được gì | Cách tính tiền |
|---|---|---|
| **Thuê Player** | Người chơi cùng để giải trí, có bạn đánh cùng, trò chuyện | Theo giờ, giá do Player tự đặt (kim cương/giờ). Thuê tự do, chơi game gì hai bên tự thỏa thuận qua chat |
| **Thuê Coach** | Huấn luyện viên giúp cải thiện kỹ năng: xem lại trận, chỉ lỗi, hoặc chơi cùng kiểu tryhard rồi nhận xét | Theo giờ, giá do Coach đặt; chọn game và hình thức. Hồ sơ Coach phải có minh chứng rank, được Admin thẩm định |
| **Dịch vụ Editor** | Kết nối với người dựng highlight, montage, short video | Trả **phí kết nối cố định** (300 kim cương/lần, Admin cấu hình) để mở chat 1 giờ; phí dựng hai bên tự thỏa thuận |

### 1.3 Lý do chọn đề tài (vấn đề thực tế)
1. Người chơi muốn có đồng đội vui vẻ, chất lượng nhưng khó tìm người phù hợp.
2. Người muốn lên rank thiếu nơi tìm Coach uy tín, giá minh bạch, quy trình rõ ràng.
3. Game thủ, streamer có nhiều clip hay nhưng không có thời gian hoặc kỹ năng dựng.
4. Người chơi giỏi, Coach, Editor muốn kiếm thu nhập nhưng giao dịch riêng qua Facebook, Discord dễ bị lừa, không có bằng chứng khi tranh chấp.

### 1.4 Mục tiêu và phạm vi đồ án
- **Mục tiêu:** dựng website TMĐT trên WordPress thể hiện đủ luồng kinh doanh của sàn (tìm Provider, xem hồ sơ, thanh toán bằng kim cương, nạp kim cương, ví, khu Provider) và **quản lý được toàn bộ nội dung trong trang admin** để giảng viên kiểm tra.
- **Phạm vi:** trang công khai làm đầy đủ giao diện; màn hình nghiệp vụ (chat, ví, nạp, kênh Provider) làm giao diện với dữ liệu mẫu; cổng thanh toán VNPay/PayOS gắn ở giai đoạn cuối.
- **Đối tượng sử dụng:** game thủ Việt Nam **từ 18 tuổi**; Player, Coach, Editor; đội vận hành (admin).

### 1.5 Điểm nổi bật
- **3 dịch vụ trong 1 tài khoản, 1 ví:** chơi cùng → học lên rank → làm clip.
- **Provider nhận đủ số kim cương niêm yết**, nền tảng không cắt hoa hồng trên giờ thuê.
- **Coach được thẩm định** (minh chứng rank), không chơi hộ.
- **Editor theo mô hình kết nối** phí cố định, rõ ràng, không phải mặc cả trên web.
- **Chỉ người đã thuê và thanh toán mới được đánh giá**, hạn chế đánh giá ảo.

---

## Chương 2. Phân tích mô hình kinh doanh (8 thành phần)

### 2.1 Tuyên bố giá trị (Value Proposition)
| Nhóm | Nhu cầu / khó khăn | GGStudio giải quyết thế nào | Lợi ích cụ thể |
|---|---|---|---|
| Người thuê muốn chơi cùng | Khó tìm đồng đội hợp tính | Danh sách Player có ảnh, giá, phong cách, trạng thái online, đánh giá; lọc theo phong cách, đang online; sắp xếp theo đánh giá, lượt thuê | Chọn nhanh, biết trước giá, thấy đánh giá thật |
| Người thuê muốn lên rank | Không biết Coach nào giỏi thật | Hồ sơ Coach có minh chứng rank, được Admin thẩm định; chọn game và hình thức học | Học đúng người, đúng game; không vi phạm điều khoản (không chơi hộ) |
| Game thủ, streamer cần clip | Không có thời gian dựng | Trang Dịch vụ Editor xem portfolio, lọc theo phong cách; trả phí kết nối cố định để chat | Chọn Editor qua sản phẩm thật, chi phí kết nối biết trước |
| Provider | Thiếu nơi kiếm thu nhập an toàn | Hồ sơ công khai, nhận khách qua sàn, nhận đủ kim cương niêm yết, quy đổi ra tiền | Thu nhập minh bạch, có bằng chứng giao dịch, được bảo vệ khi tranh chấp |

**Khác giải pháp hiện có:** nhóm Facebook/Discord không có thanh toán trung gian, đánh giá hay xử lý tranh chấp; PlayerDuo tập trung chơi cùng, chưa có mảng Coach được thẩm định và mảng Editor rõ ràng (xem 2.4).

### 2.2 Mô hình doanh thu (Revenue Model)

**Đối chiếu 5 mô hình doanh thu đã học:**
| Mô hình | GGStudio | Ghi chú |
|---|---|---|
| 1. Bán hàng sỉ và lẻ (Sales) | **Phụ**: phí đăng ký Provider | Bán dịch vụ thẩm định hồ sơ và ký hợp đồng cho người muốn làm Provider; thu một lần, hoàn lại nếu Admin từ chối |
| 2. Liên kết (Affiliate) | Không dùng | Chương trình KOL/streamer (dự kiến) là chi phí tiếp thị, không phải nguồn thu |
| 3. Quảng cáo (Advertising) | **[Dự kiến]** | Vị trí nổi bật / đẩy hồ sơ (Boost) cho Provider, banner hãng phụ kiện gaming |
| 4. Phí định kỳ (Subscription) | **[Dự kiến]** | Gói VIP theo tháng cho người thuê hoặc Provider |
| 5. Phí giao dịch (Transaction Fee) | **CHÍNH** | Chênh lệch tỷ giá kim cương + phí kết nối Editor, phát sinh theo từng giao dịch |

**Vì sao chọn phí giao dịch làm mô hình chính:** sàn trung gian chỉ có giá trị khi có giao dịch; thu theo giao dịch thì nền tảng có lời khi người thuê và Provider cùng có lợi. Thay vì cắt % trên giờ thuê (Provider dễ thấy "bị trừ"), GGStudio thu qua chênh lệch tỷ giá khi tiền vào và tiền ra.

**Cách tiền được tạo ra (số trong admin, Giao diện → Tùy biến → GGStudio):**
| Nguồn thu | Cách thu | Con số hiện tại |
|---|---|---|
| Chênh lệch tỷ giá nạp – rút (chính) | Người thuê nạp tiền thật đổi ra kim cương; Provider đổi kim cương ra tiền thật theo tỷ giá thấp hơn | Nạp: 260–274đ/kim cương tùy gói (gói lớn rẻ hơn). Rút: 230đ/kim cương. Nền tảng giữ 30–44đ mỗi kim cương, tức khoảng **11,5–16,1%** giá trị nạp |
| Phí kết nối Editor (chính) | Mỗi lần mở chat 1 giờ với Editor, kim cương thuộc về nền tảng | 300 kim cương/lần (≈ 80.000đ) |
| Phí đăng ký Provider (phụ) | Thu một lần khi nộp đơn; hoàn lại nếu bị từ chối | Player 50.000đ · Coach 100.000đ · Editor 50.000đ |
| Quảng cáo, gói VIP | **[Dự kiến]** | Chưa có |

- **Ai trả tiền:** người thuê là người trả tiền chính (nạp kim cương); Provider trả phí đăng ký một lần.
- **Thu trực tiếp hay qua trung gian:** nền tảng thu trực tiếp qua cổng thanh toán (VNPay/PayOS **[Dự kiến]**), không qua bên thứ ba bán hộ.

### 2.3 Cơ hội thị trường (Market Opportunity)
- **Lĩnh vực:** dịch vụ giải trí số cho cộng đồng game; **thị trường:** Việt Nam (giao diện tiếng Việt, giá VNĐ).
- **Quy mô:** Việt Nam có **hơn 55 triệu người chơi game năm 2024, khoảng 54,4% dân số** (Niko Partners). Doanh thu ngành game Việt Nam năm 2025 được dự kiến **vượt 430 triệu USD, tăng 36,4%** (VietnamNews). Nguồn ở Phụ lục A.
- **Khách hàng mục tiêu:** game thủ 18 tuổi trở lên chơi LMHT, Valorant, Liên Quân, Đấu Trường Chân Lý, CS2, Delta Force…; streamer nhỏ cần clip; người chơi giỏi muốn có thu nhập.
- **Nhu cầu chưa được đáp ứng tốt:** thuê Coach và thuê Editor ở Việt Nam chưa có website nổi bật; phần lớn diễn ra trong nhóm Facebook, Discord, không có thanh toán trung gian.
- **Yếu tố hỗ trợ:** người chơi quen thanh toán QR/ví điện tử; PlayerDuo đã tạo thói quen "thuê người chơi cùng".
- **Yếu tố cản trở:** bài toán gà và trứng (thiếu Provider hoặc thiếu khách), rủi ro giao dịch ngoài sàn, pháp lý về dữ liệu cá nhân và độ tuổi.
- **Kênh khách hàng tìm dịch vụ:** Facebook (fanpage, group), TikTok/YouTube (clip game), Discord, Google Search. Bằng chứng: trang chủ PlayerDuo gắn mã theo dõi Facebook Pixel và Google Tag, footer dẫn tới Fanpage, TikTok, nhóm Facebook, YouTube, Discord (xem ngày 19/11/2026).

### 2.4 Đối thủ cạnh tranh (Competitive Environment)
| Tiêu chí | **GGStudio** | **PlayerDuo** (trực tiếp) | Nhóm Facebook / Discord (gián tiếp) |
|---|---|---|---|
| Dịch vụ | Player, Coach có thẩm định, Editor | Thuê người chơi cùng (Player/SPlayer), chia theo game | Đăng bài tìm người chơi, coach, editor tự phát |
| Khách hàng | Game thủ 18+ | Game thủ; Player từ 16 tuổi (dưới 16 cần người giám hộ) | Mọi người, không kiểm soát |
| Giá | Provider tự đặt (mẫu: Player 80–210, Coach 250–500 kim cương/giờ); Editor 300 kim cương/lần | Giá theo kim cương; thẻ Player nổi bật trên trang chủ ghi 300–469 kim cương | Tự thỏa thuận, không minh bạch |
| Thanh toán | Ví kim cương; nạp QR / ATM / thẻ (giao diện có, cổng **[Dự kiến]**) | Kim cương; nạp QR, thẻ ATM nội địa, thẻ tín dụng | Chuyển khoản trực tiếp, rủi ro lừa đảo |
| Phí nền tảng | Chênh lệch tỷ giá + phí kết nối Editor; công khai trong admin | Điều khoản không công bố mức hoa hồng; Player phải tuân theo quy tắc giá của BTG | Không có |
| Ưu điểm | 3 dịch vụ một ví; Coach thẩm định; Editor phí cố định; chỉ người đã thuê được đánh giá | Thương hiệu lâu năm, cộng đồng lớn (Player nổi bật có 337 đến 1,4 nghìn đánh giá); có app | Miễn phí, đông người |
| Hạn chế | Mới, chưa có người dùng; thanh toán, chat thật chưa làm | Tập trung chơi cùng, chưa thấy mục Coach có thẩm định hay dịch vụ dựng video trên trang chủ | Không bảo vệ người mua, không đánh giá, không xử lý tranh chấp |

- PlayerDuo do **Công ty TNHH Phát triển Công nghệ BTG** vận hành (ĐKKD 0318556286, cấp 09/07/2024). Nguồn: chân trang và các trang chính sách của playerduo.net, xem ngày 19/11/2026.
- **Coach và Editor:** thị trường Việt Nam hạn chế, chưa có website nổi bật cho 2 mảng này; giải pháp thay thế là Facebook, Discord, hoặc sàn freelancer quốc tế (Fiverr, tiếng Anh, trả USD). Đây là khoảng trống GGStudio nhắm vào.
- **Vị trí của GGStudio:** không đối đầu trực diện với PlayerDuo ở mảng chơi cùng; cạnh tranh bằng hệ sinh thái 3 dịch vụ và độ tin cậy.

### 2.5 Lợi thế cạnh tranh (Competitive Advantage)
| Lợi thế | Lợi ích thực tế cho khách |
|---|---|
| 3 dịch vụ trong 1 tài khoản, 1 ví | Không phải nạp tiền nhiều nơi; người chơi cùng hôm nay có thể học Coach, thuê Editor ngày mai |
| Coach được thẩm định minh chứng rank | Tránh mất tiền cho "coach" không có trình độ |
| Editor trả phí kết nối cố định, xem portfolio trước | Biết trước chi phí, chọn theo sản phẩm thật |
| Provider nhận đủ kim cương niêm yết | Giá người thuê thấy là số Provider nhận, thu hút Provider giỏi |
| Đặt và trả tiền trong popup trên web, không qua chat | Ghi nhận giao dịch rõ ràng, dễ đối chiếu khi khiếu nại |
| Chỉ người đã thuê, đã trả tiền mới được đánh giá | Đánh giá đáng tin hơn |
| Tìm và lọc: phong cách, online, sắp xếp (Player); game (Coach, Editor) | Tìm đúng người nhanh |
| Bảng xếp hạng Player/Coach/Editor, danh sách theo dõi | Dễ tìm lại người đã thích, khuyến khích Provider làm tốt |

**Duy trì lợi thế:** tuyển Provider chất lượng trước (giảm phí đăng ký giai đoạn đầu), giữ quy trình thẩm định Coach, xây cộng đồng Editor có portfolio, chống giao dịch ngoài sàn.

### 2.6 Chiến lược tiếp thị (Market Strategy)
- **Kênh:** Facebook (fanpage, nhóm game, quảng cáo nhắm game thủ 18+), TikTok và YouTube (clip highlight, đúng thế mạnh của Editor), Google Search (SEO: trang theo dịch vụ và theo game, blog cẩm nang), Discord (cộng đồng), hợp tác streamer/KOL nhỏ.
- **Thu hút khách đầu tiên:** tuyển Provider trước (miễn/giảm phí đăng ký giai đoạn đầu), tập trung 1–2 game; gói nạp có nhãn **Bonus** (20.000đ, 100.000đ, 500.000đ) **[Đã làm, trong bảng gói nạp]**; voucher giới thiệu bạn bè **[Dự kiến]**.
- **Giữ chân:** danh sách theo dõi Provider, bảng xếp hạng tháng, đánh giá **[Đã làm, giao diện]**; bán chéo 3 dịch vụ; chăm sóc qua trang Trung tâm hỗ trợ **[Đã làm]**; gói VIP **[Dự kiến]**.
- **Đo hiệu quả (KPI):** lượt truy cập, số đăng ký mới, tỷ lệ kích hoạt (đơn đầu tiên trong 7 ngày), số đơn/tháng, tỷ lệ chat chốt thành đơn, tỷ lệ quay lại sau 30 ngày, CAC (chi phí thu hút một khách), tỷ lệ tranh chấp (< 3%).

### 2.7 Cấu trúc tổ chức (Organizational Development)
| Bộ phận | Việc chính |
|---|---|
| Quản trị hệ thống | Website, máy chủ, bảo mật, sao lưu, cổng thanh toán |
| Vận hành và kiểm duyệt (Moderator) | Duyệt đơn Provider, thẩm định minh chứng Coach, kiểm duyệt hồ sơ, ảnh, link portfolio, xử lý báo cáo vi phạm |
| Chăm sóc khách hàng | Trả lời hỗ trợ, tiếp nhận khiếu nại (trong 48 giờ sau đơn), xử lý trong 72 giờ |
| Tài chính và đối soát | Đối soát nạp tiền với cổng thanh toán, duyệt yêu cầu rút tiền của Provider (1–3 ngày làm việc), sổ sách |
| Marketing và cộng đồng | Fanpage, TikTok, quảng cáo, KOL, nội dung SEO |
| Đối tác: Player, Coach, Editor | Không phải nhân viên; ký hợp đồng cộng tác với nền tảng, tự đặt giá, tự nhận khách |

**Phối hợp khi có đơn:** người thuê chat với Provider → bấm Thuê/Đặt lịch → popup trừ kim cương → Provider thực hiện → người thuê đánh giá. Có vấn đề: chăm sóc khách hàng nhận khiếu nại → Moderator xem log chat, bằng chứng → quyết định hoàn kim cương toàn phần/một phần hoặc giữ nguyên → tài chính điều chỉnh ví.

### 2.8 Đội ngũ quản lý (Management Team)
- **Nhóm sáng lập 5 người:** Trần Công Anh, Phạm Chí Bình, Nguyễn Thịnh Khang, Hà Tấn Minh, Nguyễn Minh Thái Bảo. Nhóm cùng quản lý dự án và chia việc theo các bộ phận ở mục 2.7.
- **Ra quyết định:** giá gói nạp, tỷ giá rút, phí đăng ký, phí kết nối Editor, chính sách hoàn tiền do cả nhóm biểu quyết; thay đổi được áp dụng ngay trong admin (Tùy biến).
- **Tranh chấp, khiếu nại:** Moderator xử lý theo quy trình; trường hợp lớn (khóa tài khoản, hoàn tiền lớn) do nhóm quản lý quyết định cuối cùng.
- **Kế hoạch phát triển:** xem Chương 5.

---

## Chương 3. Phân tích hoạt động thương mại điện tử

### 3.1 Khách hàng sử dụng và khách hàng trả tiền
| Nhóm | Dùng website để | Trả tiền gì | Tần suất |
|---|---|---|---|
| Người thuê | Tìm, thuê Player/Coach, kết nối Editor | Nạp kim cương (nguồn thu chính) | Thường xuyên (giải trí hằng tuần) hoặc theo nhu cầu (học Coach, làm clip) |
| Provider | Nhận khách, kiếm thu nhập | Phí đăng ký một lần | Thường xuyên |
| Khách chưa đăng nhập | Xem danh sách, hồ sơ, bảng xếp hạng | Không | — |

Người dùng và người trả tiền không trùng nhau hoàn toàn: Provider dùng nền tảng để **nhận** tiền, người thuê là người **trả** tiền.

### 3.2 Cách định giá
- **Kim cương:** bảng gói nạp do Admin cấu hình; gói càng lớn đơn giá càng rẻ.

| Gói (VNĐ) | Kim cương | Đơn giá (đ/kim cương) |
|---|---|---|
| 20.000 (Bonus) | 73 | 274 |
| 50.000 | 185 | 270 |
| 100.000 (Bonus) | 375 | 267 |
| 500.000 (Bonus) | 1.910 | 262 |
| 1.000.000 | 3.830 | 261 |
| 2.000.000 trở lên | … | 260 |

  Bảng có 13 gói từ 20.000đ đến 100.000.000đ, tham khảo trang nạp của PlayerDuo khi lập spec (11/11/2026). Gói **2.000đ = 7 kim cương** là gói thử cổng thanh toán, sẽ xoá khi chạy thật.
- **Giờ thuê Player/Coach:** Provider tự đặt giá kim cương/giờ theo trình độ, độ nổi tiếng. Dữ liệu mẫu: Player 80–210 (trung vị 140), Coach 250–500 (trung vị 400) kim cương/giờ. Coach đắt hơn vì yêu cầu trình độ cao và được thẩm định.
- **Editor:** phí kết nối cố định 300 kim cương/lần do nền tảng đặt; phí dựng hai bên tự thỏa thuận ngoài web.
- **Yếu tố ảnh hưởng giá:** loại dịch vụ, rank và kinh nghiệm, đánh giá, nhu cầu theo game, giờ cao điểm.
- **Ưu đãi:** gói nạp Bonus **[Đã làm]**; mã giảm giá, voucher giới thiệu **[Dự kiến]**.

### 3.3 Quy trình đặt dịch vụ
**Player / Coach:**
1. Khách tìm thấy website (Facebook, TikTok, Google…).
2. Vào Thuê Player / Thuê Coach, lọc và xem hồ sơ (ảnh, giá, đánh giá; Coach có minh chứng rank).
3. Nhắn tin cho Provider để chốt giờ chơi, yêu cầu.
4. Bấm **Thuê** (Player) hoặc **Đặt lịch** (Coach) → popup chọn số giờ (Coach chọn thêm game và hình thức) → **Thanh toán**.
5. Hệ thống trừ kim cương = đơn giá × số giờ, nền tảng tạm giữ, chuyển cho Provider khi đơn hoàn thành và hết hạn khiếu nại 48 giờ. **← doanh thu chưa phát sinh ở bước này; nền tảng thu khi khách nạp và khi Provider rút**
6. Hai bên chơi / học.
7. Hệ thống ghi nhận đơn trong Đơn của tôi và lịch sử ví.
8. Khách đánh giá; có vấn đề thì khiếu nại trong 48 giờ.

**Editor:**
1. Vào Dịch vụ Editor, lọc theo phong cách, xem portfolio.
2. Bấm **Kết nối · 300 kim cương** → popup → thanh toán. **← doanh thu phát sinh: 300 kim cương thuộc nền tảng**
3. Khung chat với Editor mở khóa trong 1 giờ; thoát ra vào lại không mất phí.
4. Hai bên bàn yêu cầu, gửi footage và sản phẩm bên ngoài web; người đã trả phí được đánh giá Editor.

### 3.4 Dòng tiền giữa khách hàng, nền tảng và Provider (ví dụ)
| Bước | Tiền | Ai nhận |
|---|---|---|
| Khách nạp gói 100.000đ | Nhận 375 kim cương (≈ 266,7đ/kim cương) | 100.000đ vào tài khoản nền tảng (qua cổng thanh toán) |
| Khách thuê Player 140 kim cương/giờ × 2 giờ | 280 kim cương (≈ 74.700đ giá trị nạp) | Player nhận đủ 280 kim cương |
| Player rút 280 kim cương | 280 × 230đ = **64.400đ** | Player |
| Chênh lệch | ≈ 74.700 − 64.400 = **≈ 10.300đ (≈ 13,8% giá trị đã dùng)** | **Nền tảng** |
| Khách kết nối 1 Editor | 300 kim cương ≈ **80.000đ** | **Nền tảng** (100%) |
| Người muốn làm Coach nộp đơn | **100.000đ** (hoàn nếu bị từ chối) | **Nền tảng** |

Doanh thu ghi nhận khi kim cương được tiêu và đổi ra tiền; kim cương khách chưa dùng vẫn là số dư của khách.

### 3.5 Hình thức thanh toán
- **Nạp kim cương:** trang Nạp kim cương có ô ID tài khoản nhận, chọn gói, chọn phương thức **QR (VietQR), thẻ ATM nội địa, thẻ Visa/Mastercard**, khung Chi tiết đơn hàng, ô đồng ý Thỏa thuận nạp mở khóa nút "Thanh toán ngay", cảnh báo 18+ và chống lừa đảo **[Đã làm, giao diện]**. Kết nối cổng **VNPay / PayOS ở chế độ thử nghiệm [Dự kiến, giai đoạn tiếp theo]**.
- **Thanh toán dịch vụ:** bằng kim cương trong popup Thuê / Đặt lịch / Kết nối **[Đã làm, minh họa: không trừ kim cương thật]**.

### 3.6 Xử lý và xác nhận giao dịch
- **[Dự kiến, đã thiết kế]** Luồng nạp thật: gửi form có nonce → máy chủ kiểm tra gói, ID, đăng nhập (tra số kim cương theo bảng gói, không tin số gửi lên) → tạo đơn nạp → chuyển sang cổng → cổng gọi lại (IPN) → **kiểm tra chữ ký** → cộng kim cương **đúng một lần** (chống gọi lặp) → hiện kết quả.
- **Thanh toán thất bại:** cổng trả về thất bại hoặc người dùng hủy → không cộng kim cương, hiện thông báo, cho thử lại.
- **Hủy đơn, hoàn tiền (chính sách đề xuất):** Player/Coach: khách hủy trước giờ hẹn từ 2 giờ trở lên hoàn 100%, dưới 2 giờ hoàn 50%; Provider hủy hoàn 100% cho khách. Phí kết nối Editor không hoàn, trừ khi Editor không phản hồi.
- **Khiếu nại:** mở trong 48 giờ sau đơn, kèm ảnh chụp, log chat; Moderator xử lý trong 72 giờ.

---

## Chương 4. Thiết kế, xây dựng và triển khai website

### 4.1 Công nghệ
| Lớp | Công nghệ |
|---|---|
| Nền tảng | WordPress 6.9, chạy local bằng Laragon (PHP 8.3, MySQL) |
| Theme | Woodmart 8.2.7 (theme cha) + **Woodmart Child** (nhóm tự code toàn bộ giao diện) |
| Giao diện | PHP template, HTML, CSS (màu gom trong biến `:root`), JavaScript thuần; font Be Vietnam Pro |
| Quản trị | wp-admin: Trang (trình soạn thảo khối), Provider, Dịch vụ, Game, Menu, Tùy biến |
| Thanh toán | Plugin VNPay/PayOS **[Dự kiến]** |
| Mã nguồn | Git, GitHub (repo riêng tư) |

**Nguyên tắc:** không sửa lõi WordPress, theme cha, code plugin; không dùng page builder; chỉ dùng plugin cho thanh toán. Template chỉ lo hiển thị, **nội dung nằm trong admin**.

### 4.2 Giao diện và cấu trúc website **[Đã làm]**
- **20 Trang**, **28 khối GGStudio** (khối Gutenberg tự viết), **62 hồ sơ Provider mẫu** (40 Player, 13 Coach, 9 Editor), **9 game** chia nhóm Game PC / Game Mobile.
- **Trang công khai:** Trang chủ (cột game, banner, dòng "vừa thuê", Đang online, Nổi bật, Mới tham gia, Được thuê nhiều), Thuê Player, Thuê Coach, Dịch vụ Editor, hồ sơ Provider, Bảng xếp hạng, Điều khoản, Chính sách bảo mật, Quy tắc cộng đồng, Trung tâm hỗ trợ, tìm kiếm, trang 404.
- **Khu người thuê:** Đăng nhập, Đăng ký, Tin nhắn, Nạp kim cương, Ví kim cương, Lịch sử ví, Đơn của tôi, Danh sách theo dõi, Thông tin cá nhân.
- **Khu Provider:** Trở thành Provider (form đăng ký 5 bước), Kênh Provider (tổng quan thu nhập).
- **Responsive:** kiểm tra ở 375px và 1440px, không tràn ngang, console không lỗi.

### 4.3 Chức năng chính cho khách hàng **[Đã làm, giao diện + dữ liệu mẫu]**
- Danh sách có lọc, sắp xếp; hồ sơ có khung ảnh, đánh giá, minh chứng rank (Coach), portfolio 5 sản phẩm + Xem tất cả (Editor), khung đặt đơn dính.
- Popup thanh toán dùng chung cho Thuê / Đặt lịch / Kết nối; Editor mở khóa chat sau khi trả phí.
- Nạp kim cương (chọn gói, phương thức, chi tiết đơn, đồng ý điều khoản), ví, lịch sử giao dịch, đơn hàng theo trạng thái, theo dõi Provider.

### 4.4 Chức năng quản trị **[Đã làm]**
| Nội dung | Sửa ở đâu trong wp-admin |
|---|---|
| Bố cục và chữ từng trang | **Trang** → mở trang → các khối GGStudio (sửa chữ trực tiếp trên bản xem trước, sắp xếp, thêm/bớt; mỗi trang có mẫu khối để dựng lại khi lỡ xoá) |
| Player, Coach, Editor | **Provider** (loại nội dung riêng): ảnh từ Thư viện, giá, rank, phong cách, trạng thái online |
| Phân loại | **Dịch vụ** (Player, Coach, Editor), **Game** (nhóm PC/Mobile, icon) |
| Menu header, footer, tài khoản | Giao diện → **Menu** (4 menu) |
| Thương hiệu, bảng gói nạp, phí đăng ký, tỷ giá rút, phí kết nối Editor | Giao diện → **Tùy biến** → GGStudio |

Không thêm nút hay trang cài đặt lạ vào admin; chỉ dùng chỗ WordPress vốn có. Có tài liệu hướng dẫn sửa nội dung cho giảng viên (`docs/misc/huong_dan_sua_noi_dung_admin.md`).

### 4.5 Hình ảnh minh họa
Ảnh chụp ở thư mục `_bao_cao/anh/` (xem kế hoạch dựng PPT): trang chủ, Thuê Player, hồ sơ Coach, popup thanh toán, Nạp kim cương, trình soạn thảo khối trong admin, danh sách Provider trong admin.

---

## Chương 5. Đánh giá và kết luận

### 5.1 Kết quả đạt được
| Đã làm | Dự kiến / chưa làm |
|---|---|
| 20 trang giao diện hoàn chỉnh, responsive | Cổng thanh toán VNPay/PayOS cho nạp kim cương (giai đoạn tiếp theo) |
| 28 khối GGStudio, toàn bộ nội dung sửa được trong admin | Ví và sổ cái kim cương thật, trừ kim cương thật, rút tiền thật |
| Provider, Dịch vụ, Game quản lý trong admin; 62 hồ sơ mẫu | Chat thời gian thực, thông báo |
| Popup thanh toán Thuê / Đặt lịch / Kết nối (minh họa) | Đăng nhập thật (OTP, Google), KYC, hợp đồng điện tử |
| Trang nạp kim cương có đủ form để gắn cổng | Khiếu nại, tranh chấp vận hành thật |
| Bảng gói nạp, phí, tỷ giá cấu hình trong Tùy biến | Quảng cáo / Boost, gói VIP, affiliate KOL |

### 5.2 Hạn chế
- Các màn nghiệp vụ mới là giao diện với dữ liệu mẫu; chưa có giao dịch tiền thật.
- Chưa khảo sát người dùng thật; số liệu thị trường lấy từ báo cáo bên ngoài.
- 6 ảnh nhân vật minh họa Provider là tranh game thương mại, chỉ dùng cho đồ án chạy local.
- Chưa có dark mode (spec có yêu cầu; màu đã viết bằng biến nên thêm được).

### 5.3 Định hướng phát triển
1. Gắn VNPay/PayOS sandbox cho nạp kim cương, lưu số dư và đơn nạp, kiểm tra chữ ký, cộng một lần.
2. Ví, sổ cái, trừ kim cương thật trong popup; rút tiền cho Provider.
3. Chat thời gian thực, thông báo; lọc tin nhắn chống giao dịch ngoài sàn.
4. KYC, hợp đồng điện tử, xác minh rank.
5. Boost hồ sơ, gói VIP, voucher giới thiệu, PWA/app.

### 5.4 Kết luận (5 câu hỏi cốt lõi)
1. **Kinh doanh gì?** Sàn trung gian dịch vụ game: thuê Player, thuê Coach, kết nối Editor.
2. **Bán cho ai?** Game thủ Việt Nam từ 18 tuổi; phía cung là Player, Coach, Editor.
3. **Kiếm tiền thế nào?** Phí giao dịch (chênh lệch tỷ giá kim cương nạp/rút, phí kết nối Editor) là chính; phí đăng ký Provider là phụ; quảng cáo và VIP là dự kiến.
4. **Vì sao khách chọn?** 3 dịch vụ một ví, Coach thẩm định, Editor phí cố định, Provider nhận đủ, đánh giá thật.
5. **Hoạt động và phát triển ra sao?** Website WordPress quản lý được trong admin; bước tiếp theo là cổng thanh toán, ví và chat thật.

---

## Phụ lục A. Nguồn số liệu (ngày xem: 19/11/2026)
| Thông tin | Nguồn |
|---|---|
| Hơn 55 triệu người chơi game năm 2024, ≈ 54,4% dân số | Niko Partners, "Vietnam GameVerse 2025 & the Vibrant Health of the Country's Video Games Industry": https://nikopartners.com/?p=12762 |
| Doanh thu ngành game Việt Nam 2025 dự kiến vượt 430 triệu USD, tăng 36,4% | VietnamNews, "Gaming industry eyes over $430 million revenue this year": https://vietnamnews.vn/economy/1720441/gaming-industry-eyes-over-430-million-revenue-this-year.html |
| PlayerDuo: đơn vị vận hành BTG, ĐKKD 0318556286 (09/07/2024), phương thức nạp QR / ATM / thẻ tín dụng, kim cương | https://playerduo.net/protocol/detail?type=payment_methods_agreement |
| PlayerDuo: SPlayer từ 16 tuổi, phải tuân theo quy tắc giá của BTG, cấm giao dịch ngoài nền tảng | https://playerduo.net/protocol/detail?type=company_agreement |
| PlayerDuo: giá thẻ Player nổi bật 300–469 kim cương, số đánh giá 337 đến 1,4 nghìn; danh mục game; mã Facebook Pixel, Google Tag; kênh Fanpage, TikTok, nhóm Facebook, YouTube, Discord | Trang chủ https://playerduo.net/ |
| Bảng gói nạp tham khảo PlayerDuo | Ghi trong spec ngày 11/11/2026 (`docs/spec/nen_tang_thue_game_spec_20261111.md` mục 4.5) |

> Hai số liệu thị trường (Niko Partners, VietnamNews) lấy qua công cụ tìm kiếm; nhóm nên mở link kiểm tra lại trước khi nộp. Điều khoản PlayerDuo không công bố mức hoa hồng, nên báo cáo không nêu con số này.

---

## Phụ lục B. Đáp án ngắn 27 câu vấn đáp (30–60 giây mỗi câu)

### 1. Sản phẩm và tuyên bố giá trị
**1.1 Website của em bán sản phẩm hay cung cấp dịch vụ gì?**
GGStudio không tự bán dịch vụ mà là sàn trung gian. Trên sàn có 3 dịch vụ: thuê Player chơi cùng theo giờ, thuê Coach huấn luyện theo giờ, và kết nối với Editor dựng highlight. Người thuê dùng chung một tài khoản, một ví kim cương cho cả ba.

**1.2 Ý tưởng của website xuất phát từ đâu?**
Từ chính nhu cầu của người chơi trong nhóm: muốn có đồng đội vui vẻ, muốn lên rank nhưng không biết tìm Coach nào uy tín, có clip hay nhưng không biết dựng. Những giao dịch này hiện diễn ra trong nhóm Facebook, Discord, không có ai đứng giữa bảo đảm. PlayerDuo đã chứng minh người Việt sẵn sàng trả tiền thuê người chơi cùng; nhóm mở rộng thêm Coach và Editor.

**1.3 Website có những điểm gì nổi bật hoặc độc đáo?**
Ba dịch vụ trong một ví; Coach phải có minh chứng rank và được Admin thẩm định; Editor trả phí kết nối cố định 300 kim cương để mở chat 1 giờ; Provider nhận đủ số kim cương niêm yết; chỉ người đã thuê và trả tiền mới được đánh giá.

**1.4 Website giải quyết nhu cầu nào của khách hàng?**
Người thuê tìm được đúng người nhanh, biết trước giá, có đánh giá thật và có nơi khiếu nại. Provider có nơi kiếm thu nhập an toàn, có hồ sơ công khai và bằng chứng giao dịch khi tranh chấp.

**1.5 Tại sao khách hàng nên lựa chọn website của em?**
So với nhóm Facebook: có thanh toán qua sàn, đánh giá, xử lý khiếu nại. So với PlayerDuo: ngoài chơi cùng còn có Coach được thẩm định và Editor, dùng chung một ví, không phải nạp tiền nhiều nơi.

### 2. Mô hình doanh thu và định giá
**2.1 Website kiếm tiền bằng cách nào?**
Chủ yếu bằng phí giao dịch theo hai cách: chênh lệch tỷ giá kim cương (khách nạp 260–274đ một kim cương, Provider rút 230đ) và phí kết nối Editor 300 kim cương mỗi lần. Ngoài ra thu phí đăng ký một lần khi ai đó muốn làm Provider.

**2.2 Doanh thu của website đến từ đâu?**
Từ tiền người thuê nạp vào ví. Phần nền tảng giữ lại là chênh lệch khi Provider đổi kim cương ra tiền (khoảng 11,5–16% giá trị), cộng toàn bộ phí kết nối Editor. Nguồn phụ là phí đăng ký Provider: Player 50.000đ, Coach 100.000đ, Editor 50.000đ, hoàn lại nếu bị từ chối.

**2.3 Ai là người sử dụng và ai là người trả tiền?**
Người dùng có hai phía: người thuê và Provider. Người trả tiền chính là người thuê, họ nạp kim cương để thuê. Provider dùng sàn để nhận tiền, chỉ trả phí đăng ký một lần. Khách chưa đăng nhập vẫn xem được danh sách và hồ sơ nhưng không trả gì.

**2.4 Website sử dụng mô hình doanh thu nào trong 5 mô hình đã học?**
Mô hình chính là phí giao dịch: nền tảng thu theo mỗi giao dịch đi qua sàn. Phụ là bán dịch vụ thẩm định và ký hợp đồng cho Provider qua phí đăng ký. Quảng cáo (Boost hồ sơ) và phí định kỳ (gói VIP) là hướng mở rộng, chưa làm. Mô hình liên kết không dùng.

**2.5 Em định giá sản phẩm/dịch vụ dựa trên yếu tố nào?**
Giá kim cương theo gói: gói càng lớn đơn giá càng rẻ để khuyến khích nạp nhiều, tham khảo mặt bằng của PlayerDuo. Giờ thuê do Provider tự đặt theo trình độ và độ nổi tiếng; dữ liệu mẫu Player 80–210, Coach 250–500 kim cương/giờ, Coach cao hơn vì yêu cầu trình độ. Phí kết nối Editor do nền tảng đặt cố định. Tất cả chỉnh được trong admin.

**2.6 Nếu website có nhiều người cung cấp, nền tảng thu tiền bằng cách nào?**
Mọi giao dịch đều trả bằng kim cương mua từ nền tảng. Provider nhận đủ kim cương, nhưng khi đổi ra tiền thì theo tỷ giá rút thấp hơn tỷ giá nạp; phần chênh lệch là doanh thu. Ví dụ khách nạp 100.000đ được 375 kim cương, thuê Player 2 giờ hết 280 kim cương; Player rút được 64.400đ, nền tảng giữ khoảng 10.300đ.

### 3. Thị trường và đối thủ cạnh tranh
**3.1 Thị trường mục tiêu của dự án là gì?**
Thị trường Việt Nam, lĩnh vực dịch vụ giải trí cho cộng đồng game. Khách hàng là game thủ từ 18 tuổi chơi LMHT, Valorant, Liên Quân, Đấu Trường Chân Lý, CS2…; phía cung là người chơi giỏi, Coach, Editor. Theo Niko Partners, Việt Nam có hơn 55 triệu người chơi năm 2024.

**3.2 Em tìm hiểu nhu cầu khách hàng bằng cách nào?**
Nhóm khảo sát trang công khai của PlayerDuo (giá, cách nạp, điều khoản), đọc báo cáo thị trường (Niko Partners, VietnamNews) và quan sát nhóm Facebook, Discord nơi người chơi đang tự tìm đồng đội, coach, editor. Nhóm chưa làm khảo sát người dùng quy mô lớn; bước tiếp theo là khảo sát bằng biểu mẫu trong các nhóm game.

**3.3 Đối thủ cạnh tranh trực tiếp là những website nào?**
Mảng thuê Player: PlayerDuo, do công ty BTG vận hành, có web và app, cộng đồng lớn. Mảng Coach và Editor: ở Việt Nam chưa có website nổi bật; đối thủ gián tiếp là nhóm Facebook, Discord và các sàn freelancer quốc tế như Fiverr.

**3.4 Giá và tính năng của em khác đối thủ như thế nào?**
Giá đều tính bằng kim cương; bảng gói nạp tương đương mặt bằng PlayerDuo. Khác biệt: GGStudio công khai cách thu tiền (chênh lệch tỷ giá, phí kết nối) trong admin, còn điều khoản PlayerDuo không công bố mức hoa hồng; GGStudio có thêm Coach thẩm định, Editor phí cố định, và thanh toán qua popup trên web thay vì trong chat.

**3.5 Dự án có lợi thế cạnh tranh gì?**
Hệ sinh thái 3 dịch vụ một ví giúp giữ khách lâu hơn; độ tin cậy (Coach thẩm định, chỉ người đã thuê được đánh giá, khiếu nại có quy trình); Provider nhận đủ kim cương nên dễ thu hút người giỏi; khoảng trống Coach và Editor chưa ai làm tốt.

### 4. Tiếp thị và thu hút khách hàng
**4.1 Làm sao khách hàng biết đến website của em?**
Qua Facebook (fanpage, nhóm game), TikTok và YouTube (clip highlight do chính Editor làm), Google Search (trang theo game, bài cẩm nang), Discord, và hợp tác streamer nhỏ.

**4.2 Em dự định quảng cáo trên nền tảng nào?**
Facebook Ads nhắm game thủ 18+ theo sở thích game; Google Ads cho từ khóa như "thuê coach liên minh", "thuê người chơi cùng"; TikTok cho video ngắn. Ngân sách nhỏ, ưu tiên nội dung tự nhiên trước.

**4.3 Vì sao lựa chọn Facebook hoặc Google?**
Facebook là nơi cộng đồng game Việt đang tụ tập và đang tự giao dịch, quảng cáo nhắm được độ tuổi và sở thích. Google bắt đúng người đang chủ động tìm dịch vụ. Đối thủ PlayerDuo cũng gắn Facebook Pixel và Google Tag trên trang chủ, cho thấy đây là kênh hiệu quả trong ngành.

**4.4 Làm cách nào để thu hút khách hàng mới?**
Tuyển Provider chất lượng trước, miễn hoặc giảm phí đăng ký giai đoạn đầu; tập trung 1–2 game; gói nạp có Bonus; voucher giới thiệu bạn bè cho cả hai bên (dự kiến); clip highlight làm nội dung lan truyền.

**4.5 Làm cách nào để khách hàng quay lại sử dụng website?**
Danh sách theo dõi Provider yêu thích, bảng xếp hạng tháng, đánh giá; bán chéo dịch vụ (chơi cùng xong học Coach, rồi làm clip); chăm sóc khiếu nại nhanh; gói VIP và ưu đãi định kỳ (dự kiến).

### 5. Vận hành và chức năng website
**5.1 Khách hàng thực hiện mua hàng hoặc đặt dịch vụ như thế nào?**
Player/Coach: xem danh sách, mở hồ sơ, nhắn tin chốt giờ, bấm Thuê hoặc Đặt lịch, chọn số giờ trong popup (Coach chọn thêm game, hình thức), thanh toán bằng kim cương. Editor: xem portfolio, bấm Kết nối, trả 300 kim cương, chat mở trong 1 giờ.

**5.2 Website có những chức năng thương mại điện tử nào?**
Danh mục dịch vụ có lọc, sắp xếp, tìm kiếm; hồ sơ chi tiết có ảnh, giá, đánh giá; đặt và thanh toán bằng popup; nạp kim cương theo gói; ví và lịch sử giao dịch; đơn hàng theo trạng thái; theo dõi; bảng xếp hạng; trang hỗ trợ và chính sách. Hiện là giao diện với dữ liệu mẫu, chưa trừ tiền thật.

**5.3 Quy trình thanh toán và xác nhận đơn hàng hoạt động thế nào?**
Nạp: chọn gói và phương thức (QR, ATM, thẻ quốc tế), đồng ý điều khoản, chuyển sang cổng VNPay/PayOS; cổng gọi lại, hệ thống kiểm tra chữ ký rồi cộng kim cương đúng một lần. Thuê: popup trừ kim cương, nền tảng tạm giữ đến khi đơn xong rồi mới chuyển cho Provider, đơn hiện trong Đơn của tôi. Phần cổng thanh toán là giai đoạn tiếp theo; giao diện và luồng đã thiết kế xong.

**5.4 Ai là người quản lý và xử lý các đơn hàng?**
Đơn được hai bên tự xử lý qua sàn: người thuê trả, Provider thực hiện. Đội vận hành lo phần quanh đơn: kiểm duyệt Provider, chăm sóc khách hàng nhận khiếu nại, tài chính đối soát nạp và duyệt rút tiền. Nhóm 5 người chia nhau các vai trò này.

**5.5 Nếu xảy ra lỗi giao dịch hoặc khiếu nại thì giải quyết ra sao?**
Lỗi nạp: cổng báo thất bại thì không cộng kim cương, người dùng thử lại; đối soát hằng ngày với cổng. Khiếu nại đơn: mở trong 48 giờ, kèm ảnh chụp và log chat; Moderator xử lý trong 72 giờ, có thể hoàn toàn phần hoặc một phần kim cương (trừ lại từ ví Provider), cảnh cáo hoặc khóa tài khoản.

**5.6 Trong tương lai website có thể phát triển thêm tính năng nào?**
Gắn cổng thanh toán thật, ví và sổ cái, chat thời gian thực, KYC và hợp đồng điện tử, xác minh rank qua API của game, Boost hồ sơ, gói VIP, voucher giới thiệu, dark mode, ứng dụng PWA.

### Câu hỏi thêm có thể bị hỏi
- **Vì sao không thu hoa hồng trên giờ thuê?** Provider thấy mình nhận đủ số niêm yết nên dễ thu hút người giỏi; nền tảng vẫn thu khi tiền vào và ra (chênh lệch tỷ giá), tương đương 11,5–16%.
- **Vì sao dùng kim cương thay vì trả tiền trực tiếp?** Gom thanh toán về một ví, trả nhanh trong popup, giảm số lần qua cổng thanh toán (tiết kiệm phí cổng), và là nơi nền tảng thu chênh lệch.
- **Nếu Provider chủ động hẹn khách giao dịch ngoài sàn?** Cấm trong quy tắc cộng đồng và hợp đồng cộng tác; chat lọc thông tin liên lạc (dự kiến); bị phát hiện thì cảnh cáo, đóng băng ví, khóa tài khoản. Riêng Editor được trao đổi ngoài sàn sau khi đã trả phí kết nối.

---

## Phụ lục C. Dàn ý slide (29 slide, 45–60 phút)
> Dàn ý **bắt buộc** cho bộ PPT: đúng thứ tự, đúng số slide (được gộp/tách tối đa ±2 nếu bố cục cần, tổng vẫn 20–30). Nội dung chi tiết lấy từ các chương ở trên. Phụ lục B (vấn đáp) **không** đưa thành slide, chỉ dùng làm ý cho ghi chú người nói khi phù hợp. Mỗi slide có ghi chú người nói tiếng Việt 1,5–2 phút. Slide nào có phần dự kiến phải gắn nhãn **"Dự kiến"** khác màu với **"Đã làm"**.

| # | Chương | Tiêu đề slide | Ý chính | Ảnh / hình |
|---|---|---|---|---|
| 1 | Bìa | GGStudio: nền tảng thuê Player, Coach & Editor game | Tên môn; nhóm 5 người (đủ tên); ngày 19/11/2026 | Logo GGStudio |
| 2 | — | Nội dung trình bày | 5 chương | — |
| 3 | 1 | Vấn đề và ý tưởng | 4 vấn đề (mục 1.3) → ý tưởng sàn trung gian | Biểu tượng |
| 4 | 1 | GGStudio là gì | Sàn trung gian C2C; 3 dịch vụ (bảng 1.2); đối tượng 18+ | 3 thẻ dịch vụ theo màu (Player tím, Coach xanh ngọc, Editor tím đậm) |
| 5 | 1 | Mục tiêu, phạm vi và điểm nổi bật | Mục tiêu đồ án; phạm vi (giao diện đầy đủ, nghiệp vụ dữ liệu mẫu, thanh toán sau); 5 điểm nổi bật (1.5) | — |
| 6 | 2 | 8 thành phần của mô hình kinh doanh | Sơ đồ 8 ô, mỗi ô 1 dòng tóm tắt | Sơ đồ |
| 7 | 2 | (1) Tuyên bố giá trị | Bảng 2.1 rút gọn: người thuê / Provider | — |
| 8 | 2 | (2) Mô hình doanh thu: đối chiếu 5 mô hình | Bảng 5 mô hình: Phí giao dịch = CHÍNH, Bán dịch vụ (phí đăng ký) = phụ, Quảng cáo và Phí định kỳ = dự kiến, Liên kết = không dùng; lý do chọn | Bảng có đánh dấu |
| 9 | 2 | (2) Mô hình doanh thu: tiền đến từ đâu | Nạp 260–274đ / rút 230đ → giữ 11,5–16,1%; phí kết nối Editor 300 kim cương; phí đăng ký 50k / 100k / 50k; người thuê là người trả chính | Sơ đồ nguồn thu |
| 10 | 2 | (3) Cơ hội thị trường | 55 triệu người chơi 2024 (Niko Partners); doanh thu 2025 > 430 triệu USD (VietnamNews); khoảng trống Coach/Editor; kênh khách hàng | Số lớn + ghi nguồn nhỏ ở chân slide |
| 11 | 2 | (4) Đối thủ cạnh tranh | Bảng GGStudio / PlayerDuo / Nhóm Facebook-Discord (mục 2.4); ghi nguồn "playerduo.net, xem 19/11/2026" | Bảng so sánh |
| 12 | 2 | (5) Lợi thế cạnh tranh | Bảng lợi thế → lợi ích thực tế (2.5) | — |
| 13 | 2 | (6) Chiến lược tiếp thị | Kênh; thu hút; giữ chân; KPI (2.6) | 4 cột |
| 14 | 2 | (7) Cấu trúc tổ chức | 5 bộ phận + đối tác Provider; quy trình phối hợp khi có đơn và khiếu nại | Sơ đồ tổ chức |
| 15 | 2 | (8) Đội ngũ quản lý | Nhóm sáng lập 5 người (không ghi vai trò từng người); cách ra quyết định; xử lý tranh chấp | — |
| 16 | 3 | Khách hàng sử dụng và khách hàng trả tiền | Bảng 3.1 | — |
| 17 | 3 | Định giá | Bảng gói nạp rút gọn (3.2); giá Provider tự đặt (mẫu Player 80–210, Coach 250–500); Editor 300 kim cương | Bảng nhỏ |
| 18 | 3 | Quy trình đặt dịch vụ | 2 luồng: Player/Coach (8 bước) và Editor (4 bước); đánh dấu bước phát sinh doanh thu | Sơ đồ luồng |
| 19 | 3 | Dòng tiền: khách hàng → nền tảng → Provider | Ví dụ số mục 3.4 (100.000đ → 375 kim cương → 280 kim cương → Player 64.400đ, nền tảng ≈ 10.300đ) | Sơ đồ dòng tiền 3 bên |
| 20 | 3 | Thanh toán và xác nhận giao dịch | Nạp QR / ATM / thẻ (giao diện đã làm; cổng VNPay/PayOS dự kiến); kiểm tra chữ ký, cộng một lần; thất bại; hoàn tiền; khiếu nại 48h/72h | Ảnh trang Nạp kim cương |
| 21 | 4 | Công nghệ và kiến trúc | Bảng 4.1; sơ đồ Admin → MySQL → template/khối → trình duyệt; nguyên tắc không sửa lõi | Sơ đồ |
| 22 | 4 | Cấu trúc website | 20 trang chia nhóm: công khai / người thuê / Provider; số liệu 28 khối, 62 Provider, 9 game | Sitemap |
| 23 | 4 | Giao diện: Trang chủ và Thuê Player | 2–3 ý ngắn | Ảnh trang chủ + Thuê Player |
| 24 | 4 | Giao diện: Hồ sơ Coach và popup thanh toán | Khung đặt đơn, minh chứng rank, popup chọn giờ / game / hình thức | Ảnh hồ sơ Coach + popup |
| 25 | 4 | Quản trị trong wp-admin | Bảng 4.4 rút gọn; khối GGStudio sửa trực tiếp; không thêm nút lạ | Ảnh trình soạn thảo khối + ảnh danh sách Provider |
| 26 | 5 | Kết quả: Đã làm và Dự kiến | Bảng 2 cột 5.1 | — |
| 27 | 5 | Hạn chế và hướng phát triển | 5.2 + lộ trình 5 bước 5.3 | Lộ trình |
| 28 | 5 | Kết luận | 5 câu hỏi cốt lõi (5.4) | — |
| 29 | — | Cảm ơn và hỏi đáp | Tên nhóm; link site local | Logo |
