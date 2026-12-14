# CI NÊ MA — Hệ thống Bán vé Rạp phim Mini & Vé điện tử QR (LTW08)

Hệ thống đặt vé xem phim trực tuyến Laravel MVC cho phép khách chọn phim, chọn suất chiếu, giữ ghế tạm thời 10 phút trên sơ đồ trực quan theo thời gian thực, thanh toán trực tuyến qua VietQR (xác nhận tự động bằng Webhook), phát hành vé điện tử QR và soát vé bằng camera tại cổng.

---

## 1. Địa chỉ bản triển khai

- **Production (Render):** https://cinema-ltweb-doan-nhom14.onrender.com/
- **Local (mặc định):** `http://127.0.0.1:8000` (qua `php artisan serve`)

---

## 2. Công nghệ, Framework & Phiên bản

| Thành phần | Phiên bản / Chi tiết |
|---|---|
| Ngôn ngữ | PHP `^8.3` (môi trường phát triển `8.3.33`, container `php:8.3-apache`) |
| Backend Framework | Laravel Framework `13.46.0` (`laravel/framework: ^13.17`) |
| Cơ sở dữ liệu | MySQL (InnoDB; hỗ trợ Aiven MySQL SSL khi triển khai) |
| Giao diện & CSS | Bootstrap `5.3.3`, Bootstrap Icons, CSS Grid |
| Thư viện JavaScript | `qrcodejs@1.0.0` (sinh mã QR vé), `html5-qrcode@2.3.8` (quét QR camera), `Chart.js@4.4.4` (biểu đồ thống kê) |
| Build & Testing | Vite `8.0.0`, PHPUnit `12.5.12` |

---

## 3. Tài khoản thử theo từng vai trò

Tài khoản mẫu được tạo sẵn qua `DatabaseSeeder` (mật khẩu dùng chung: **`matkhau123`**):

| Vai trò (`vai_tro`) | Email | Mật khẩu | Phạm vi truy cập chính |
|---|---|---|---|
| Quản trị (`quan_tri`) | `admin@cinemini.vn` | `matkhau123` | Toàn quyền: Quản trị phim/suất/phòng/ghế, Thống kê, Soát vé, Đặt vé |
| Ban tổ chức (`ban_to_chuc`) | `btc@cinemini.vn` | `matkhau123` | Quản trị (`/quan-tri`), Thống kê (`/thong-ke`), Soát vé (`/soat-ve`) |
| Nhân viên soát vé (`nhan_vien_soat_ve`) | `soatve@cinemini.vn` | `matkhau123` | Trang soát vé QR tại cổng (`/soat-ve`), API soát vé (`/api/soat-ve`) |
| Khách hàng (`khach_hang`) | `lan@cinemini.vn` | `matkhau123` | Đặt vé, chọn/giữ ghế, thanh toán VietQR, xem Vé của tôi (`/ve-cua-toi`) |

---

## 4. Bảng chức năng – URL

