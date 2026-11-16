# **Spec sản phẩm: Nền tảng thuê Game Partner, Coach & Dịch vụ Highlight** 

_Phiên bản 0.4 (bản nháp) · Cập nhật 11/11/2026_ 

> **Bối cảnh triển khai:** Đây là đồ án môn học. Ý tưởng được triển khai thành website trên **WordPress** (theme Woodmart + child theme tự code) để **giảng viên xem xét, đánh giá**. Plugin chỉ dùng cho **thanh toán** và được tích hợp **sau cùng**, khi giao diện đã hoàn thiện. Xem mục 2.4, 8 và 11. 

## **1. Tổng** **<u>quan</u>** 

### **1.1 Tầm nhìn** 

Xây dựng marketplace web dành cho game thủ, nơi người dùng có thể **thuê người chơi cùng (Duo)** , **thuê huấn luyện viên phân tích để cải thiện kỹ năng (Coach)** và **thuê dịch vụ sản xuất, biên tập highlight/replay (Content)** , tất cả trong một tài khoản, một ví, một hệ thống đánh giá uy tín. 

### **1.2 Vấn đề cần giải quyết** 

- Người chơi muốn có đồng đội chất lượng, vui vẻ, nhưng khó tìm người phù hợp. 

- Người muốn lên rank thiếu nơi tìm coach uy tín, giá minh bạch, có quy trình rõ ràng. 

- • Game thủ và streamer có nhiều clip hay nhưng không có thời gian hoặc kỹ năng dựng. 

- Người cung cấp dịch vụ (người chơi giỏi, coach, editor) thiếu một nơi chuyên nghiệp để kiếm thu nhập, tránh lừa đảo khi giao dịch riêng lẻ qua Facebook/Discord. 

### **1.3 Điểm khác biệt so với PlayerDuo** 

1. Mở rộng từ "thuê chơi cùng" thành hệ sinh thái 3 dịch vụ, tăng giá trị vòng đời người dùng (chơi cùng, học, rồi làm clip). 

2. Coach có hồ sơ được Admin thẩm định (rank cao, tư duy sâu về game), tập trung giúp người thuê cải thiện kỹ năng thay vì chơi hộ. 

3. Dịch vụ Highlight theo mô hình kết nối: người thuê trả mức kim cương cố định để chat với Editor đã chọn. 

4. Hệ thống tin cậy: Provider được Admin duyệt và ký hợp đồng, xác minh rank, chỉ người đã thuê và thanh toán thành công mới được đánh giá. 

### **1.4 Đối tượng người dùng mục tiêu** 

|**Nhóm**|**Mô tả**|**Nhu cầu chính**|
|---|---|---|
|Người dùng thường<br>(Client)|Game thủ từ 18 tuổi trở lên, không<br>giới hạn độ tuổi tối đa, chơi LMHT,<br>Valorant, PUBG, Free Fire, Liên<br>Quân, CS2, v.v.|Có bạn chơi cùng, lên<br>rank, làm clip|
|Người cung cấp:<br>Partner|Người chơi giỏi/vui tính, ưu tiên giao<br>tiếp|Kiếm thu nhập từ thời gian<br>chơi|
|Người cung cấp:<br>Coach|Cao thủ, cựu tuyển thủ, người phân<br>tích|Bán dịch vụ huấn luyện|
|Người cung cấp:<br>Editor|Người dựng video, thiết kế|Nhận việc dựng<br>highlight/replay qua kết<br>nối của web|



Trang 1 

|**Nhóm**|**Mô tả**|**Nhu cầu chính**|
|---|---|---|
|Admin/Vận hành|Đội nội bộ|Duyệt đơn đăng ký<br>Provider và ký hợp đồng,<br>xử lý tranh chấp, kiểm<br>duyệt|



## **2. Phạm vi sản phẩm** 

### **2.1 Ba dịch vụ cốt lõi** 

**A. Thuê Partner (Duo):** thuê theo giờ để chơi cùng, phục vụ giải trí, tìm bạn chơi cùng, xả stress, kéo rank (gánh game) hoặc trò chuyện tâm sự. 

**B. Thuê Coach:** thuê theo giờ để cải thiện kỹ năng: tìm lỗi sai cá nhân, học tư duy thuật toán/macro game để tự leo rank. 

**C. Dịch vụ Highlight/Replay:** thuê Editor dựng highlight, montage, video phân tích trận, short video (TikTok/Reels/Shorts); web chỉ làm trung gian kết nối người thuê với Editor. 

### **2.2 Ngoài phạm vi (giai đoạn đầu)** 

- Dịch vụ cày thuê/bán tài khoản (rủi ro vi phạm điều khoản nhà phát hành, nên **cấm** ). 

- Ứng dụng mobile native (dùng web responsive/PWA trước). 

- Voice/screen share trên web (hai bên trao đổi hoàn toàn bằng chat). 

- Gửi, nhận và lưu video trên web (người thuê và Editor tự bàn bạc cách gửi). 

### **2.3 Game hỗ trợ ở MVP** 

Nền tảng hỗ trợ nhiều game cho cả người thuê lẫn Provider; một Provider có thể đăng ký hồ sơ cho nhiều game (mỗi game ghi rank và role riêng). Danh sách ban đầu gợi ý: Liên Minh Huyền Thoại, Valorant, Liên Quân Mobile, PUBG/Free Fire. Cấu trúc dữ liệu phải **game-agnostic** để thêm game mới bằng cấu hình. 

