<?php
/**
 * inc/db.php
 * Kết nối MySQL/MariaDB qua PDO (cấu hình từ .env, múi giờ +07:00).
 */

declare(strict_types=1);

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $host   = $_ENV['DB_HOST'] ?? '127.0.0.1';
        $port   = $_ENV['DB_PORT'] ?? '3306';
        $dbname = $_ENV['DB_DATABASE'] ?? 'rap_chieu_phim_mini';
        $user   = $_ENV['DB_USERNAME'] ?? 'root';
        $pass   = $_ENV['DB_PASSWORD'] ?? '';

        $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4";
        try {
            $pdo = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
            $pdo->exec("SET time_zone = '+07:00'");
        } catch (PDOException $e) {
            error_log('DB Error: ' . $e->getMessage());
            http_response_code(500);
            $laApi = str_contains($_SERVER['REQUEST_URI'] ?? '', '/api/')
                  || str_contains($_SERVER['CONTENT_TYPE'] ?? '', 'json');
            if ($laApi) {
                traJson(['loi' => 'Lỗi kết nối cơ sở dữ liệu'], 500);
            }
            if (defined('DEBUG') && DEBUG) {
                echo '<h1>Lỗi kết nối CSDL</h1><p>' . e($e->getMessage()) . '</p>';
            } else {
                require __DIR__ . '/../500.php';
            }
            exit;
        }
    }
    return $pdo;
}
