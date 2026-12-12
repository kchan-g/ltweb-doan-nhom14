# CineMini — Website Đặt Vé Rạp Chiếu Phim Mini & Vé Điện Tử QR (LTW08)

Dự án đồ án môn **Thiết kế và Lập trình Web** (Khoa Toán – Tin, ĐH Sư phạm – ĐHĐN) cho đề tài **LTW08**: Bán vé sự kiện / rạp chiếu phim mini có chọn ghế và vé điện tử QR.

## Yêu cầu môi trường
- PHP >= 8.1 (`pdo_mysql`, `mbstring`, `json`)
- MySQL >= 8.0 hoặc MariaDB >= 10.4
- Composer

## Cài đặt và chạy
```bash
composer install
copy .env.example .env
mysql -u root < database/schema.sql
mysql -u root rap_chieu_phim_mini < database/seed.sql
php -S localhost:8090
```

*(Tùy chọn quyền tối thiểu)*: Chạy `database/tai-khoan.sql` bằng tài khoản `root` rồi đổi `DB_USERNAME=cinemini_app` trong `.env`.

## Tài khoản thử (Mật khẩu chung: `matkhau123`)
| Vai trò | Email | Quyền hạn |
|---|---|---|
| Quản trị viên | `admin@cinemini.vn` | Quản lý phim, suất chiếu, thống kê, soát vé |
| Nhân viên soát vé | `soatve@cinemini.vn` | Quét QR & soát vé tại cửa |
| Khách hàng | `lan@cinemini.vn`, `an@cinemini.vn` | Chọn ghế, giữ ghế 10 phút, đặt vé, xem vé QR |

## Bảng chức năng – URL
| Chức năng | URL |
|---|---|
| Lịch chiếu rạp mini | `/index.php` |
| Danh sách 30 phim (Tìm, lọc, phân trang) | `/phim.php` |
| Chi tiết phim & suất chiếu | `/chi-tiet-phim.php?id=1` |
| Sơ đồ chọn ghế & giữ ghế 10 phút | `/chon-ghe.php?suat_id=1` |
| Vé điện tử QR của tôi | `/ve-cua-toi.php` |
| Trang soát vé camera QR | `/soat-ve.php` |
| Quản trị phim & suất chiếu | `/quan-tri.php` |
| Thống kê doanh thu (Chart.js) | `/thong-ke.php` |