### **2.4 Phạm vi triển khai trên WordPress (đồ án)** 

|**Hạng mục**|**Cách triển khai**|
|---|---|
|Giao diện|Code toàn bộ trong child theme `woodmart-child` (PHP template, CSS, JS), không dùng kéo thả|
|Trang công khai|Trang chủ, danh sách Partner/Coach/Editor, hồ sơ Provider, bảng xếp hạng, blog, chính sách: làm đầy đủ giao diện|
|Màn hình nghiệp vụ|Chat, ví kim cương, nạp kim cương, đăng ký Provider, dashboard Provider, khiếu nại: thể hiện ở mức giao diện, dùng dữ liệu mẫu để minh họa luồng|
|Thanh toán|Plugin cổng thanh toán (VNPay/PayOS, QR/ATM) cho luồng nạp kim cương; tích hợp ở **giai đoạn cuối**|
|Plugin khác|Không dùng thêm plugin chức năng; chỉ giữ các plugin đi kèm theme (Woodmart Core)|
|Admin|Dùng trang quản trị WordPress (wp-admin) có sẵn|
|Ngoài phạm vi đồ án|Chat thời gian thực (WebSocket), KYC thật, ký hợp đồng điện tử thật, rút tiền thật, mobile app|

## **3. Vai trò & phân quyền** 

|**Vai trò**|**Quyền chính**|
|---|---|
|Khách (chưa đăng nhập)|Xem danh sách, hồ sơ công khai, tìm kiếm|
|Client|Nhắn tin với Provider, thuê theo giờ bằng kim cương, đánh<br>giá (chỉ sau khi đã thuê), khiếu nại|
|Provider<br>(Partner/Coach/Editor)|Chỉ có sau khi Admin duyệt đơn đăng ký và hai bên ký hợp<br>đồng trên nền tảng. Được tạo hồ sơ cho thuê, nhận tin nhắn<br>và khách thuê, quy đổi kim cương, rút tiền|
|Moderator|Duyệt hồ sơ, kiểm duyệt nội dung, xử lý báo cáo|
|Admin|Cấu hình hệ thống, phí, tài chính, giải quyết tranh chấp cuối<br>cùng|



Một người dùng có thể vừa là Client vừa là Provider (chuyển chế độ bằng toggle). 

**Quy trình trở thành Provider:** 

Trang 2 

1. Đăng ký tài khoản bình thường: mặc định chỉ là người dùng (Client) sử dụng dịch vụ của web. 

2. Gửi đơn đăng ký làm Provider cho Admin: chọn loại dịch vụ (Partner, Coach, Editor) và game, nộp thông tin cùng KYC và đóng phí đăng ký (mỗi dịch vụ một mức phí riêng do Admin cấu hình). 

3. Admin duyệt đơn (Coach phải qua thẩm định minh chứng rank và kỹ năng, xem mục 4.3). Nếu Admin từ chối đơn, phí đăng ký được hoàn lại. 

4. Ký hợp đồng cộng tác với nền tảng ngay trên web (ký điện tử). 

5. Sau khi ký thành công, tài khoản được mở quyền tạo hồ sơ cho thuê. 

#### **Quy tắc đăng ký nhiều dịch vụ:** 

- Một tài khoản có thể đăng ký làm Provider cho nhiều dịch vụ, không giới hạn số game. 

## **4. Yêu cầu chức năng** 

### **4.1 Module tài khoản & hồ sơ (chung)** 

- Đăng ký/đăng nhập: email, số điện thoại (OTP), Google, Facebook, Discord. Đăng ký thông thường chỉ tạo tài khoản người dùng (Client); muốn trở thành Provider phải gửi đơn cho Admin duyệt và ký hợp đồng (xem mục 3). 

- Độ tuổi: từ 18 tuổi trở lên, khai báo ngày sinh khi đăng ký; không nhận người dùng dưới 18 tuổi, không giới hạn độ tuổi tối đa. 

- Xác minh số điện thoại bắt buộc trước khi thanh toán hoặc nhận khách. 

- Hồ sơ cá nhân: ảnh đại diện, biệt danh, giới thiệu, ngôn ngữ, múi giờ, game liên kết. 

- KYC cho Provider: CCCD + ảnh selfie (nộp cùng đơn đăng ký Provider, bắt buộc trước khi ký hợp đồng và rút tiền). 

- Cài đặt thông báo (email, web push, Zalo/Telegram tùy chọn). 

### **4.2 Module A: Thuê Partner (Duo)** 

#### **Hồ sơ Partner:** 

- Hồ sơ Partner tự do, người cung cấp tự mô tả bản thân và được hiển thị giới tính, ảnh. Có thể đăng ký hồ sơ cho nhiều game; mỗi game có rank và vị trí/role sở trường riêng. Phong cách: vui vẻ, nghiêm túc, giao tiếp nhiều, chỉ chơi. 

- Giá theo giờ, tính bằng kim cương, do Provider tự đặt. 

- Trạng thái: Online (sẵn sàng nhận khách), Offline. 

