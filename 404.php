<?php
declare(strict_types=1);
http_response_code(404);
$tieuDe = '404 - Không tìm thấy trang';
require __DIR__ . '/inc/header.php';
?>
<main class="container py-5 text-center">
  <div class="cm-panel mx-auto" style="max-width:520px;">
    <h1 class="h2 fw-bold mb-2">404 — Không tìm thấy nội dung</h1>
    <p class="text-muted mb-4">Phim, suất chiếu hoặc đường dẫn bạn yêu cầu không tồn tại.</p>
    <a href="index.php" class="btn btn-primary">Về trang chủ</a>
  </div>
</main>
<?php require __DIR__ . '/inc/footer.php'; ?>
