<?php
/**
 * thanh-toan-vietqr.php — Trang thanh toán trực tuyến bằng mã VietQR (chờ xác nhận tự động).
 */

declare(strict_types=1);

require __DIR__ . '/inc/config.php';
yeuCauDangNhap();

use App\Data\KhoRap;
use App\Services\DatVeService;

$maDon = trim(chuoi($_GET['ma_don'] ?? $_POST['ma_don'] ?? ''));
$khoRap = new KhoRap(db());
$don = $maDon !== '' ? $khoRap->timDonTheoMa($maDon, (int)idNguoiDung()) : null;

if ($don === null) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

$loi = '';
// Hỗ trợ nút xác nhận giả lập khi test đồ án (chỉ bật khi APP_DEBUG=true)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['hanh_dong'] ?? '') === 'gia_lap_thanh_toan') {
    if (!DEBUG) {
        http_response_code(403);
        exit('Chức năng giả lập chỉ bật trong môi trường phát triển.');
    }
    $dv = new DatVeService(db());
    $kq = $dv->xacNhanThanhToanVietQR($maDon, (int)$don['tong_tien']);
    if ($kq['thanh_cong']) {
        flash('Thanh toán VietQR thành công! Vé điện tử QR của bạn đã sẵn sàng.');
        header('Location: ve-cua-toi.php');
        exit;
    }
    $loi = $kq['thong_bao'];
    $don = $khoRap->timDonTheoMa($maDon, (int)idNguoiDung()) ?? $don;
}

if ($don['trang_thai'] === 'da_thanh_toan') {
    flash("Đơn #{$maDon} đã thanh toán thành công!");
    header('Location: ve-cua-toi.php');
    exit;
}

$bankId      = trim((string)($_ENV['VIETQR_BANK_ID'] ?? 'MB'));
$accountNo   = trim((string)($_ENV['VIETQR_ACCOUNT_NO'] ?? '0123456789'));
$accountName = trim((string)($_ENV['VIETQR_ACCOUNT_NAME'] ?? 'CINEMINI RAP CHIEU PHIM'));
$soTien      = (int)$don['tong_tien'];
$noiDung     = $don['ma_don'];

$vietQrUrl = sprintf(
    'https://img.vietqr.io/image/%s-%s-compact2.png?amount=%d&addInfo=%s&accountName=%s',
    rawurlencode($bankId),
    rawurlencode($accountNo),
    $soTien,
    rawurlencode($noiDung),
    rawurlencode($accountName)
);

$tb = flash();
$tieuDe = 'Thanh toán VietQR - ' . $don['ma_don'];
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
      <span class="cm-step__label">Thanh toán VietQR</span>
    </div>
  </nav>

  <?php if ($tb): ?>
    <div class="alert alert-info" role="status"><?= e($tb) ?></div>
  <?php endif; ?>
  <?php if ($loi !== ''): ?>
    <div class="alert alert-danger" role="alert"><?= e($loi) ?></div>
  <?php endif; ?>

  <div class="row g-4 justify-content-center">
    <div class="col-lg-5">
      <section class="cm-panel text-center">
        <h1 class="h5 fw-bold text-uppercase mb-1">Quét Mã VietQR</h1>
        <p class="small text-cm-muted mb-3">Dùng ứng dụng Ngân hàng hoặc Ví điện tử quét mã bên dưới</p>

        <div class="bg-white p-3 rounded-3 d-inline-block mb-3 shadow-sm">
          <img src="<?= e($vietQrUrl) ?>" alt="Mã thanh toán VietQR cho đơn <?= e($don['ma_don']) ?>"
               width="280" height="330" style="max-width:100%;height:auto;">
        </div>

        <div id="vietqr-status" class="alert alert-warning py-2 small mb-0" data-ma-don="<?= e($don['ma_don']) ?>">
          <span class="spinner-border spinner-border-sm me-1" aria-hidden="true"></span>
          Đang chờ xác nhận chuyển khoản tự động...
        </div>
      </section>
    </div>

    <div class="col-lg-6">
      <section class="cm-panel h-100 d-flex flex-column justify-content-between">
        <div>
          <h2 class="h5 fw-bold text-uppercase mb-3">Thông Tin Đơn &amp; Chuyển Khoản</h2>
          <dl class="row small mb-4 g-2">
            <dt class="col-sm-5 text-cm-muted">Phim</dt>
            <dd class="col-sm-7 fw-semibold mb-0"><?= e($don['ten_phim']) ?></dd>
            <dt class="col-sm-5 text-cm-muted">Suất chiếu</dt>
            <dd class="col-sm-7 mb-0"><?= e(date('H:i d/m/Y', strtotime($don['bat_dau']))) ?> &bull; <?= e($don['ten_phong']) ?></dd>
            <dt class="col-sm-5 text-cm-muted">Ghế đã giữ</dt>
            <dd class="col-sm-7 fw-bold mb-0" style="color:var(--cm-orange);"><?= e($don['danh_sach_ghe']) ?></dd>
            <dt class="col-sm-5 text-cm-muted">Ngân hàng</dt>
            <dd class="col-sm-7 fw-semibold mb-0"><?= e($bankId) ?></dd>
            <dt class="col-sm-5 text-cm-muted">Số tài khoản</dt>
            <dd class="col-sm-7 mb-0">
              <code class="fs-6 text-white" id="vq-acc"><?= e($accountNo) ?></code>
              <button type="button" class="btn btn-outline-light btn-sm py-0 px-2 ms-1" data-copy-target="vq-acc">Chép</button>
            </dd>
            <dt class="col-sm-5 text-cm-muted">Chủ tài khoản</dt>
            <dd class="col-sm-7 mb-0"><?= e($accountName) ?></dd>
            <dt class="col-sm-5 text-cm-muted">Số tiền</dt>
            <dd class="col-sm-7 fs-5 fw-bold mb-0" style="color:var(--cm-orange);"><?= e(vnd($soTien)) ?></dd>
            <dt class="col-sm-5 text-cm-muted">Nội dung CK</dt>
            <dd class="col-sm-7 mb-0">
              <code class="fs-6" style="color:var(--cm-orange);" id="vq-note"><?= e($noiDung) ?></code>
              <button type="button" class="btn btn-outline-light btn-sm py-0 px-2 ms-1" data-copy-target="vq-note">Chép</button>
            </dd>
          </dl>

          <div class="small text-cm-muted border-top border-secondary border-opacity-25 pt-3">
            Hệ thống kiểm tra trạng thái tự động mỗi 3 giây. Sau khi API Webhook (<code>api/webhook-vietqr.php</code>) nhận giao dịch thành công, vé điện tử QR sẽ được kích hoạt ngay.
          </div>
        </div>

        <div class="d-flex flex-wrap gap-2 mt-4">
          <?php if (DEBUG): ?>
            <form method="post" action="thanh-toan-vietqr.php?ma_don=<?= e($don['ma_don']) ?>" class="m-0">
              <?= csrfField() ?>
              <input type="hidden" name="ma_don" value="<?= e($don['ma_don']) ?>">
              <input type="hidden" name="hanh_dong" value="gia_lap_thanh_toan">
              <button type="submit" class="btn cm-btn-orange btn-sm">
                Giả lập đã chuyển khoản (Test)
              </button>
            </form>
          <?php endif; ?>
          <a href="ve-cua-toi.php" class="btn btn-outline-light btn-sm">Xem danh sách vé của tôi</a>
        </div>
      </section>
    </div>
  </div>
</main>
<script type="module" src="js/vietqr.js"></script>
<?php require __DIR__ . '/inc/footer.php'; ?>