#### **Tìm kiếm & lọc:** 

- Lọc theo giá, giới tính, đánh giá, trạng thái online, phong cách. **Không lọc theo game**: chơi game gì do hai bên trao đổi qua chat (bộ lọc game chỉ có ở Coach và Highlight). 

- Sắp xếp: phù hợp nhất, đánh giá cao, giá, mới tham gia. 

#### **Luồng thuê (nhắn tin trước, thanh toán sau):** 

1. Người thuê mở hồ sơ Partner phù hợp và nhắn tin trực tiếp cho Partner. 

2. Hai bên trao đổi số giờ, thời điểm chơi và yêu cầu; chơi game gì do hai bên chat trao đổi riêng, thuộc quyền quyết định của Provider. 

3. Chốt xong, người thuê bấm Thanh toán trên web; hệ thống trừ kim cương bằng đơn giá mỗi giờ nhân số giờ và chuyển ngay cho Partner, Partner nhận đủ số kim cương niêm yết. 

4. Sau khi thanh toán thành công, hai bên bắt đầu chơi. 

Trang 3 

5. Người thuê khác vẫn nhắn tin được: họ chờ Partner phản hồi, trao đổi giờ chơi sau khi buổi hiện tại kết thúc, rồi thanh toán trên web theo cách tương tự. 

6. Người thuê có thể nhận xét, đánh giá Partner (chỉ người đã thuê và thanh toán mới được đánh giá). 

### **4.3 Module B: Thuê Coach** 

Coach vận hành như Partner (thuê theo giờ, nhắn tin trước, thanh toán bằng kim cương trên web), chỉ khác ở mục đích thuê và yêu cầu hồ sơ. 

|**Tiêu chí**|**Partner (Duo)**|**Coach**|
|---|---|---|
|Mục đích thuê|Giải trí, tìm bạn chơi cùng, xả<br>stress, kéo rank (gánh game), trò<br>chuyện tâm sự|Cải thiện kỹ năng, tìm lỗi sai cá<br>nhân, học tư duy thuật<br>toán/macro game để tự leo rank|
|Hồ sơ|Tự do, người cung cấp tự mô tả|Bắt buộc có hình ảnh và thông tin<br>thể hiện trình độ ở mức rank cao<br>và tư duy sâu sắc về trải nghiệm<br>game|
|Duyệt hồ sơ|Admin duyệt đơn đăng ký<br>Provider và ký hợp đồng|Như Partner, thêm bước Admin<br>thẩm định minh chứng rank.|
|Thuê, thanh toán,<br>đánh giá|Chat trước, thanh toán bằng kim<br>cương theo giờ, chỉ người đã<br>thuê mới được đánh giá|Giống Partner|



#### **Hồ sơ Coach bắt buộc có:** 

- Hình ảnh thể hiện trình độ ở mức rank cao (ảnh chụp rank, lịch sử trận, thành tích) cho từng game đăng ký. 

- Thông tin về kỹ năng và kinh nghiệm: vị trí/role sở trường, thời gian chơi, thành tích nổi bật nếu có. 

- Phần giới thiệu thể hiện tư duy sâu sắc về trải nghiệm game: cách tìm lỗi sai, tư duy thuật toán/macro mà Coach sẽ truyền đạt. 

Hồ sơ chỉ hiển thị công khai sau khi Admin thẩm định các minh chứng trên. 

### **4.4 Module C: Dịch vụ Highlight/Replay** 

Web chỉ làm trung gian kết nối người thuê với Editor: không xử lý, không lưu và không hỗ trợ gửi video. Mức kim cương kết nối cố định do web quy định (ví dụ 10–20 kim cương/lần), thuộc về nền tảng, không do Editor đặt. Hồ sơ Editor được hiển thị trên web ngay sau khi đăng ký thành công. Mỗi phiên kết nối trên web có hiệu lực 1 giờ sau khi thanh toán; phần còn lại Editor và người thuê trao đổi bên ngoài nền tảng. 

#### **Hồ sơ Editor:** 

- Portfolio (video mẫu nhúng bằng link như YouTube, hoặc ảnh), phong cách (cinematic, meme, montage, short video, phân tích). 

- Editor không tự đặt giá: người thuê chỉ trả mức kim cương kết nối cố định do web quy định. 

#### **Cách kết nối (chat sau khi trả kim cương):** 

1. Người thuê xem hồ sơ Editor (portfolio, phong cách) và chọn Editor phù hợp. 

Trang 4 

2. Người thuê trả một mức kim cương cố định để mở kết nối với Editor đó. Mức này do web quy định (Admin cấu hình, ví dụ 10–20 kim cương), thuộc về nền tảng, Editor không đặt giá. 

3. Thanh toán xong, hai bên được mở khung chat trên web để bàn bạc nội dung: yêu cầu, phong cách, độ dài, thời gian. 

4. Phiên kết nối có hiệu lực 1 giờ kể từ lúc thanh toán; hết 1 giờ phiên trên web đóng. Muốn kết nối lại ở lần sau thì phải thanh toán tiếp, không có kết nối vĩnh viễn. 

5. Trong 1 giờ đó, hồ sơ người thuê đã thanh toán được ghi nhận trên web: nếu bị ngắt kết nối hoặc thoát giữa chừng thì vào lại chat bình thường, không phải thanh toán lại. 

