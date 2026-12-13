# QUY CHUẨN & NGUYÊN TẮC PHÁT TRIỂN DỰ ÁN UNIEVENT (AGENTS.md)
> **Dự án**: Hệ thống Quản lý Sự kiện & Đăng ký Vé Sinh viên - UniEvent  
> **Đơn vị chủ quản**: Trường Đại học Sư phạm – Đại học Đà Nẵng (UED - ĐHĐN)  
> **Nhóm thực hiện**: Nhóm 14 - Lớp Học phần Thiết kế và Lập trình Web  
> **Phiên bản tài liệu**: 2.0 (Áp dụng bắt buộc cho tất cả Agents và Lập trình viên)

---

## MỤC LỤC
1. [Tôn Chỉ Cao Nhất: Loại Bỏ Hoàn Toàn Dấu Ấn "AI Sinh Ra" (Anti-AI Feel)](#1-tôn-chỉ-cao-nhất-loại-bỏ-hoàn-toàn-dấu-ấn-ai-sinh-ra)
2. [Bộ Nhận Diện Giao Diện Thực Tế Cổng Thông Tin Đại Học Việt Nam](#2-bộ-nhận-diện-giao-diện-thực-tế)
3. [Quy Tắc Thiết Kế UI/UX Cấm Chỉ Định & Khuyến Khích](#3-quy-tắc-thiết-kế-uiux)
4. [Quy Chuẩn Nội Dung & Ngôn Ngữ Giáo Dục Thực Tế](#4-quy-chuẩn-nội-dung--ngôn-ngữ)
5. [Quy Chuẩn Kỹ Thuật (PHP, CSS, JS, CSDL MySQL)](#5-quy-chuẩn-kỹ-thuật)
6. [Danh Sách Kiểm Tra Trước Khi Bàn Giao (Checklist)](#6-danh-sách-kiểm-tra)

---

## 1. TÔN CHỈ CAO NHẤT: LOẠI BỎ HOÀN TOÀN DẤU ẤN "AI SINH RA"

### 1.1. Dấu hiệu nhận biết sản phẩm "Do AI làm" cần triệt tiêu
- **Giao diện SaaS/Web3 rập khuôn**: Nền tối đen kịt phối dải màu gradient tím/hồng neon/cyan (`linear-gradient(135deg, #8b5cf6, #ec4899)`) - hoàn toàn xa lạ với môi trường giáo dục đại học công lập Việt Nam.
- **Thẻ (Cards) sao chép vô hồn**: Hàng loạt thẻ sự kiện có chiều cao bằng chằn chặn, bo góc tròn xoe quá đà (`border-radius: 9999px` hoặc `30px`), phủ viền phát sáng lòe loẹt (`box-shadow: 0 0 20px rgba(...)`).
- **Nội dung sáo rỗng, viển vông**: Câu chữ dịch máy hoặc tự bịa vô cảm ("Khám phá vũ trụ sự kiện đỉnh cao", "Giải pháp sự kiện thế hệ mới", "Trải nghiệm không giới hạn").
- **Số liệu thống kê giả trân**: Các khối "500k+ người dùng", "99.9% hài lòng" đặt tùy tiện giữa màn hình mà không gắn với quy mô thực tế của một trường đại học (~15.000 sinh viên).
- **Thiếu các chi tiết đời thực**: Thiếu số hiệu công văn, thiếu tên hội trường cụ thể (Hội trường A, Khu hiệu bộ, Nhà thi đấu đa năng), thiếu thông tin Ban Cán sự Đoàn - Hội, thiếu quy chế tính Điểm rèn luyện theo Thông tư của Bộ GD&ĐT.

### 1.2. Mục tiêu sản phẩm đầu ra
Sản phẩm phải toát lên phong thái của một **Cổng thông tin sự kiện và hoạt động sinh viên do chính nhóm sinh viên IT khoa Toán - Tin Trường Đại học Sư phạm - ĐHĐN nghiên cứu và xây dựng bài bản**:
- Gọn gàng, chỉn chu, giàu tính thực tiễn học đường.
- Đúng chuẩn mực đồ án đại học chất lượng cao: dễ sử dụng, rõ ràng, đậm tính ứng dụng.
- Bố cục thông tin mạch lạc, thứ bậc thị giác tự nhiên của báo chí và cổng dịch vụ công sinh viên.

---

## 2. BỘ NHẬN DIỆN GIAO DIỆN THỰC TẾ

### 2.1. Bảng màu chủ đạo (Trường ĐH Sư phạm - ĐHĐN)
- **Màu nhận diện trường (UED Navy)**: `#0a3d62` (Xanh đại dương sâu) và `#004b87` (Xanh logo ĐH Đà Nẵng).
- **Màu hành động chính (Primary Action)**: `#0284c7` (Xanh tươi thanh niên, Đoàn TNCS Hồ Chí Minh).
- **Màu điểm nhấn (Accent/Gold)**: `#d97706` / `#f59e0b` (Màu vàng sao, huy hiệu sinh viên rèn luyện tốt).
- **Màu nền sáng (Light Theme)**:
  - Nền trang: `#f4f6f9` (Trắng xám êm dịu, không chói lóa).
  - Nền khối thẻ (Surface): `#ffffff`.
  - Đường phân cách: `#e2e8f0` / `#cbd5e1`.
- **Màu nền tối (Dark Theme)**:
  - Nền trang: `#0b1727` (Xanh hải quân đậm, chuẩn dark mode giáo dục, không đen tuyền 100%).
  - Nền khối thẻ: `#112240`.
  - Nền khối con / header bảng: `#172a45`.
  - Chữ chính: `#f1f5f9`, chữ phụ: `#94a3b8`.

### 2.2. Kiểu chữ (Typography)
- Sử dụng font chữ hỗ trợ tiếng Việt hoàn hảo, có chân phương, thanh lịch: **Plus Jakarta Sans** hoặc **Inter**, kết hợp dự phòng hệ thống (`Segoe UI`, `Roboto`, `Helvetica Neue`).
- Tiêu đề dùng font chữ đậm cá tính, kích thước vừa phải, không dùng tiêu đề phóng to quá cỡ tạo cảm giác landing page bán hàng.

---

## 3. QUY TẮC THIẾT KẾ UI/UX CẤM CHỈ ĐỊNH & KHUYẾN KHÍCH

### 🚫 CẤM CHỈ ĐỊNH (Strictly Forbidden)
1. **Không dùng gradient tím - hồng - cyan**: Tuyệt đối không dùng các màu gradient phổ biến của ChatGPT/Vercel/AI SaaS.
2. **Không dùng nút bấm bo tròn dạng viên thuốc (pill 9999px) cho toàn bộ trang**: Nút bấm chỉ nên bo góc tiêu chuẩn `6px` đến `10px` để giữ vẻ nghiêm trang của trang web trường.
3. **Không dùng hiệu ứng kính mờ (glassmorphism) quá đà**: Không lạm dụng `backdrop-filter: blur(20px)` trên nền trong suốt nhìn xuyên thấu gây nhức mắt và khó đọc văn bản.
4. **Không đặt các icon robot, tia sét AI, sao lấp lánh AI**: Tránh mọi biểu tượng tạo cảm giác chatbot hay công cụ tự động hóa lố lăng.
5. **Không dùng viền phát sáng (neon glow)**: Thay bằng đường viền tinh tế `1px solid var(--border-nhat)` và đổ bóng nhẹ nhàng (`box-shadow: 0 2px 4px rgba(0,0,0,0.06)`).

### ✅ KHUYẾN KHÍCH (Best Practices)
1. **Thanh tiện ích sinh viên (Top utility bar)**: Có thông tin Đường dây nóng Ban Công tác HSSV, Email trường `@ued.vn`, Địa chỉ 459 Tôn Đức Thắng, Liên chi Đoàn các khoa.
2. **Thẻ sự kiện có metadata chân thực**:
   - Thời gian rõ ràng: Thứ, Ngày/Tháng/Năm, Giờ bắt đầu.
   - Địa điểm cụ thể: Hội trường A, Hội trường A3, Sân bóng đá UED, Phòng B1-204.
   - Điểm rèn luyện (+3 đến +5 Điểm ĐRL - Tiêu chí Hoạt động phong trào theo Quy chế ĐHĐN).
   - Đơn vị tổ chức: Đoàn Trường ĐH Sư phạm, CLB Tin học UED, Hội Sinh viên trường.
3. **Thanh điều hướng rõ ràng**: Phân cấp Danh mục (Học thuật, Thể thao, Văn hóa Nghệ thuật, Tình nguyện - Kỹ năng sống).
4. **Bảng biểu chuẩn mực**: Bảng đơn hàng, vé điện tử và quản trị phải có kẻ dòng rõ ràng, trạng thái có nhãn màu nhã nhặn, font chữ hiển thị số tiền và ngày giờ ngay ngắn.

---

## 4. QUY CHUẨN NỘI DUNG & NGÔN NGỮ

1. **Ngôn ngữ chuẩn xác**: Tiếng Việt chuẩn mực, đúng ngữ cảnh văn hóa học đường Việt Nam, không sai chính tả, không dùng từ ngữ dịch thuật ngô nghê.
2. **Quy định Điểm rèn luyện (ĐRL)**: Mỗi sự kiện gắn với thang điểm rèn luyện sinh viên thực tế (theo Điều 5 Quy định đánh giá kết quả rèn luyện của sinh viên ĐH Đà Nẵng).
3. **Đơn vị tiền tệ & vé**:
   - Phần lớn sự kiện sinh viên là **Miễn phí** (hoặc vé tham gia miễn phí có đăng ký trước để kiểm soát số lượng ghế).
   - Các hoạt động cắm trại, dạ hội hoặc văn nghệ gây quỹ có phụ thu phí tổ chức từ 20.000đ - 50.000đ.
4. **Thông tin minh bạch**: Footer phải có bản quyền ghi rõ Khoa Toán - Tin, Trường ĐH Sư phạm - ĐHĐN, giấy phép hoạt động cổng thông tin sinh viên nội bộ.

---

## 5. QUY CHUẨN KỸ THUẬT

### 5.1. PHP Backend
- Sử dụng PHP 8+ có `declare(strict_types=1);`.
- Xử lý cơ sở dữ liệu qua PDO có chuẩn bị câu lệnh (Prepared Statements) chống SQL Injection 100%.
- Kiểm tra tính hợp lệ dữ liệu đầu vào (Input validation & sanitization) bằng `filter_var()`, `htmlspecialchars()` qua helper `e()`.
- Xử lý đặt hàng / đăng ký vé bằng MySQL Transaction (`beginTransaction`, `commit`, `rollBack`) đảm bảo nguyên tắc ACID và kiểm soát tồn kho chống race-condition.
- Đổi trạng thái Dark/Light mode qua Cookie `unievent_theme` kết hợp `localStorage` để đồng bộ máy chủ và trình duyệt mà không bị nháy sáng (FOUC).

### 5.2. CSS & Responsive
- CSS tổ chức theo mô-đun: Biến (`01-bien.css`), Chuẩn hóa (`02-chuan-hoa.css`), Bố cục (`03-bo-cuc.css`), Thành phần (`04-thanh-phan.css`), Tiện ích (`05-tien-ich.css`).
- Dark mode áp dụng đồng bộ qua CSS Variables `:root[data-theme="dark"]`, `html.dark-theme`, `body.dark-theme`.
- Luôn gắn query string phiên bản `?v=<?= filemtime(...) ?>` trên các file CSS để tự động xóa cache khi có cập nhật.
- Responsive mượt mà trên Mobile (>=360px), Tablet (>=768px), Desktop (>=1024px).

### 5.3. Trải nghiệm người dùng (UX)
- Giao diện có phản hồi tức thì khi thao tác: trạng thái hover tinh tế, thông báo Toast/Flash message rõ ràng, thông tin vé có mã QR trực quan phục vụ quét điểm danh thực tế.

---

## 6. DANH SÁCH KIỂM TRA TRƯỚC KHI BÀN GIAO (CHECKLIST)

- [x] Không còn bất kỳ màu gradient tím/neon hay giao diện AI Web3 rập khuôn.
- [x] Màu sắc thể hiện bản sắc giáo dục đại học Đà Nẵng (UED Navy & Royal Blue).
- [x] Toàn bộ thanh tiêu đề bảng, thẻ sự kiện, modal hiển thị đồng bộ ở cả Dark Mode và Light Mode.
- [x] Thông tin sự kiện mang tính hiện thực học đường (Hội trường, Điểm rèn luyện, Đơn vị tổ chức).
- [x] Tệp `AGENTS.md` được lưu trữ tại gốc dự án để hướng dẫn các phiên làm việc tiếp theo.

