<?php
/**
 * api/webhook-vietqr.php — Webhook nhận thông báo chuyển khoản tự động từ cổng VietQR (Casso/SePay/PayOS).
 * Xác thực bằng header X-Webhook-Secret hoặc Authorization: Bearer <VIETQR_WEBHOOK_SECRET>.
 */

declare(strict_types=1);

define('BO_QUA_CSRF_SESSION', true);
require __DIR__ . '/../inc/config.php';

use App\Services\DatVeService;

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    traJson(['loi' => 'Chỉ hỗ trợ phương thức POST.'], 405);
}

$secret = trim((string)($_ENV['VIETQR_WEBHOOK_SECRET'] ?? ''));
$headerSecret = trim((string)($_SERVER['HTTP_X_WEBHOOK_SECRET'] ?? ''));
$authHeader = trim((string)($_SERVER['HTTP_AUTHORIZATION'] ?? ''));
if ($headerSecret === '' && stripos($authHeader, 'Bearer ') === 0) {
    $headerSecret = trim(substr($authHeader, 7));
}

if ($secret === '' || $headerSecret === '' || !hash_equals($secret, $headerSecret)) {
    ghiLogBaoMat('cam_truy_cap', ['trang' => $_SERVER['REQUEST_URI'] ?? '', 'ly_do' => 'webhook_secret_sai']);
    traJson(['loi' => 'Webhook secret không hợp lệ.'], 401);
}

$raw = file_get_contents('php://input') ?: '';
$body = json_decode($raw, true);
if (!is_array($body)) {
    $body = $_POST;
}

$maDon = trim((string)($body['ma_don'] ?? ''));
// Hỗ trợ tự tách mã đơn dạng CM-YYYYMMDD-XXXXXX từ nội dung chuyển khoản (content / description)
if ($maDon === '') {
    $noiDung = (string)($body['content'] ?? $body['description'] ?? '');
    if (preg_match('/CM-\d{8}-[A-F0-9]{6}/i', $noiDung, $m)) {
        $maDon = strtoupper($m[0]);
    }
}

$soTien = isset($body['so_tien']) ? (int)$body['so_tien'] : (isset($body['amount']) ? (int)$body['amount'] : null);

$dv = new DatVeService(db());
$kq = $dv->xacNhanThanhToanVietQR($maDon, $soTien);

if (!$kq['thanh_cong']) {
    traJson(['thanh_cong' => false, 'loi' => $kq['thong_bao']], 400);
}

traJson([
    'thanh_cong' => true,
    'ma_don'     => $maDon,
    'thong_bao'  => $kq['thong_bao'],
]);