6. Web không hỗ trợ gửi video: Editor và người thuê trao đổi bên ngoài nền tảng để gửi, nhận footage và sản phẩm. Phí dựng video do hai bên tự thỏa thuận riêng. 

7. Người đã trả kim cương kết nối được nhận xét, đánh giá Editor (kể cả sau khi phiên đã hết hạn). 

**Lưu ý:** web chỉ làm trung gian kết nối. Việc trao đổi nội dung, cách gửi video và bản quyền footage/nhạc do người thuê và Editor tự thỏa thuận. 

### **4.5 Module đơn hàng & thanh toán** 

- **Ví kim cương:** người dùng nạp tiền thật, hệ thống quy đổi sang kim cương (tiền ảo) theo tỷ giá do Admin cấu hình; có số dư và lịch sử giao dịch. 

- Phương thức nạp: QR (VietQR) hoặc thẻ ATM, qua cổng thanh toán (VNPay, PayOS). 

- **Thanh toán giờ thuê:** sau khi chốt giờ qua chat, người thuê bấm Thanh toán trên web; hệ thống trừ kim cương bằng đơn giá mỗi giờ nhân số giờ. Provider có thể nhận nhiều người thuê lần lượt, mỗi người thanh toán riêng khi đã chốt giờ. 

- **Chuyển ngay, không hoa hồng:** kim cương được chuyển ngay cho Provider khi hai bên đã trao đổi xong và người thuê thanh toán. Provider nhận đủ số kim cương mình niêm yết (ví dụ 200 kim cương/giờ), nền tảng không thu hoa hồng trên đơn thuê. 

- Provider quy đổi kim cương nhận được thành tiền thật theo tỷ giá do Admin cấu hình (thấp hơn tỷ giá nạp) và rút về ngân hàng (xử lý trong 1–3 ngày làm việc, hạn mức tối thiểu, KYC bắt buộc). 

- Hoàn tiền: theo chính sách từng dịch vụ (xem mục 6). 

- Hóa đơn/biên lai điện tử cho Client; sao kê thu nhập cho Provider. 

- Mã giảm giá, voucher, chương trình giới thiệu bạn bè. 

#### **Luồng nạp kim cương:** 

   1. Người dùng nhập hoặc xác nhận ID nạp tiền của mình và bấm Tìm kiếm; hệ thống hiển thị biệt danh, ảnh đại diện để xác nhận đúng tài khoản. 

   2. Chọn phương thức nạp: QR hoặc thẻ ATM. 

   3. Chọn mệnh giá; phần chi tiết đơn hàng hiển thị số lượng gói, gói, số kim cương và tổng thanh toán. 

   4. Tích đồng ý Thỏa thuận nạp (giao dịch không hoàn hủy, tuân thủ Điều khoản sử dụng và Chính sách bảo mật) rồi bấm Thanh toán ngay. 

5. Giao diện nhắc người dùng xác nhận đã đủ 18 tuổi, đồng thời cảnh báo: nền tảng không yêu cầu chuyển tiền cho cá nhân hay cung cấp mật khẩu, mã xác minh. 

**Bảng mệnh giá nạp (tham khảo từ trang nạp của PlayerDuo, Admin có thể điều chỉnh):** 

Trang 5 

|**Mệnh giá (VNĐ)**|**Số kim cương**|**Đơn giá (VNĐ/kim cương,**<br>**làm tròn)**|
|---|---|---|
|20.000|73|274|
|50.000|185|270|
|100.000|375|267|
|200.000|755|265|
|500.000|1.910|262|
|1.000.000|3.830|261|
|2.000.000|7.680|260|
|5.000.000|19.220|260|
|8.000.000|30.750|260|
|10.000.000|38.450|260|
|20.000.000|76.910|260|
|50.000.000|192.300|260|
|100.000.000|384.600|260|



Mệnh giá càng lớn thì nhận được càng nhiều kim cương trên mỗi đồng; các mệnh giá 20.000, 100.000 và 500.000 gắn nhãn Bonus. 

### **4.6 Chat & thông báo** 

- Chat theo đơn hàng (text, ảnh, link; không hỗ trợ gửi video); lưu lịch sử để làm bằng chứng tranh chấp. 

- Chat trực tiếp với Provider trước khi thanh toán, đây là cách thuê chính: hai bên trao đổi giờ chơi và yêu cầu, rồi người thuê thanh toán trên web (giới hạn số tin nhắn để chống spam). 

- Cảnh báo/lọc tự động khi trao đổi thông tin liên lạc ngoài nền tảng nhằm chuyển giao dịch (anti-bypass; riêng Highlight, hai bên được tự trao đổi sau khi đã trả kim cương kết nối) và cảnh báo lừa đảo. 

- Thông báo thời gian thực (WebSocket), email, web push. 

### **4.7 Đánh giá & uy tín** 

- Chỉ người đã thuê và thanh toán thành công trên web mới được nhận xét, đánh giá Provider: sao (1–5), tiêu chí chi tiết (thái độ, kỹ năng, đúng giờ, giao tiếp), bình luận. 

- Huy hiệu: Xác minh rank, Top Coach, Editor nhanh, Thành viên uy tín. 

