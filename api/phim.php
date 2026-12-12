<?php
declare(strict_types=1);
require __DIR__ . '/../inc/config.php';

use App\Data\KhoPhim;

set_exception_handler(function (Throwable $e): void {
    error_log((string)$e);
    traJson(['loi' => 'Lỗi máy chủ'], 500);
});

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    traJson(['loi' => 'Phương thức không được hỗ trợ'], 405, ['Allow' => 'GET']);
}

$kho = new KhoPhim(db());

if (isset($_GET['id'])) {
    $id = filter_var($_GET['id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if (!$id) {
        traJson(['loi' => 'ID phim không hợp lệ'], 400);
    }
    $phim = $kho->timTheoId($id);
    if ($phim === null) {
        traJson(['loi' => 'Không tìm thấy phim'], 404);
    }
    traJson(['thanh_cong' => true, 'du_lieu' => $phim]);
}

$q = trim(chuoi($_GET['q'] ?? ''));
$tl = filter_var($_GET['tl'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$ds = $kho->trang(['q' => $q, 'tl' => $tl ?: null], 'moi', 20, 0);
traJson(['thanh_cong' => true, 'du_lieu' => $ds]);
