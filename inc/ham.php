<?php
/**
 * inc/ham.php
 * Các hàm tiện ích dùng chung cho CineMini (e(), chuoi(), vnd(), flash(), traJson(), ghiLogBaoMat()).
 */

declare(strict_types=1);

function e(mixed $v): string
{
    return htmlspecialchars((string)($v ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function chuoi(mixed $v): string
{
    return is_string($v) ? $v : '';
}

function vnd(int|float $so): string
{
    if ($so <= 0) {
        return 'Miễn phí';
    }
    return number_format((float)$so, 0, ',', '.') . ' đ';
}

function flash(?string $thongBao = null): ?string
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if ($thongBao !== null) {
        $_SESSION['flash'] = $thongBao;
        return null;
    }
    $msg = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return is_string($msg) ? $msg : null;
}

function traJson(mixed $duLieu, int $maTrangThai = 200, array $headers = []): void
{
    http_response_code($maTrangThai);
    header('Content-Type: application/json; charset=utf-8');
    foreach ($headers as $k => $v) {
        header("{$k}: {$v}");
    }
    echo json_encode($duLieu, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function ghiLogBaoMat(string $suKien, array $chiTiet = []): void
{
    unset($chiTiet['mat_khau'], $chiTiet['password'], $chiTiet['csrf'], $chiTiet['token']);
    $chiTiet += [
        'ip'  => $_SERVER['REMOTE_ADDR'] ?? '-',
        'uid' => $_SESSION['uid'] ?? null,
    ];
    $json = json_encode($chiTiet, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $dong = date('Y-m-d H:i:s') . " {$suKien} {$json}" . PHP_EOL;
    $dir = __DIR__ . '/../logs';
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
    @file_put_contents($dir . '/bao-mat.log', $dong, FILE_APPEND | LOCK_EX);
}