- Điểm tin cậy nội bộ dựa trên tỷ lệ hoàn thành, hủy đơn, khiếu nại. 

- Provider có quyền phản hồi đánh giá; đánh giá vi phạm có thể báo cáo. 

### **4.8 Khiếu nại & tranh chấp** 

- Client/Provider mở khiếu nại trong 48 giờ sau khi đơn hoàn thành. 

- Đính kèm bằng chứng (ảnh chụp màn hình, log chat). 

Trang 6 

- Moderator xem xét, ra quyết định: hoàn kim cương toàn phần/một phần cho người thuê (trừ lại từ ví Provider) hoặc giữ nguyên kết quả; có thể cảnh cáo, khóa tài khoản. 

- 

- Thời hạn xử lý mục tiêu: 72 giờ. 

### **4.9 Khám phá & tăng trưởng** 

- Trang chủ: game nổi bật do Admin tùy chỉnh (để người dùng thấy ngay web mạnh ở những game nào), Provider nổi bật, đang online, đề xuất theo game. 

- Trang landing theo từng dịch vụ và từng game (SEO). 

- Bảng xếp hạng Partner/Coach/Editor theo tháng. 

- Blog/cẩm nang (SEO content); chương trình affiliate cho streamer/KOL. 

- Hệ thống giới thiệu: cả người giới thiệu và người được giới thiệu nhận voucher. 

### **4.10 Trang quản trị (Admin)** 

- Dashboard: GMV, doanh thu, số đơn, người dùng mới, tỷ lệ hoàn thành, tranh chấp. 

- • Quản lý người dùng; duyệt đơn đăng ký Provider, KYC và hợp đồng điện tử; thẩm định minh chứng của Coach. 

- Quản lý game, danh mục dịch vụ, rank, role (cấu hình động); chọn các game nổi bật hiển thị trên trang chủ. 

- Quản lý đơn hàng, giao dịch, đối soát, yêu cầu rút tiền. 

- Quản lý khiếu nại, báo cáo vi phạm, kiểm duyệt nội dung/ảnh/link portfolio. 

- Cấu hình tỷ giá quy đổi tiền – kim cương, phí đăng ký Provider theo từng dịch vụ, giá kim cương kết nối Editor, mã giảm giá, banner, nội dung tĩnh. 

- Nhật ký hoạt động (audit log) cho mọi thao tác nhạy cảm. 

## **5. Mô hình doanh thu** 

Nền tảng không thu hoa hồng trên đơn thuê giờ: Provider tự đặt giá (ví dụ 200 kim cương/giờ), người thuê thanh toán bằng kim cương và Provider nhận đủ số kim cương đó. 

|**Nguồn thu**|**Cách thu**|
|---|---|
|Nạp tiền quy đổi sang kim<br>cương|Người dùng nạp tiền thật theo các mệnh giá, hệ thống quy<br>đổi sang kim cương theo tỷ giá do Admin cấu hình (xem<br>mục 4.5)|
|Chênh lệch tỷ giá nạp và rút|Tỷ giá quy đổi kim cương sang tiền thật của Provider thấp<br>hơn tỷ giá nạp; phần chênh lệch thuộc về nền tảng|
|Phí đăng ký làm người cung<br>cấp|Mỗi dịch vụ (Partner, Coach, Editor) một mức phí riêng do<br>Admin cấu hình; hoàn lại nếu Admin từ chối đơn|
|Kim cương kết nối Editor|Mức cố định do web đặt (ví dụ 10–20 kim cương/lần),<br>thuộc về nền tảng, mỗi lần kết nối trả riêng; phiên kết nối<br>trên web có hiệu lực 1 giờ|
|Nguồn khác (giai đoạn sau,<br>chưa chốt)|Gói nổi bật/đẩy hồ sơ (Boost), banner từ hãng phụ kiện,<br>giải đấu|



Trang 7 

## **6. Chính sách vận hành** 

#### **Hủy đơn & hoàn tiền (đề xuất):** 

- Duo: Client hủy trước giờ hẹn ≥ 2 giờ: hoàn 100%; < 2 giờ: hoàn 50%. Partner hủy: hoàn 100% cho Client và ghi nhận điểm trừ. 

- Coach: áp dụng như Duo. 

- Highlight: kim cương kết nối đã thanh toán không hoàn lại, trừ khi Editor không phản hồi trong thời hạn quy định (cần chốt). 

#### **Quy tắc cộng đồng:** 

- Cấm: cày thuê/bán tài khoản, hack/cheat, nội dung 18+ và dịch vụ gợi dục/hẹn hò trá hình, quấy rối, thao túng đơn, giao dịch ngoài nền tảng (trừ việc Editor và người thuê tự bàn bạc công việc sau khi đã trả kim cương kết nối). 

- Mọi nội dung cần tuân thủ điều khoản của nhà phát hành game. 

- Vi phạm: cảnh cáo, đóng băng ví, khóa tài khoản vĩnh viễn. 

#### **Giới hạn độ tuổi:** 

- Nền tảng chỉ nhận người dùng từ 18 tuổi trở lên, không giới hạn độ tuổi tối đa; không cho đăng ký nếu khai báo dưới 18 tuổi, Provider được đối chiếu thêm qua CCCD. Cần tham vấn pháp lý để chốt. 

