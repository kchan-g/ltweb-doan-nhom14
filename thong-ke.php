<?php
/**
 * thong-ke.php — Thống kê doanh thu, tỷ lệ lấp đầy (Chart.js + GROUP BY) cho Ban tổ chức.
 */

declare(strict_types=1);

require __DIR__ . '/inc/config.php';
yeuCauQuyen('quan_tri');

use App\Data\KhoRap;

$tuNgay = trim(chuoi($_GET['tu_ngay'] ?? '2026-12-01'));
$denNgay = trim(chuoi($_GET['den_ngay'] ?? '2026-12-31'));
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tuNgay)) $tuNgay = '2026-12-01';
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $denNgay)) $denNgay = '2026-12-31';

$khoRap = new KhoRap(db());
$tk = $khoRap->thongKeTongQuan($tuNgay, $denNgay);

$chartSuat = [
    'labels' => array_map(
        fn($s) => date('d/m H:i', strtotime($s['bat_dau'])) . ' ' . mb_strimwidth($s['ten_phim'], 0, 18, '...'),
        $tk['theo_suat']
    ),
    'doanhThu' => array_column($tk['theo_suat'], 'doanh_thu'),
];

$chartHang = [
    'labels' => array_column($tk['theo_hang'], 'ten'),
    'soVe'   => array_map('intval', array_column($tk['theo_hang'], 'so_ve')),
    'mau'    => array_column($tk['theo_hang'], 'ma_mau'),
];

$tieuDe = 'Thống kê doanh thu';
$trang  = 'thong-ke';
require __DIR__ . '/inc/header.php';
?>
<main class="container py-4">
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
      <h1 class="gx-section-title mb-1">Thống Kê Doanh Thu &amp; Lấp Đầy Rạp</h1>
      <p class="text-cm-muted small mb-0">Số liệu tổng hợp đơn đã thanh toán theo suất chiếu, hạng ghế và danh sách khách vào cửa.</p>
    </div>

    <form method="get" action="thong-ke.php" class="d-flex gap-2 align-items-center flex-wrap">
      <label for="tu-ngay" class="small fw-semibold">Từ:</label>
      <input id="tu-ngay" type="date" name="tu_ngay" value="<?= e($tuNgay) ?>" class="form-control form-control-sm" style="width:auto;">
      <label for="den-ngay" class="small fw-semibold">Đến:</label>
      <input id="den-ngay" type="date" name="den_ngay" value="<?= e($denNgay) ?>" class="form-control form-control-sm" style="width:auto;">
      <button type="submit" class="btn cm-btn-orange btn-sm">Lọc</button>
    </form>
  </div>

  <section class="kpi-strip">
    <div class="kpi-box">
      <div class="kpi-box__label">Tổng doanh thu</div>
      <div class="kpi-box__value"><?= e(number_format($tk['chi_so']['tong_doanh_thu'], 0, ',', '.')) ?> đ</div>
    </div>
    <div class="kpi-box">
      <div class="kpi-box__label">Vé đã bán</div>
      <div class="kpi-box__value"><?= (int)$tk['chi_so']['tong_ve_ban'] ?> vé</div>
    </div>
    <div class="kpi-box">
      <div class="kpi-box__label">Tỷ lệ lấp đầy TB</div>
      <div class="kpi-box__value"><?= e((string)$tk['chi_so']['ty_le_lap_day']) ?>%</div>
    </div>
    <div class="kpi-box">
      <div class="kpi-box__label">Đã soát vào rạp</div>
      <div class="kpi-box__value"><?= (int)$tk['chi_so']['tong_da_soat'] ?></div>
    </div>
  </section>

  <section class="charts-grid"
           id="charts-wrapper"
           data-suat="<?= e(json_encode($chartSuat, JSON_UNESCAPED_UNICODE)) ?>"
           data-hang="<?= e(json_encode($chartHang, JSON_UNESCAPED_UNICODE)) ?>">
    <div class="cm-panel">
      <h2 class="h6 fw-bold mb-3">Doanh thu theo suất chiếu (VNĐ)</h2>
      <canvas id="chart-doanh-thu" height="140"></canvas>
    </div>
    <div class="cm-panel">
      <h2 class="h6 fw-bold mb-3">Tỷ lệ vé theo hạng</h2>
      <canvas id="chart-hang-ve" height="200"></canvas>
    </div>
  </section>

  <section class="cm-panel mb-4">
    <h2 class="h5 fw-bold mb-3">Chi tiết từng suất chiếu</h2>
    <div class="table-responsive">
      <table class="table table-sm table-bordered align-middle mb-0">
        <thead class="table-dark">
          <tr><th>Suất chiếu</th><th>Phim</th><th>Phòng</th><th class="text-end">Vé bán / Tổng</th><th class="text-end">Lấp đầy</th><th class="text-end">Đã soát</th><th class="text-end">Doanh thu</th></tr>
        </thead>
        <tbody>
          <?php if (empty($tk['theo_suat'])): ?>
            <tr><td colspan="7" class="text-center text-muted py-3">Không có suất chiếu trong khoảng ngày đã chọn.</td></tr>
          <?php else: ?>
            <?php foreach ($tk['theo_suat'] as $s): ?>
              <tr>
                <td class="small text-nowrap"><?= e(date('H:i d/m/Y', strtotime($s['bat_dau']))) ?></td>
                <td class="fw-semibold"><?= e($s['ten_phim']) ?></td>
                <td class="small"><?= e($s['ten_phong']) ?></td>
                <td class="text-end"><?= (int)$s['so_ve_ban'] ?> / <?= (int)$s['tong_ghe'] ?></td>
                <td class="text-end"><?= e((string)$s['ty_le_lap_day']) ?>%</td>
                <td class="text-end"><?= (int)$s['so_da_soat'] ?></td>
                <td class="text-end fw-bold"><?= e(number_format($s['doanh_thu'], 0, ',', '.')) ?> đ</td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>

  <section class="cm-panel">
    <h2 class="h5 fw-bold mb-3">Danh sách khách đã vào cửa</h2>
    <div class="table-responsive">
      <table class="table table-sm table-bordered align-middle mb-0">
        <thead class="table-dark">
          <tr><th>Thời gian vào</th><th>Khách hàng</th><th>Phim / Suất</th><th>Ghế</th><th>Mã vé</th></tr>
        </thead>
        <tbody>
          <?php if (empty($tk['khach_vao_cua'])): ?>
            <tr><td colspan="5" class="text-center text-muted py-3">Chưa có khách nào vào cửa.</td></tr>
          <?php else: ?>
            <?php foreach ($tk['khach_vao_cua'] as $k): ?>
              <tr>
                <td class="small text-nowrap"><?= e(date('H:i d/m/Y', strtotime($k['da_soat_luc']))) ?></td>
                <td><?= e($k['ten_khach']) ?> <span class="text-muted small">(<?= e($k['email']) ?>)</span></td>
                <td class="small"><?= e($k['ten_phim']) ?> (<?= e(date('H:i d/m', strtotime($k['bat_dau']))) ?>)</td>
                <td><strong><?= e($k['ma_ghe']) ?></strong> - <?= e($k['ten_hang']) ?></td>
                <td><code class="small"><?= e(substr($k['ma_ve'], 0, 12)) ?>...</code></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>
</main>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script type="module" src="js/thong-ke.js"></script>
<?php require __DIR__ . '/inc/footer.php'; ?>
