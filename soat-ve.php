<?php
/**
 * soat-ve.php — Trang soát vé điện tử QR tại cửa (Nhân viên soát vé / Quản trị viên).
 */

declare(strict_types=1);

require __DIR__ . '/inc/config.php';
yeuCauQuyen(['nhan_vien_soat_ve', 'quan_tri']);

use App\Data\KhoRap;
use App\Services\DatVeService;

$kho = new KhoRap(db());
$dsSuat = $kho->danhSachSuatChieu(null, null, false);
$suatId = filter_var($_GET['suat_id'] ?? $_POST['suat_id'] ?? ($dsSuat[0]['id'] ?? 0), FILTER_VALIDATE_INT);

$ketQuaPost = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $suatId) {
    $maVe = trim(chuoi($_POST['ma_ve'] ?? ''));
    $ketQuaPost = (new DatVeService(db()))->soatVe((int)$suatId, $maVe, (int)idNguoiDung());
}

$lichSu = $suatId ? $kho->lichSuSoatVe((int)$suatId, 15) : [];

$tieuDe = 'Soát vé QR';
$trang  = 'soat-ve';
require __DIR__ . '/inc/header.php';
?>
<main class="container py-4">
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
      <h1 class="h3 fw-bold mb-1">Soát vé điện tử QR tại cửa</h1>
      <p class="text-muted mb-0">Quét mã QR bằng camera điện thoại hoặc nhập mã vé thủ công.</p>
    </div>

    <form method="get" action="soat-ve.php" class="d-flex gap-2 align-items-center">
      <label for="chon-suat" class="small fw-semibold">Suất chiếu:</label>
      <select name="suat_id" id="chon-suat" class="form-select form-select-sm" style="min-width:240px;">
        <?php foreach ($dsSuat as $s): ?>
          <option value="<?= (int)$s['id'] ?>" <?= (int)$s['id'] === (int)$suatId ? 'selected' : '' ?>>
            <?= e($s['ten_phim']) ?> (<?= e(date('H:i d/m', strtotime($s['bat_dau']))) ?> - <?= e($s['ten_phong']) ?>)
          </option>
        <?php endforeach; ?>
      </select>
      <button type="submit" class="btn btn-outline-primary btn-sm">Chọn</button>
    </form>
  </div>

  <div class="row g-4">
    <div class="col-lg-6">
      <section class="cm-panel">
        <h2 class="h5 fw-bold mb-3">Quét QR / Nhập mã vé</h2>
        <div id="qr-reader" class="qr-scanner-box" data-suat-id="<?= (int)$suatId ?>"></div>
        <div class="d-flex justify-content-center gap-2 mb-3">
          <button type="button" id="btn-bat-camera" class="btn btn-primary btn-sm">Bật camera quét QR</button>
          <button type="button" id="btn-tat-camera" class="btn btn-outline-secondary btn-sm" disabled>Tắt camera</button>
        </div>

        <form method="post" action="soat-ve.php?suat_id=<?= (int)$suatId ?>" id="form-soat-ve" class="d-flex gap-2">
          <?= csrfField() ?>
          <input type="hidden" name="suat_id" value="<?= (int)$suatId ?>">
          <label for="ma-ve-input" class="visually-hidden">Mã vé QR</label>
          <input type="text" name="ma_ve" id="ma-ve-input" class="form-control" placeholder="Nhập mã vé 32 ký tự..." required>
          <button type="submit" class="btn btn-success">Kiểm tra</button>
        </form>

        <div id="scan-result-container" class="mt-3" aria-live="polite">
          <?php if ($ketQuaPost !== null): ?>
            <?php
              $cls = $ketQuaPost['hop_le']
                ? 'scan-result-banner--ok'
                : ($ketQuaPost['trang_thai'] === 'da_dung' ? 'scan-result-banner--warn' : 'scan-result-banner--err');
            ?>
            <div class="scan-result-banner <?= $cls ?>">
              <strong><?= e($ketQuaPost['thong_bao']) ?></strong>
            </div>
          <?php endif; ?>
        </div>
      </section>
    </div>

    <div class="col-lg-6">
      <section class="cm-panel">
        <h2 class="h5 fw-bold mb-3">Lịch sử soát vé gần nhất</h2>
        <div class="table-responsive">
          <table class="table table-sm table-bordered align-middle mb-0">
            <thead class="table-light">
              <tr><th>Thời gian</th><th>Ghế / Khách</th><th>Kết quả</th><th>Ghi chú</th></tr>
            </thead>
            <tbody id="lich-su-soat-tbody">
              <?php if (empty($lichSu)): ?>
                <tr><td colspan="4" class="text-center text-muted py-3">Chưa có lượt soát nào.</td></tr>
              <?php else: ?>
                <?php foreach ($lichSu as $ls): ?>
                  <tr>
                    <td class="small text-nowrap"><?= e(date('H:i:s', strtotime($ls['thoi_gian']))) ?></td>
                    <td class="small"><?= $ls['ma_ghe'] ? '<strong>' . e($ls['ma_ghe']) . '</strong> - ' . e($ls['ten_khach']) : '---' ?></td>
                    <td>
                      <?php if ($ls['ket_qua'] === 'hop_le'): ?><span class="badge bg-success">Hợp lệ</span>
                      <?php elseif ($ls['ket_qua'] === 'da_dung'): ?><span class="badge bg-warning text-dark">Đã dùng</span>
                      <?php elseif ($ls['ket_qua'] === 'sai_suat'): ?><span class="badge bg-danger">Sai suất</span>
                      <?php else: ?><span class="badge bg-secondary">Không tồn tại</span><?php endif; ?>
                    </td>
                    <td class="small"><?= e($ls['ghi_chu'] ?? '') ?></td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </section>
    </div>
  </div>
</main>
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script type="module" src="js/soat-ve.js"></script>
<?php require __DIR__ . '/inc/footer.php'; ?>