## **7. Yêu cầu phi chức năng** 

|**Hạng mục**|**Yêu cầu**|
|---|---|
|Hiệu năng|Trang chính tải < 2,5 giây (LCP) trên 4G; API p95 < 400 ms|
|Khả dụng|Uptime ≥ 99,5%|
|Khả năng mở rộng|Hỗ trợ 10.000 người dùng đồng thời giai đoạn đầu, thiết kế scale<br>ngang|
|Bảo mật|HTTPS, mã hóa dữ liệu nhạy cảm, băm mật khẩu<br>(Argon2/bcrypt), 2FA tùy chọn, chống brute-force, rate limit, tuân<br>thủ OWASP Top 10|
|Quyền riêng tư|Tuân thủ Nghị định 13/2023/NĐ-CP về bảo vệ dữ liệu cá nhân;<br>lưu KYC mã hóa, phân quyền truy cập chặt|
|Giao diện|Responsive (mobile-first), hỗ trợ dark mode, giao diện tiếng Việt|
|Trợ năng & SEO|HTML ngữ nghĩa, schema markup, sitemap (WordPress hỗ trợ sẵn), tương phản chữ ≥ 4.5:1, điều hướng được bằng bàn phím|
|Khả năng quan sát|Log tập trung, giám sát lỗi, cảnh báo, theo dõi sự kiện sản phẩm|
|Sao lưu|Backup DB hằng ngày, khôi phục thử định kỳ|



## **8. Kiến trúc kỹ thuật (triển khai trên WordPress)** 

### **8.1 Công nghệ sử dụng** 

|**Lớp**|**Công nghệ**|
|---|---|
|Nền tảng|WordPress 6.9, chạy local bằng Laragon (PHP 8.3, MySQL)|
|Theme|Woodmart (theme cha) + **Woodmart Child** (code giao diện tại đây)|
|Giao diện|PHP template, HTML, CSS (biến CSS cho màu/font, hỗ trợ dark mode), JavaScript (jQuery có sẵn)|
|Dữ liệu|MySQL của WordPress: Custom Post Type và custom field cho hồ sơ Provider, game, đánh giá; dữ liệu mẫu cho các màn hình nghiệp vụ|
|Quản trị|wp-admin (trang quản trị có sẵn của WordPress)|
|Thanh toán|Plugin cổng thanh toán VNPay/PayOS (QR, thẻ ATM), tích hợp ở giai đoạn cuối|
|Quản lý mã nguồn|Git cho thư mục `woodmart-child`, lưu trên GitHub (repo riêng tư)|

### **8.2 Tổ chức mã nguồn** 

- Toàn bộ code nằm trong `wp-content/themes/woodmart-child/`; không sửa lõi WordPress, theme cha hay code plugin. 
- `inc/`: setup, nạp CSS/JS, hook, shortcode; `inc/plugins/`: code tích hợp plugin thanh toán (chỉ nạp khi plugin đang bật). 
- `page-templates/`: template cho từng trang (Trang chủ, Danh sách Partner/Coach/Editor, Hồ sơ Provider, Nạp kim cương, Ví, Chat, Dashboard Provider...). 
- `template-parts/`: thành phần dùng lại (thẻ Provider, chip game/rank, huy hiệu, ô số dư kim cương, banner cảnh báo lừa đảo). 
- `assets/`: CSS, JS, hình ảnh. 

Các thành phần logic của sản phẩm (tài khoản, hồ sơ Provider, đơn hàng, ví, chat, đánh giá, khiếu nại, quản trị) được thể hiện qua giao diện; mục 8.3 và 8.4 mô tả nghiệp vụ để giao diện thể hiện đúng trạng thái và dữ liệu. 

### **8.3 Máy trạng thái đơn hàng (rút gọn)** 

Chat/thỏa thuận → Paid(kim cương chuyển ngay cho Provider) → InProgress → Completed . Nhánh phụ: Declined , Cancelled , Expired , Disputed → Resolved(refund/partial) . Dịch vụ Highlight chỉ có luồng ngắn (phiên kết nối hết hạn sau 1 giờ): Paid(kim cương kết nối) → ChatOpened . 

### **8.4 Mô hình dữ liệu chính (rút gọn)** 

|**Thực thể**|**Trường quan trọng**|
|---|---|
|User|id, email, phone, birthdate, role flags, status, kyc_status|
|ProviderProfile|user_id, type (partner/coach/editor; coach và editor loại trừ<br>nhau), bio, verified, trust_score, contract_status|
|Game|id, name, ranks[], roles[], config|



Trang 9 

|**Thực thể**|**Trường quan trọng**|
|---|---|
|GameAccount|user_id, game_id, ingame_id, rank, verified|
|ServiceListing|provider_id, game_id, type, title, price_diamonds, unit (giờ),<br>status|
|Order|id, client_id, provider_id, listing_id, type, hours, status,<br>total_diamonds|
|OrderEvent|order_id, type, payload, created_at (nhật ký)|
|Wallet / LedgerEntry|user_id, diamond_amount, type, ref_order_id, balance_after|
|Payout|provider_id, amount, bank_info, status|
|Message|thread_id, sender_id, body, attachments|
|Review|order_id (đơn đã thanh toán), client_id, provider_id, rating,<br>criteria, text|
|Dispute|order_id, opened_by, reason, evidence[], decision|
|Report|reporter_id, target, reason, status|
|ProviderApplication|user_id, service_types[], games[], evidence[], status,<br>reviewed_by, reviewed_at|
|Contract|provider_id, version, signed_at, signature_method, file_url|
|ConnectionSession|client_id, editor_id, diamonds_paid, status, started_at,<br>expires_at (started_at + 1 giờ)|



