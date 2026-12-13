<?php
declare(strict_types=1);
http_response_code(500);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>500 - Lỗi hệ thống | CineMini</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center min-vh-100">
  <main class="container text-center">
    <div class="bg-white border rounded p-4 mx-auto" style="max-width:480px;">
      <h1 class="h3 fw-bold text-danger mb-2">500 — Sự cố hệ thống</h1>
      <p class="text-muted mb-3">Xin lỗi, máy chủ đang gặp sự cố tạm thời. Vui lòng thử lại sau ít phút.</p>
      <a href="index.php" class="btn btn-primary btn-sm">Tải lại trang chủ</a>
    </div>
  </main>
</body>
</html>
