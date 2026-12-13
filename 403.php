<?php
declare(strict_types=1);
http_response_code(403);
$tieuDe = '403 - Không có quyền truy cập';
require __DIR__ . '/inc/header.php';
?>
<main class="container py-5 text-center">
  <div class="cm-panel mx-auto" style="max-width:520px;">
    <h1 class="h2 fw-bold text-danger mb-2">403 — Truy cập bị từ chối</h1>
    <p class="text-muted mb-4">Tài khoản của bạn không có quyền thực hiện thao tác hoặc truy cập trang này.</p>
    <a href="index.php" class="btn btn-primary">Quay về Lịch chiếu</a>
  </div>
</main>
<?php require __DIR__ . '/inc/footer.php'; ?>
