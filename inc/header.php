<?php
declare(strict_types=1);

$tieuDe ??= 'CineMini';
$trang  ??= '';
$nd = nguoiDung();

$menu = [
    'index' => ['url' => 'index.php', 'label' => 'Phim & Lịch chiếu'],
    'phim'  => ['url' => 'phim.php', 'label' => 'Kho phim'],
];

if ($nd !== null) {
    $menu['ve-cua-toi'] = ['url' => 've-cua-toi.php', 'label' => 'Vé của tôi'];
}
if (laNhanVienSoatVe()) {
    $menu['soat-ve'] = ['url' => 'soat-ve.php', 'label' => 'Soát vé QR'];
}
if (laQuanTri()) {
    $menu['quan-tri'] = ['url' => 'quan-tri.php', 'label' => 'Quản trị rạp'];
    $menu['thong-ke'] = ['url' => 'thong-ke.php', 'label' => 'Thống kê'];
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($tieuDe) ?> | CineMini - Xem là mê</title>
  <meta name="description" content="Hệ thống đặt vé xem phim trực tuyến phong cách Dark Cinema có chọn ghế và vé điện tử QR - CineMini.">
  <meta name="csrf-token" content="<?= csrfToken() ?>">
  <link rel="icon" type="image/jpeg" href="img/logo-cinema.jpg">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <?php $cssVer = file_exists(__DIR__ . '/../css/style.css') ? filemtime(__DIR__ . '/../css/style.css') : time(); ?>
  <link rel="stylesheet" href="css/style.css?v=<?= $cssVer ?>">
</head>
<body class="d-flex flex-column min-vh-100">
  <header class="cm-header">
    <div class="container d-flex align-items-center justify-content-between gap-3 flex-wrap py-2">
      <a href="index.php" class="cm-brand text-decoration-none">
        <img src="img/logo-cinema.jpg" alt="Logo CI NÊ MA" class="cm-brand__logo">
        <span class="cm-brand__text">
          <span class="cm-brand__name">CI NÊ MA</span>
          <span class="cm-brand__sub">Xem là mê</span>
        </span>
      </a>

      <button type="button" class="cm-menu-btn btn btn-outline-light btn-sm d-lg-none" id="cm-menu-toggle" aria-expanded="false" aria-controls="cm-nav">
        Menu
      </button>

      <nav id="cm-nav" class="cm-nav" aria-label="Điều hướng chính">
        <ul class="cm-nav__list list-unstyled mb-0">
          <?php foreach ($menu as $k => $item): ?>
            <li>
              <a href="<?= e($item['url']) ?>"
                 class="cm-nav__link <?= $trang === $k ? 'is-active' : '' ?>"
                 <?= $trang === $k ? 'aria-current="page"' : '' ?>>
                <?= e($item['label']) ?>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </nav>

      <div class="d-flex align-items-center gap-2">
        <span class="cm-lang-pill d-none d-sm-inline-flex align-items-center gap-1" aria-label="Ngôn ngữ Tiếng Việt">
          <span class="cm-lang-dot"></span> VIE
        </span>
        <?php if ($nd === null): ?>
          <a href="dang-nhap.php" class="btn btn-outline-light btn-sm">Đăng nhập</a>
          <a href="dang-ky.php" class="btn cm-btn-orange btn-sm">Đăng ký</a>
        <?php else: ?>
          <a href="doi-mat-khau.php" class="cm-user-pill d-none d-md-inline-flex align-items-center gap-2 text-decoration-none" title="Đổi mật khẩu">
            <span class="cm-user-pill__avatar"><?= e(mb_strtoupper(mb_substr($nd['ho_ten'], 0, 1))) ?></span>
            <span><?= e($nd['ho_ten']) ?></span>
          </a>
          <form method="post" action="dang-xuat.php" class="m-0">
            <?= csrfField() ?>
            <button type="submit" class="btn btn-outline-light btn-sm">Đăng xuất</button>
          </form>
        <?php endif; ?>
      </div>
    </div>
  </header>
