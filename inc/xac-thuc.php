<?php
/**
 * inc/xac-thuc.php
 * Quản lý xác thực, phân quyền RBAC (khach_hang, nhan_vien_soat_ve, quan_tri) và chống brute-force.
 */

declare(strict_types=1);

function nguoiDung(): ?array
{
    static $cache = null;
    static $daDoc = false;

    if ($daDoc) {
        return $cache;
    }

    $uid = filter_var($_SESSION['uid'] ?? null, FILTER_VALIDATE_INT);
    if (!$uid) {
        $daDoc = true;
        return null;
    }

    try {
        $st = db()->prepare('SELECT id, email, ho_ten, vai_tro, so_dien_thoai FROM nguoi_dung WHERE id = ?');
        $st->execute([$uid]);
        $nd = $st->fetch();
        if ($nd === false) {
            unset($_SESSION['uid']);
            $cache = null;
        } else {
            $cache = $nd;
        }
    } catch (Throwable $e) {
        error_log('Auth error: ' . $e->getMessage());
        $cache = null;
    }

    $daDoc = true;
    return $cache;
}

function daDangNhap(): bool
{
    return nguoiDung() !== null;
}

function idNguoiDung(): ?int
{
    $nd = nguoiDung();
    return $nd !== null ? (int)$nd['id'] : null;
}

function laQuanTri(): bool
{
    $nd = nguoiDung();
    return $nd !== null && ($nd['vai_tro'] ?? '') === 'quan_tri';
}

function laNhanVienSoatVe(): bool
{
    $nd = nguoiDung();
    return $nd !== null && in_array($nd['vai_tro'] ?? '', ['nhan_vien_soat_ve', 'quan_tri'], true);
}

function yeuCauDangNhap(): void
{
    if (!daDangNhap()) {
        flash('Vui lòng đăng nhập để tiếp tục.');
        header('Location: dang-nhap.php');
        exit;
    }
}

function yeuCauQuyen(string|array $vaiTro): void
{
    $ds = is_array($vaiTro) ? $vaiTro : [$vaiTro];
    if (!daDangNhap()) {
        flash('Vui lòng đăng nhập để truy cập trang này.');
        header('Location: dang-nhap.php');
        exit;
    }
    $nd = nguoiDung();
    if (!in_array($nd['vai_tro'] ?? '', $ds, true)) {
        ghiLogBaoMat('cam_truy_cap', [
            'trang'   => $_SERVER['REQUEST_URI'] ?? '',
            'vai_tro' => $nd['vai_tro'] ?? 'khach',
        ]);
        http_response_code(403);
        require __DIR__ . '/../403.php';
        exit;
    }
}

function dangNhap(int $uid): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_regenerate_id(true);
    }
    $_SESSION['uid'] = $uid;
    $_SESSION['hoat_dong'] = time();
}

function dangXuat(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires'  => time() - 3600,
            'path'     => $p['path'] ?? '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_destroy();
    }
}

function soLanSai(string $email): int
{
    $st = db()->prepare('SELECT COUNT(*) FROM dang_nhap_sai WHERE email = ? AND thoi_gian > NOW() - INTERVAL 15 MINUTE');
    $st->execute([$email]);
    return (int)$st->fetchColumn();
}

function ghiLanSai(string $email): void
{
    $ip = $_SERVER['REMOTE_ADDR'] ?? '-';
    db()->prepare('INSERT INTO dang_nhap_sai (email, ip, thoi_gian) VALUES (?, ?, NOW())')->execute([$email, $ip]);
    ghiLogBaoMat('dang_nhap_sai', ['email' => $email]);
}
