<?php
declare(strict_types=1);
require __DIR__ . '/../inc/config.php';

use App\Services\DatVeService;

set_exception_handler(function (Throwable $e): void {
    error_log((string)$e);
    traJson(['loi' => 'Lỗi máy chủ'], 500);
});

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    traJson(['loi' => 'Chỉ chấp nhận POST'], 405, ['Allow' => 'POST']);
}

if (!daDangNhap()) {
    traJson(['loi' => 'Vui lòng đăng nhập để soát vé'], 401);
}

if (!laNhanVienSoatVe()) {
    ghiLogBaoMat('cam_truy_cap', ['trang' => $_SERVER['REQUEST_URI'] ?? '']);
    traJson(['loi' => 'Bạn không có quyền soát vé'], 403);
}

$body = json_decode(file_get_contents('php://input') ?: '', true);
if (!is_array($body)) {
    traJson(['loi' => 'JSON không hợp lệ'], 400);
}

$suatId = filter_var($body['suat_id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$maVe   = is_string($body['ma_ve'] ?? null) ? trim($body['ma_ve']) : '';

if (!$suatId || $maVe === '') {
    traJson(['loi' => 'Thiếu suat_id hoặc ma_ve'], 422);
}

$dv = new DatVeService(db());
traJson($dv->soatVe($suatId, $maVe, (int)idNguoiDung()), 200);
