<?php
/**
 * chi-tiet-phim.php — Chi tiết bộ phim (Dark Cinema) và danh sách suất chiếu.
 */

declare(strict_types=1);

require __DIR__ . '/inc/config.php';

use App\Data\KhoPhim;
use App\Data\KhoRap;

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$khoPhim = new KhoPhim(db());
$p = $id ? $khoPhim->timTheoId($id) : null;

if ($p === null) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

$khoRap = new KhoRap(db());
$dsSuat = $khoRap->danhSachSuatChieu((int)$p['id']);

$tieuDe = $p['ten'];
$trang  = 'phim';
require __DIR__ . '/inc/header.php';
?>

<section class="gx-detail-hero">
  <div class="gx-detail-hero__bg" style="background-image:url('<?= e($p['poster'] ?: '') ?>');"></div>
  <div class="container gx-detail-hero__content">
    <nav aria-label="Breadcrumb" class="small text-cm-muted mb-3">
      <a href="index.php" class="text-cm-muted text-decoration-none">Trang chủ</a> /
      <a href="phim.php" class="text-cm-muted text-decoration-none">Kho phim</a> /
      <span class="text-white"><?= e($p['ten']) ?></span>
    </nav>

    <div class="row g-4 align-items-center">
      <div class="col-md-3 col-sm-5">
        <img src="<?= e($p['poster'] ?: '') ?>" alt="Poster <?= e($p['ten']) ?>"
             class="img-fluid rounded-3 shadow-lg w-100 border border-secondary"
             style="aspect-ratio:2/3;object-fit:cover;">
      </div>
      <div class="col-md-9 col-sm-7">
        <div class="d-flex align-items-center flex-wrap gap-2 mb-2">
          <span class="cm-age-tag"><?= e($p['do_tuoi']) ?></span>
          <a href="phim.php?tl=<?= (int)$p['the_loai_id'] ?>" class="badge bg-dark border border-secondary text-white text-decoration-none">
            <?= e($p['ten_the_loai']) ?>
          </a>
          <span class="badge <?= $p['trang_thai'] === 'dang_chieu' ? 'bg-success' : 'bg-secondary' ?>">
            <?= $p['trang_thai'] === 'dang_chieu' ? 'Đang chiếu' : 'Sắp chiếu' ?>
          </span>
        </div>

        <h1 class="h2 fw-bold text-uppercase mb-3"><?= e($p['ten']) ?></h1>
        <div class="mb-4 text-light" style="max-width:740px;line-height:1.7;">
          <?= nl2br(e((string)$p['mo_ta'])) ?>
        </div>

        <dl class="row small mb-4 g-2">
          <dt class="col-sm-3 col-lg-2 text-cm-muted">Đạo diễn</dt>
          <dd class="col-sm-9 col-lg-10 mb-0"><?= e($p['dao_dien']) ?></dd>
          <dt class="col-sm-3 col-lg-2 text-cm-muted">Diễn viên</dt>
          <dd class="col-sm-9 col-lg-10 mb-0"><?= e($p['dien_vien'] ?: 'Đang cập nhật') ?></dd>
          <dt class="col-sm-3 col-lg-2 text-cm-muted">Thời lượng</dt>
          <dd class="col-sm-9 col-lg-10 mb-0"><?= (int)$p['thoi_luong'] ?> phút</dd>
          <dt class="col-sm-3 col-lg-2 text-cm-muted">Khởi chiếu</dt>
          <dd class="col-sm-9 col-lg-10 mb-0"><?= e(date('d/m/Y', strtotime($p['ngay_khoi_chieu']))) ?></dd>
          <?php if (!empty($dsSuat)): ?>
            <?php $giaTu = min(array_map(fn($s) => (int)$s['gia_co_ban'], $dsSuat)); ?>
            <dt class="col-sm-3 col-lg-2 text-cm-muted">Giá vé từ</dt>
            <dd class="col-sm-9 col-lg-10 mb-0 fw-bold" style="color:var(--cm-orange);"><?= e(vnd($giaTu)) ?></dd>
          <?php endif; ?>
        </dl>

        <?php if (!empty($dsSuat)): ?>
          <a href="#suat-chieu" class="btn cm-btn-orange px-4 py-2">
            <i class="bi bi-ticket-perforated-fill me-1"></i> Đặt vé ngay
          </a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<main class="container py-4 pb-5">
  <nav class="cm-stepper" aria-label="Quy trình đặt vé">
    <div class="cm-step is-done">
      <span class="cm-step__circle"><i class="bi bi-check-lg"></i></span>
      <span class="cm-step__label">Trang chủ</span>
    </div>
    <div class="cm-step is-active">
      <span class="cm-step__circle">2</span>
      <span class="cm-step__label">Chọn phim</span>
    </div>
    <div class="cm-step">
      <span class="cm-step__circle">3</span>
      <span class="cm-step__label">Đặt vé</span>
    </div>
    <div class="cm-step">
      <span class="cm-step__circle">4</span>
      <span class="cm-step__label">Thanh toán</span>
    </div>
  </nav>

  <section id="suat-chieu" class="cm-panel">
    <div class="gx-section-header mb-3">
      <h2 class="gx-section-title">Chọn Suất Chiếu</h2>
    </div>

    <?php if (empty($dsSuat)): ?>
      <div class="text-center py-4">
        <p class="text-cm-muted mb-3">Phim hiện chưa có suất chiếu mở bán.</p>
        <a href="index.php#lich-chieu" class="btn cm-btn-orange btn-sm">Xem lịch chiếu các phim khác</a>
      </div>
    <?php else: ?>
      <div class="d-flex flex-wrap gap-3">
        <?php foreach ($dsSuat as $sc): ?>
          <?php $con = max(0, (int)$sc['tong_ghe'] - (int)$sc['da_ban']); ?>
          <?php if ($con > 0): ?>
            <a href="chon-ghe.php?suat_id=<?= (int)$sc['id'] ?>" class="gx-showtime-btn" style="min-width:165px;padding:12px 16px;">
              <span class="gx-showtime-btn__time"><?= e(date('H:i', strtotime($sc['bat_dau']))) ?> &bull; <?= e(date('d/m', strtotime($sc['bat_dau']))) ?></span>
              <span class="gx-showtime-btn__meta mt-1"><?= e($sc['ten_phong']) ?> &bull; <?= e(vnd((int)$sc['gia_co_ban'])) ?></span>
              <span class="badge bg-warning text-dark mt-2">Còn <?= $con ?>/<?= (int)$sc['tong_ghe'] ?> ghế</span>
            </a>
          <?php else: ?>
            <span class="gx-showtime-btn opacity-50" style="min-width:165px;padding:12px 16px;">
              <span class="gx-showtime-btn__time"><?= e(date('H:i', strtotime($sc['bat_dau']))) ?> &bull; <?= e(date('d/m', strtotime($sc['bat_dau']))) ?></span>
              <span class="gx-showtime-btn__meta mt-1"><?= e($sc['ten_phong']) ?> &bull; Hết vé</span>
            </span>
          <?php endif; ?>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>
</main>
<?php require __DIR__ . '/inc/footer.php'; ?>