| Nhóm chức năng | Mô tả | Method & URL | Quyền truy cập |
|---|---|---|---|
| Trang chủ | Banner phim hot, lịch chiếu & thanh Mua Vé Nhanh | `GET /` | Công khai |
| Kho phim | Danh sách 30 phim, tìm kiếm, lọc theo thể loại/trạng thái | `GET /phim` | Công khai |
| Chi tiết phim | Thông tin phim & lịch suất chiếu theo ngày | `GET /phim/{id}` | Công khai |
| Xác thực | Đăng nhập, đăng ký tài khoản mới | `GET /dang-nhap`, `GET /dang-ky` | Khách (`guest`) |
| Tài khoản | Đổi mật khẩu, đăng xuất | `GET /doi-mat-khau`, `POST /dang-xuat` | Đã đăng nhập |
| Sơ đồ ghế | Hiển thị sơ đồ ghế (Standard / VIP / Ghế đôi) & đếm ngược 10 phút | `GET /chon-ghe/{suatId}` | Công khai (xem) / Đã đăng nhập (giữ ghế) |
| API Sơ đồ & Giữ ghế | Polling trạng thái ghế mỗi 4 giây; giữ/bỏ giữ tối đa 6 ghế | `GET /api/so-do-ghe`, `POST\|DELETE /api/giu-ghe` | Đã đăng nhập (với giữ ghế) |
| Đặt vé & VietQR | Tạo đơn vé, hiển thị mã VietQR, kiểm tra trạng thái thanh toán | `POST /dat-ve`, `GET /thanh-toan-vietqr/{maDon}`, `GET /api/kiem-tra-thanh-toan` | Đã đăng nhập |
| Webhook thanh toán | Nhận thông báo chuyển khoản SePay/VietQR tự động (miễn CSRF, xác thực `Apikey`) | `POST /api/webhook-vietqr` | Hệ thống cổng thanh toán |
| Vé của tôi | Xem vé điện tử kèm mã QR, thanh toán tiếp hoặc hủy đơn chờ | `GET /ve-cua-toi`, `POST /don-ve/{maDon}/huy` | Đã đăng nhập |
| Soát vé QR | Quét QR bằng camera (`html5-qrcode`) hoặc nhập mã thủ công, lịch sử quét | `GET /soat-ve`, `POST /api/soat-ve` | `quan_tri`, `ban_to_chuc`, `nhan_vien_soat_ve` |
| Quản trị rạp | CRUD Phim (upload poster), Thể loại, Suất chiếu, Phòng & Thiết kế lưới ghế | `GET /quan-tri`, `/quan-tri/phim*`, `/quan-tri/the-loai*`, `/quan-tri/suat-chieu*`, `/quan-tri/phong-chieu`, `/quan-tri/bo-cuc-ghe` | `quan_tri`, `ban_to_chuc` |
| Thống kê | KPI doanh thu, số vé bán/đã soát, lọc theo ngày & biểu đồ Chart.js | `GET /thong-ke` | `quan_tri`, `ban_to_chuc` |

---

## 5. Hướng dẫn cài đặt và chạy dự án

### Yêu cầu môi trường
- PHP `>= 8.3` (kèm extension `pdo_mysql`, `gd`, `mbstring`, `zip`, `bcmath`)
- Composer `>= 2.x`
- MySQL `>= 8.0` (hoặc MariaDB tương thích)

### Các bước cài đặt (Local)

```bash
# 1. Clone mã nguồn
git clone https://github.com/kchan-g/ltweb-doan-nhom14.git
cd ltweb-doan-nhom14

# 2. Cài đặt thư viện PHP
composer install

# 3. Tạo file cấu hình môi trường & khóa ứng dụng
cp .env.example .env
php artisan key:generate
```

*(Trên Windows PowerShell, thay `cp .env.example .env` bằng `Copy-Item .env.example .env`.)*

Mở file `.env` và cập nhật thông số kết nối MySQL (tạo sẵn database `rap_chieu_phim_mini_laravel`):

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=rap_chieu_phim_mini_laravel
DB_USERNAME=root
DB_PASSWORD=
```

*(Tùy chọn: cấu hình thêm `VIETQR_BANK_ID`, `VIETQR_ACCOUNT_NO`, `VIETQR_ACCOUNT_NAME`, `VIETQR_WEBHOOK_SECRET` và thông số `MAIL_*` nếu muốn kiểm thử thanh toán VietQR và gửi email vé điện tử.)*

```bash
# 4. Khởi tạo bảng và nạp dữ liệu mẫu (4 vai trò, 30 phim, phòng chiếu, suất chiếu)
php artisan migrate --seed

# 5. Khởi chạy server phát triển
php artisan serve
```

Sau đó truy cập: `http://127.0.0.1:8000` (hoặc qua Virtual Host của Laragon).

### Chạy kiểm thử tự động (PHPUnit)

```bash
php artisan test
```

### Triển khai bằng Docker (Render)

Dự án đi kèm sẵn [Dockerfile](Dockerfile) và [docker/start.sh](docker/start.sh) dùng `php:8.3-apache`, tự động cấu hình `PORT`, xóa cache cấu hình và chạy `php artisan migrate --force` khi khởi động container.