## **9. Sơ đồ trang** **<u>(Sitemap) & màn hình chính</u>** 

**Công khai:** Trang chủ · Danh sách Partner · Danh sách Coach · Danh sách Editor/Dịch vụ Highlight · Hồ sơ Provider · Bảng xếp hạng · Blog · Điều khoản/Chính sách · Hỗ trợ. 

**Client:** Đăng nhập/Đăng ký · Tìm kiếm & lọc · Chat với Provider (có nút Thanh toán bằng kim cương) · Phiên kết nối Editor (còn hiệu lực 1 giờ) · Nạp kim cương & ví · Đăng ký làm Provider (nộp hồ sơ, ký hợp đồng) · Lịch sử đơn · Đánh giá · Khiếu nại · Cài đặt. 

**Provider:** Dashboard thu nhập · Quản lý hồ sơ/giá · Hộp tin nhắn khách thuê · Lịch sử đơn · Quy đổi kim cương & rút tiền · Thống kê hiệu suất · Hồ sơ & portfolio. 

**Admin (dùng wp-admin):** Dashboard · Người dùng · Duyệt đơn Provider/KYC/hợp đồng · Đơn hàng · Tài chính & rút tiền · Tranh chấp · Báo cáo vi phạm · Cấu hình game/phí/voucher · Nội dung. 

## **10. Chỉ số thành công** **<u>(KPI)</u>** 

|**Nhóm**|**KPI**|
|---|---|
|Tăng trưởng|Số đăng ký mới, tỷ lệ kích hoạt (đặt đơn đầu tiên trong 7 ngày)|
|Thị trường|GMV (kim cương), số đơn/tháng, doanh thu từ nạp tiền, phí đăng<br>ký và kết nối Editor, AOV (giá trị đơn trung bình)|
|Cân bằng cung cầu|Thời gian Provider phản hồi tin nhắn, tỷ lệ cuộc chat chốt thành<br>đơn thanh toán|



Trang 10 

|**Nhóm**|**KPI**|
|---|---|
|Chất lượng|Điểm đánh giá trung bình, tỷ lệ hoàn thành, tỷ lệ tranh chấp (< 3%)|
|Giữ chân|Tỷ lệ quay lại đặt lần 2 (30 ngày), tỷ lệ cross-sell giữa 3 dịch vụ|
|Tài chính|Chi phí thu hút khách (CAC), LTV, biên lợi nhuận|



## **11. Kế hoạch triển khai (đồ án WordPress)** 

### **Giai đoạn 1: Chuẩn bị & thiết kế** 

- Chốt danh sách game ban đầu và các màn hình cần làm (mục 9). 
- Chốt hệ thống thiết kế: màu, font (hỗ trợ tiếng Việt), dark/light mode, thành phần dùng chung. 
- Wireframe 3 luồng thuê: Duo, Coach, Highlight. 

### **Giai đoạn 2: Code giao diện trong child theme** 

- Thành phần dùng chung: header (ô số dư kim cương, toggle Client/Provider), footer, thẻ Provider, chip game/rank, huy hiệu. 
- Trang công khai: Trang chủ, Danh sách Partner/Coach/Editor (bộ lọc, sắp xếp), Hồ sơ Provider, Bảng xếp hạng, Blog, Chính sách. 
- Màn hình nghiệp vụ (dữ liệu mẫu): Đăng ký/đăng nhập, Chat có thẻ Chốt đơn, Phiên kết nối Editor (đếm ngược 1 giờ), Nạp kim cương, Ví & lịch sử giao dịch, Đăng ký Provider, Dashboard Provider, Đánh giá, Khiếu nại. 
- Responsive (375px, 768px, 1024px, 1440px). 

### **Giai đoạn 3: Tích hợp plugin thanh toán (sau cùng)** 

- Cài plugin cổng thanh toán (VNPay/PayOS) ở chế độ thử nghiệm (sandbox). 
- Nối luồng Nạp kim cương (mục 4.5) với plugin: chọn mệnh giá → thanh toán QR/ATM → trang kết quả. 

### **Giai đoạn 4: Kiểm tra & trình bày** 

- Kiểm tra hiển thị trên các trình duyệt và thiết bị, sửa lỗi. 
- Chuẩn bị dữ liệu mẫu và kịch bản demo các luồng chính cho giảng viên xem xét. 

### **Định hướng nếu phát triển thành sản phẩm thật** 

Chat thời gian thực, ví và sổ cái kim cương, KYC, hợp đồng điện tử, xác minh rank qua API, Boost, affiliate, PWA, ứng dụng mobile, gợi ý ghép cặp bằng AI. 

## **12. Rủi ro & biện pháp** **<u>giảm thiểu</u>** 

