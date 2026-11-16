# Quy trình làm việc với AI trong dự án `tmdt`

> Cách người dùng và AI (Claude Code, kèm MCP `agents-mcp-server`) phối hợp trong dự án này, rút ra từ các phiên làm việc ngày 11–12/11/2026.

**Cập nhật lần cuối:** 2026-11-12

---

## 1. Lập kế hoạch & Yêu cầu

### 1.1 Cần cung cấp cho AI
- Spec nghiệp vụ: [spec](../spec/nen_tang_thue_game_spec_20261111.md).
- Bối cảnh: đồ án cho giảng viên, chạy WordPress local, chỉ dùng plugin thanh toán.
- Ràng buộc: `CLAUDE.md` ở gốc site (AI tự đọc khi mở dự án).

### 1.2 Cách yêu cầu
- Nêu rõ màn hình hoặc phần cần làm, ví dụ: "làm màn Nạp kim cương theo spec mục 4.5".
- Muốn duyệt trước khi code thì yêu cầu AI "gửi nội dung design trước".

### 1.3 Output nhận lại
- Trước khi code một đợt lớn: bản mô tả design (bố cục từng khối, màu, chữ, cách làm kỹ thuật) để duyệt.
- Kế hoạch dài hạn được ghi vào `docs/plan/`.

## 2. Thiết kế giao diện

### 2.1 Công cụ
- **UI UX Pro Max** (sub-server MCP): gợi ý phong cách, màu, font theo loại sản phẩm.
- **impeccable** (https://github.com/pbakaus/impeccable): danh sách dấu hiệu giao diện "AI" cần tránh và hướng dẫn về chữ, màu, bố cục, chuyển động.
- Tham khảo đối thủ: PlayerDuo, E-Pal, Metafy.

### 2.2 Bài học đã rút ra
- Gợi ý của công cụ chỉ là điểm bắt đầu: UI UX Pro Max đề xuất phong cách 3D nặng, không hợp yêu cầu tải nhanh trên 4G; font Russo One không có dấu tiếng Việt.
- Nền tối + tím neon trùng với cả nhóm đối thủ; đã đổi sang nền sáng + xanh chanh.
- Mọi quyết định thiết kế ghi lại ở [ghi chép quyết định](../misc/quyet_dinh_thiet_ke.md).

## 3. Lập trình

### 3.1 Cách AI làm việc
- Chỉ sửa trong `wp-content/themes/woodmart-child/`.
- Nội dung không viết cứng: lấy từ Trang, Menu, Provider, Tùy biến.
- Được ghi database qua hàm WordPress khi cần, có sao lưu trước và báo lại đã tạo/sửa gì; vẫn hỏi trước khi xoá nội dung hoặc chạy SQL thô.
- Không thêm nút hay trang cài đặt lạ vào admin.

### 3.2 Chia việc
Mỗi đợt một nhóm màn hình (ví dụ: "trang chủ + header + footer", "danh sách + hồ sơ"), duyệt xong mới sang đợt sau.

### 3.3 Output nhận lại
Danh sách file đã tạo/sửa, những gì đã kiểm tra, những gì chưa kiểm tra được, và điểm cần người dùng quyết định.

## 4. Kiểm thử & Sửa lỗi

### 4.1 AI tự kiểm tra
- `php -l` toàn bộ file PHP.
- Gọi từng URL kiểm tra mã 200 và không có lỗi PHP trong HTML.
- Mở trình duyệt trong app: chụp desktop (1280–1440px) và mobile 375px, đo tràn ngang, đọc console.

### 4.2 Người dùng kiểm tra
- Trang admin (cần đăng nhập, AI không nhập mật khẩu).
- Những khối AI báo "chưa nhìn được bằng mắt".

### 4.3 Báo lỗi cho AI
Gửi ảnh chụp màn hình kèm mô tả, ví dụ ảnh trang Thiết lập Menu trống đã dẫn tới việc đưa nội dung vào admin.

## 5. Bảo trì & Tài liệu
- Tài liệu theo cấu trúc mẫu của MCP; mục lục ở [INDEX.md](../INDEX.md).
- Cuối mỗi ngày làm việc ghi nhật ký vào `docs/log/log_YYYYMMDD.md`.
- Commit code chỉ khi người dùng yêu cầu; `docs/` nằm trong repo git, tại `woodmart-child/docs/`.

## Nguyên tắc vàng
- Nói rõ bối cảnh trước (đồ án, giảng viên xem gì) — nó quyết định cách làm (ví dụ: nội dung phải nằm trong admin).
- Duyệt design trước khi code đợt lớn.
- Kiểm tra lại bằng mắt những chỗ AI chưa xem được.
