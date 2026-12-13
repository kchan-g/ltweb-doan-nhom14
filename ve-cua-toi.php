<?php
/**
 * ve-cua-toi.php — Danh sách vé điện tử QR cá nhân (Dark Cinema giống video demo).
 */

declare(strict_types=1);

require __DIR__ . '/inc/config.php';
yeuCauDangNhap();

use App\Data\KhoRap;

$khoRap = new KhoRap(db());
$dsVe = $khoRap->veCuaNguoiDung((int)idNguoiDung());
$tb = flash();

$tieuDe = 'Vé điện tử QR của tôi';
$trang  = 've-cua-toi';
require __DIR__ . '/inc/header.php';
?>
<main class="container py-4 pb-5">
  <nav class="cm-stepper" aria-label="Quy trình đặt vé">
    <div class="cm-step is-done">
      <span class="cm-step__circle"><i class="bi bi-check-lg"></i></span>
      <span class="cm-step__label">Trang chủ</span>
    </div>
    <div class="cm-step is-done">
      <span class="cm-step__circle"><i class="bi bi-check-lg"></i></span>
      <span class="cm-step__label">Chọn phim</span>
    </div>
    <div class="cm-step is-done">
      <span class="cm-step__circle"><i class="bi bi-check-lg"></i></span>
      <span class="cm-step__label">Đặt vé</span>
    </div>
    <div class="cm-step is-active">
      <span class="cm-step__circle">4</span>
      <span class="cm-step__label">Thanh toán &amp; Vé QR</span>
    </div>
  </nav>

  <div class="gx-section-header">
    <div>
      <h1 class="gx-section-title mb-1">Vé Điện Tử QR Của Tôi</h1>
      <p class="small text-cm-muted mb-0">Xuất trình mã QR cho nhân viên soát vé tại cửa phòng chiếu.</p>
    </div>
    <a href="index.php" class="btn cm-btn-orange btn-sm px-3">Đặt thêm vé</a>
  </div>

  <?php if ($tb): ?>
    <div class="alert alert-success" role="status"><?= e($tb) ?></div>
  <?php endif; ?>

  <?php if (empty($dsVe)): ?>
    <div class="cm-panel text-center py-5">
      <p class="fw-semibold mb-2">Bạn chưa đặt vé nào.</p>
      <a href="index.php" class="btn cm-btn-orange btn-sm">Xem lịch chiếu ngay</a>
    </div>
  <?php else: ?>
    <div class="ticket-grid">
      <?php foreach ($dsVe as $v): ?>
        <?php
          $daSoat = $v['da_soat_luc'] !== null;
          $choThanhToan = ($v['trang_thai_don'] ?? 'da_thanh_toan') === 'cho_thanh_toan';
        ?>
        <article class="eticket">
          <div class="eticket__header">
            <span class="fw-bold small text-truncate text-uppercase"><?= e($v['ten_phim']) ?></span>
            <?php if ($choThanhToan): ?>
              <span class="badge bg-warning text-dark">Chờ thanh toán</span>
            <?php else: ?>
              <span class="badge <?= $daSoat ? 'bg-secondary' : 'bg-success' ?>">
                <?= $daSoat ? 'Đã vào rạp' : 'Đã xác nhận' ?>
              </span>
            <?php endif; ?>
          </div>

          <div class="eticket__body">
            <?php if ($choThanhToan): ?>
              <div class="eticket__qr text-center text-dark small fw-semibold" style="font-size:0.72rem;">
                Quét VietQR để mở khóa vé
              </div>
            <?php else: ?>
              <div class="eticket__qr" data-qr-code="<?= e($v['ma_ve']) ?>" aria-label="Mã QR vé <?= e($v['ma_ghe']) ?>"></div>
            <?php endif; ?>
            <div class="flex-grow-1">
              <div class="small text-cm-muted"><?= e($v['ten_phong']) ?></div>
              <div class="fw-bold mb-2">
                <?= e(date('H:i', strtotime($v['bat_dau']))) ?> &bull; <?= e(date('d/m/Y', strtotime($v['bat_dau']))) ?>
              </div>
              <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge fs-6" style="background:var(--cm-orange-btn);">Ghế <?= e($v['ma_ghe']) ?></span>
                <span class="small fw-semibold"><?= e($v['ten_hang']) ?></span>
              </div>
              <div class="small text-cm-muted">Giá vé: <strong class="text-white"><?= e(vnd((int)$v['gia_ve'])) ?></strong></div>
              <?php if ($choThanhToan): ?>
                <div class="mt-2">
                  <a href="thanh-toan-vietqr.php?ma_don=<?= e($v['ma_don']) ?>" class="btn cm-btn-orange btn-sm py-1 px-2">
                    Thanh toán VietQR ngay
                  </a>
                </div>
              <?php elseif ($daSoat): ?>
                <div class="small text-success mt-1">Đã soát: <?= e(date('H:i d/m', strtotime($v['da_soat_luc']))) ?></div>
              <?php endif; ?>
            </div>
          </div>

          <div class="eticket__footer">
            <span class="text-cm-muted">Đơn: <strong class="text-white"><?= e($v['ma_don']) ?></strong></span>
            <code class="small" style="color:var(--cm-orange);"><?= $choThanhToan ? 'CHỜ XÁC NHẬN' : e($v['ma_ve']) ?></code>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</main>
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script type="module" src="js/ve-qr.js"></script>
<?php require __DIR__ . '/inc/footer.php'; ?>