|**Rủi ro**|**Mức độ**|**Biện pháp**|
|---|---|---|
|Lừa đảo, giao dịch ngoài<br>nền tảng|Cao|Lọc tin nhắn, KYC và hợp đồng với Provider,<br>phạt vi phạm, đánh giá chỉ từ người đã thuê,<br>khuyến khích bằng ưu đãi (huy hiệu, ưu tiên hiển<br>thị)|



Trang 11 

|**Rủi ro**|**Mức độ**|**Biện pháp**|
|---|---|---|
|Bài toán "gà và trứng"<br>(thiếu cung hoặc cầu)|Cao|Tuyển Provider chất lượng trước (miễn hoặc<br>giảm phí đăng ký giai đoạn đầu), tập trung 1–2<br>game, hợp tác streamer/KOL|
|Nội dung nhạy cảm/18+,<br>quấy rối|Cao|Quy tắc rõ, kiểm duyệt, nút báo cáo, khóa nhanh|
|Rủi ro pháp lý (thanh<br>toán, dữ liệu cá nhân,<br>bản quyền, xác minh độ<br>tuổi 18+)|Cao|Tư vấn luật sư, thỏa thuận người dùng, tuân thủ<br>Nghị định 13, quy trình gỡ nội dung vi phạm bản<br>quyền|
|Vi phạm điều khoản nhà<br>phát hành game|Trung bình|Cấm cày thuê/bán acc, chỉ cho phép chơi<br>cùng/huấn luyện/dựng video|
|Gian lận đánh giá/đơn<br>ảo|Trung bình|Chỉ cho đánh giá từ đơn đã thanh toán, phát hiện<br>bất thường, giới hạn|
|Phụ thuộc cổng thanh<br>toán|Trung bình|Tích hợp ≥ 2 cổng, đối soát hằng ngày|



## **13. Quyết định đã chốt và câu hỏi còn mở** 

#### **Quyết định đã chốt:** 

|**Vấn đề**|**Quyết định**|
|---|---|
|Mục đích tài liệu|Spec ý tưởng cho đồ án môn học; triển khai thành website trên WordPress để giảng viên xem xét, đánh giá|
|Nền tảng triển khai|WordPress + theme Woodmart; giao diện tự code trong child theme `woodmart-child`, không dùng kéo thả|
|Plugin|Chỉ dùng plugin thanh toán (VNPay/PayOS) cho luồng nạp kim cương; tích hợp sau cùng, khi giao diện đã hoàn thiện|
|Thị trường|Chỉ Việt Nam|
|Game nổi bật|Admin tùy chỉnh game nổi bật hiển thị trên trang chủ|
|Hiển thị Partner|Được hiển thị giới tính và ảnh|
|Trao đổi giữa người thuê<br>và người cung cấp|Chỉ bằng chat, không có voice trên web|
|Chơi game gì|Người thuê thuê Partner theo giờ; game chơi do hai bên chat<br>trao đổi riêng, thuộc quyền quyết định của Provider|
|Mô hình phí|Thu từ nạp tiền quy đổi sang kim cương (kèm chênh lệch tỷ<br>giá nạp và rút), phí đăng ký làm Provider theo từng dịch vụ<br>và kim cương kết nối Editor; không thu hoa hồng trên đơn<br>thuê giờ|
|Phí đăng ký Provider|Tính riêng theo từng dịch vụ: Partner, Coach, Editor mỗi dịch<br>vụ một mức phí; hoàn lại nếu Admin từ chối đơn|
|Nạp kim cương|Nạp bằng QR hoặc thẻ ATM theo bảng mệnh giá (mục 4.5);<br>có chênh lệch giữa tỷ giá nạp và rút|
|Độ tuổi|Từ 18 tuổi trở lên, không nhận người dùng dưới 18|
|Chuyển kim cương|Chuyển ngay cho Provider khi hai bên đã trao đổi xong và<br>người thuê thanh toán|



Trang 12 

|**Vấn đề**|**Quyết định**|
|---|---|
|Dịch vụ Highlight|Kim cương kết nối cố định (ví dụ 10–20 kim cương) thuộc về<br>nền tảng; phiên kết nối trên web có hiệu lực 1 giờ, vào lại<br>trong 1 giờ không phải trả lại, muốn kết nối lần sau phải trả<br>mới; Editor và người thuê trao đổi, gửi sản phẩm bên ngoài<br>nền tảng; phí dựng do hai bên tự thỏa thuận|



#### **Câu hỏi còn mở:** 

1. Mức phí đăng ký cụ thể của từng dịch vụ (Partner, Coach, Editor): đã chốt tính riêng từng dịch vụ và hoàn lại khi Admin từ chối đơn, chưa chốt số tiền. 

2. Tỷ giá quy đổi kim cương sang tiền thật của Provider và hạn mức rút tối thiểu: để chốt sau. 

## **14. Bước tiếp theo** 

1. Chốt danh sách game ban đầu và danh sách màn hình cần làm. 

2. Thiết kế wireframe và hệ thống thiết kế (màu, font, thành phần dùng chung). 

3. Code giao diện trong child theme `woodmart-child` theo thứ tự ở mục 11. 

4. Tích hợp plugin thanh toán cho luồng nạp kim cương. 

5. Kiểm tra, chuẩn bị dữ liệu mẫu và demo cho giảng viên. 
