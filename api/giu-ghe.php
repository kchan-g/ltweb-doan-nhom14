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

$uid = idNguoiDung();
if ($uid === null) {
    traJson(['loi' => 'Vui lòng đăng nhập để giữ ghế'], 401);
}

$body = json_decode(file_get_contents('php://input') ?: '', true);
if (!is_array($body)) {
    traJson(['loi' => 'JSON không hợp lệ'], 400);
}

$suatId = filter_var($body['suat_id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$gheId  = filter_var($body['ghe_id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$hanhDong = is_string($body['hanh_dong'] ?? null) ? $body['hanh_dong'] : 'giu';

if (!$suatId || !$gheId || !in_array($hanhDong, ['giu', 'bo'], true)) {
    traJson(['loi' => 'Tham số không hợp lệ'], 422);
}

$dv = new DatVeService(db());
if ($hanhDong === 'bo') {
    $ok = $dv->boGiuGhe($suatId, $gheId, $uid);
    traJson(['thanh_cong' => $ok, 'thong_bao' => $ok ? 'Đã bỏ giữ ghế.' : 'Ghế không thuộc quyền giữ của bạn.']);
}

$kq = $dv->giuGhe($suatId, $gheId, $uid);
traJson($kq, $kq['thanh_cong'] ? 200 : 409);
