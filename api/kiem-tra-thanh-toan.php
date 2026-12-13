<?php
/**
 * api/kiem-tra-thanh-toan.php — API kiểm tra trạng thái thanh toán VietQR của đơn hàng.
 */

declare(strict_types=1);

require __DIR__ . '/../inc/config.php';

if (!daDangNhap()) {
    traJson(['loi' => 'Vui lòng đăng nhập.'], 401);
}

$maDon = trim(chuoi($_GET['ma_don'] ?? ''));
if ($maDon === '') {
    traJson(['loi' => 'Thiếu mã đơn hàng.'], 400);
}

$st = db()->prepare("SELECT ma_don, trang_thai, tong_tien FROM don_ve WHERE ma_don = ? AND nguoi_dung_id = ?");
$st->execute([$maDon, (int)idNguoiDung()]);
$don = $st->fetch();

if ($don === false) {
    traJson(['loi' => 'Không tìm thấy đơn hàng.'], 404);
}

traJson([
    'ma_don'     => $don['ma_don'],
    'trang_thai' => $don['trang_thai'],
    'tong_tien'  => (int)$don['tong_tien'],
]);
