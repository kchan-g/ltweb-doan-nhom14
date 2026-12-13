<?php
declare(strict_types=1);
require __DIR__ . '/../inc/config.php';

use App\Data\KhoRap;

set_exception_handler(function (Throwable $e): void {
    error_log((string)$e);
    traJson(['loi' => 'Lỗi máy chủ'], 500);
});

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    traJson(['loi' => 'Phương thức không được hỗ trợ'], 405, ['Allow' => 'GET']);
}

$suatId = filter_var($_GET['suat_id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$suatId) {
    traJson(['loi' => 'Thiếu hoặc sai mã suất chiếu (suat_id)'], 400);
}

$kho = new KhoRap(db());
$duLieu = $kho->soDoGhe($suatId, idNguoiDung());
if ($duLieu['suat'] === null) {
    traJson(['loi' => 'Không tìm thấy suất chiếu'], 404);
}

traJson([
    'thanh_cong'   => true,
    'suat_id'      => $suatId,
    'giay_con_lai' => $duLieu['giay_con_lai'],
    'ghe'          => $duLieu['ghe'],
]);
