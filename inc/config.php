<?php
/**
 * inc/config.php
 * Cấu hình trung tâm CineMini: phpdotenv, múi giờ, header bảo mật CSP, session an toàn, CSRF tập trung.
 */

declare(strict_types=1);

date_default_timezone_set('Asia/Ho_Chi_Minh');

require_once __DIR__ . '/../vendor/autoload.php';

$env = Dotenv\Dotenv::createImmutable(dirname(__DIR__));
$env->safeLoad();
$env->required(['DB_HOST', 'DB_DATABASE', 'DB_USERNAME']);

if (!defined('DEBUG')) {
    define('DEBUG', ($_ENV['APP_DEBUG'] ?? '') === 'true');
}

error_reporting(E_ALL);
ini_set('display_errors', DEBUG ? '1' : '0');
ini_set('log_errors', '1');
$logDir = __DIR__ . '/../logs';
if (!is_dir($logDir)) {
    @mkdir($logDir, 0755, true);
}
ini_set('error_log', $logDir . '/php-error.log');

require_once __DIR__ . '/ham.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/xac-thuc.php';
require_once __DIR__ . '/csrf.php';

header(
    "Content-Security-Policy: default-src 'self'; "
    . "script-src 'self' https://cdn.jsdelivr.net https://unpkg.com; "
    . "style-src 'self' https://cdn.jsdelivr.net https://fonts.googleapis.com; "
    . "font-src 'self' https://fonts.gstatic.com; "
    . "img-src 'self' data: https://images.unsplash.com https://img.vietqr.io; "
    . "object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'"
);
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header_remove('X-Powered-By');

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

if (time() - ($_SESSION['hoat_dong'] ?? time()) > 30 * 60) {
    $_SESSION = [];
    session_regenerate_id(true);
}
$_SESSION['hoat_dong'] = time();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && !defined('BO_QUA_CSRF_SESSION') && !csrfHopLe()) {
    ghiLogBaoMat('csrf_sai', ['trang' => $_SERVER['REQUEST_URI'] ?? '']);
    $loi = 'Trang đã hết hạn, hãy tải lại trang rồi gửi lại.';
    $laApi = str_contains($_SERVER['CONTENT_TYPE'] ?? '', 'json')
          || str_contains($_SERVER['REQUEST_URI'] ?? '', '/api/');
    if ($laApi) {
        traJson(['loi' => $loi], 403);
    }
    http_response_code(403);
    exit($loi);
}

set_exception_handler(function (Throwable $e): void {
    error_log((string)$e);
    http_response_code(500);
    if (DEBUG) {
        echo '<pre>' . e((string)$e) . '</pre>';
    } else {
        require __DIR__ . '/../500.php';
    }
});
