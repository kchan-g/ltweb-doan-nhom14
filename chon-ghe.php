<?php
/**
 * chon-ghe.php — Sơ đồ chọn ghế 3 cột Dark Cinema (giống video demo CineMê), giữ ghế 10 phút, thanh toán giả lập.
 */

declare(strict_types=1);

require __DIR__ . '/inc/config.php';

use App\Data\KhoRap;
use App\Services\DatVeService;

$suatId = filter_var($_GET['suat_id'] ?? $_POST['suat_id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$suatId) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

$khoRap = new KhoRap(db());
$loi = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    yeuCauDangNhap();
    $gheIds = is_array($_POST['ghe_ids'] ?? null) ? $_POST['ghe_ids'] : [];
    $phuongThuc = chuoi($_POST['phuong_thuc'] ?? 'vietqr');

    $dv = new DatVeService(db());
    $kq = $dv->xacNhanDatVe($suatId, (int)idNguoiDung(), $gheIds, $phuongThuc);
    if ($kq['thanh_cong']) {
        flash($kq['thong_bao']);
        if (($kq['trang_thai'] ?? '') === 'cho_thanh_toan' && !empty($kq['ma_don'])) {
            header('Location: thanh-toan-vietqr.php?ma_don=' . urlencode((string)$kq['ma_don']));
        } else {
            header('Location: ve-cua-toi.php');
        }
        exit;
    }
    $loi = $kq['thong_bao'];
}

$duLieu = $khoRap->soDoGhe($suatId, idNguoiDung());
$suat = $duLieu['suat'];
if ($suat === null) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

// Các suất chiếu khác của cùng phim để đổi nhanh ở cột trái
$suatCungPhim = $khoRap->danhSachSuatChieu((int)$suat['phim_id']);

$theoHang = [];
$gheDangGiuCuaToi = [];
foreach ($duLieu['ghe'] as $g) {
    $theoHang[$g['hang_chu']][] = $g;
    if ($g['trang_thai'] === 'dang_giu_boi_toi') {
        $gheDangGiuCuaToi[] = $g;
    }
}

$tieuDe = 'Chọn ghế - ' . $suat['ten_phim'];
$trang  = 'index';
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
    <div class="cm-step is-active">
      <span class="cm-step__circle">3</span>
      <span class="cm-step__label">Đặt vé</span>
    </div>
    <div class="cm-step">
      <span class="cm-step__circle">4</span>
      <span class="cm-step__label">Thanh toán</span>
    </div>
  </nav>

  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
      <nav aria-label="Breadcrumb" class="small text-cm-muted mb-1">
        <a href="index.php" class="text-cm-muted text-decoration-none">Trang chủ</a> /
        <a href="chi-tiet-phim.php?id=<?= (int)$suat['phim_id'] ?>" class="text-cm-muted text-decoration-none"><?= e($suat['ten_phim']) ?></a> /
        <span class="text-white">Chọn ghế</span>
      </nav>
      <h1 class="h4 fw-bold mb-0 text-uppercase"><?= e($suat['ten_phim']) ?></h1>
    </div>

    <div class="hold-timer-box" id="hold-timer-box" data-giay="<?= (int)$duLieu['giay_con_lai'] ?>">
      <i class="bi bi-clock-history"></i>
      <span>Giữ ghế tạm:</span>
      <span id="hold-timer-text"><?= $duLieu['giay_con_lai'] > 0 ? gmdate('i:s', (int)$duLieu['giay_con_lai']) : '10:00' ?></span>
    </div>
  </div>

  <?php if ($loi !== ''): ?>
    <div class="alert alert-danger" role="alert"><?= e($loi) ?></div>
  <?php endif; ?>

  <?php if (!daDangNhap()): ?>
    <div class="alert alert-warning d-flex justify-content-between align-items-center flex-wrap gap-2">
      <span>Bạn cần đăng nhập để giữ ghế 10 phút và nhận vé QR.</span>
      <a href="dang-nhap.php" class="btn cm-btn-orange btn-sm">Đăng nhập ngay</a>
    </div>
  <?php endif; ?>

  <form method="post" action="chon-ghe.php?suat_id=<?= $suatId ?>" id="form-dat-ve" class="cinema-layout-3col" data-suat-id="<?= $suatId ?>">
    <?= csrfField() ?>
    <input type="hidden" name="suat_id" value="<?= $suatId ?>">

    <!-- CỘT TRÁI: Thông tin phim & đổi suất chiếu nhanh -->
    <aside class="cm-panel cinema-col-info">
      <div class="d-flex gap-3 align-items-start mb-3">
        <img src="<?= e($suat['poster'] ?: '') ?>" alt="Poster <?= e($suat['ten_phim']) ?>"
             class="rounded border border-secondary flex-shrink-0" width="76" height="112" style="object-fit:cover;">
        <div>
          <span class="cm-age-tag mb-1"><?= e($suat['do_tuoi']) ?></span>
          <h2 class="h6 fw-bold mb-1"><?= e($suat['ten_phim']) ?></h2>
          <div class="small text-cm-muted"><?= e($suat['ten_the_loai']) ?></div>
          <div class="small text-cm-muted"><?= (int)$suat['thoi_luong'] ?> phút</div>
        </div>
      </div>

      <hr class="border-secondary border-opacity-25">

      <div class="small fw-bold text-uppercase mb-2" style="color:var(--cm-orange);">Suất chiếu phim này</div>
      <div class="d-flex flex-wrap gap-2">
        <?php foreach ($suatCungPhim as $sc): ?>
          <a href="chon-ghe.php?suat_id=<?= (int)$sc['id'] ?>"
             class="gx-showtime-btn <?= (int)$sc['id'] === $suatId ? 'is-current' : '' ?>"
             style="min-width:100px;padding:6px 10px;">
            <span class="gx-showtime-btn__time"><?= e(date('H:i', strtotime($sc['bat_dau']))) ?></span>
            <span class="gx-showtime-btn__meta"><?= e(date('d/m', strtotime($sc['bat_dau']))) ?> &bull; <?= e($sc['ten_phong']) ?></span>
          </a>
        <?php endforeach; ?>
      </div>
    </aside>

    <!-- CỘT GIỮA: Sơ đồ ghế -->
    <section class="cm-panel" aria-label="Sơ đồ ghế phòng chiếu">
      <h2 class="h6 fw-bold text-center text-uppercase mb-3">Chọn Ghế Ngồi</h2>
      <div class="cinema-screen">Màn hình</div>
      <div id="seat-status-msg" class="small text-cm-muted text-center mb-3" aria-live="polite">
        Chọn tối đa 6 ghế. Sơ đồ tự động đồng bộ mỗi 4 giây.
      </div>

      <div class="seat-map-scroll">
        <div class="seat-grid-rows">
          <?php foreach ($theoHang as $hangChu => $dsGheHang): ?>
            <div class="seat-row">
              <span class="seat-row__label"><?= e($hangChu) ?></span>
              <?php foreach ($dsGheHang as $idx => $g): ?>
                <?php if ($idx === 5): ?><span aria-hidden="true"></span><?php endif; ?>
                <?php
                  $lop = 'seat-item';
                  if ((int)$g['hang_ve_id'] === 2) $lop .= ' seat-item--vip';
                  if ((int)$g['hang_ve_id'] === 3) $lop .= ' seat-item--doi';
                  $disabled = false;
                  $checked = false;
                  if ($g['trang_thai'] === 'da_ban') {
                      $lop .= ' seat-item--da-ban';
                      $disabled = true;
                  } elseif ($g['trang_thai'] === 'dang_giu') {
                      $lop .= ' seat-item--dang-giu';
                      $disabled = true;
                  } elseif ($g['trang_thai'] === 'dang_giu_boi_toi') {
                      $lop .= ' seat-item--chon';
                      $checked = true;
                  }
                ?>
                <label class="<?= $lop ?>"
                       data-ghe-id="<?= (int)$g['id'] ?>"
                       data-ma-ghe="<?= e($g['ma_ghe']) ?>"
                       data-hang="<?= e($g['ten_hang']) ?>"
                       data-gia="<?= (int)$g['gia_ve'] ?>"
                       title="<?= e($g['ma_ghe'] . ' - ' . $g['ten_hang'] . ' (' . vnd($g['gia_ve']) . ')') ?>">
                  <input type="checkbox" name="ghe_ids[]" value="<?= (int)$g['id'] ?>" <?= $checked ? 'checked' : '' ?> <?= $disabled ? 'disabled' : '' ?>>
                  <span><?= e($g['ma_ghe']) ?></span>
                </label>
              <?php endforeach; ?>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="seat-legend" aria-label="Chú thích màu ghế">
        <span class="seat-legend__item"><span class="seat-legend__swatch seat-legend__swatch--std" aria-hidden="true"></span> Standard</span>
        <span class="seat-legend__item"><span class="seat-legend__swatch seat-legend__swatch--vip" aria-hidden="true"></span> VIP</span>
        <span class="seat-legend__item"><span class="seat-legend__swatch seat-legend__swatch--doi" aria-hidden="true"></span> Ghế đôi</span>
        <span class="seat-legend__item"><span class="seat-legend__swatch seat-legend__swatch--chon" aria-hidden="true">✓</span> Đang chọn</span>
        <span class="seat-legend__item"><span class="seat-legend__swatch seat-legend__swatch--giu" aria-hidden="true"></span> Đang giữ</span>
        <span class="seat-legend__item"><span class="seat-legend__swatch seat-legend__swatch--ban" aria-hidden="true">×</span> Đã bán</span>
      </div>
    </section>

    <!-- CỘT PHẢI: Vé xem phim & Thanh toán -->
    <aside class="cm-panel">
      <div class="d-flex align-items-center justify-content-between mb-3">
        <h2 class="h6 fw-bold text-uppercase mb-0">Vé Xem Phim</h2>
        <span class="badge bg-dark border border-secondary"><?= e($suat['ten_phong']) ?></span>
      </div>

      <div class="small text-cm-muted mb-3">
        <div>Ngày: <strong class="text-white"><?= e(date('d/m/Y', strtotime($suat['bat_dau']))) ?></strong></div>
        <div>Giờ chiếu: <strong class="text-white"><?= e(date('H:i', strtotime($suat['bat_dau']))) ?></strong></div>
      </div>

      <ul id="selected-seats-list" class="list-unstyled small mb-3">
        <?php if (empty($gheDangGiuCuaToi)): ?>
          <li class="text-cm-muted">Chưa chọn ghế nào.</li>
        <?php else: ?>
          <?php foreach ($gheDangGiuCuaToi as $gd): ?>
            <li class="d-flex justify-content-between py-1 border-bottom border-secondary border-opacity-25">
              <span><?= e($gd['ma_ghe']) ?> (<?= e($gd['ten_hang']) ?>)</span>
              <strong><?= e(vnd($gd['gia_ve'])) ?></strong>
            </li>
          <?php endforeach; ?>
        <?php endif; ?>
      </ul>

      <div class="d-flex justify-content-between align-items-center py-2 border-top border-bottom border-secondary border-opacity-25 mb-3">
        <span class="fw-semibold">Tổng Cộng:</span>
        <strong class="fs-5" style="color: var(--cm-orange);" id="total-price">
          <?php
            $tong = array_sum(array_column($gheDangGiuCuaToi, 'gia_ve'));
            echo e($tong > 0 ? vnd($tong) : '0 đ');
          ?>
        </strong>
      </div>

      <div class="mb-3">
        <label for="phuong-thuc" class="form-label small fw-semibold">Hình thức thanh toán</label>
        <select name="phuong_thuc" id="phuong-thuc" class="form-select form-select-sm">
          <option value="vietqr" selected>Thanh toán trực tuyến (VietQR)</option>
          <option value="gia_lap_online">Thanh toán nhanh (Giả lập)</option>
          <option value="tai_quay">Thanh toán tại quầy</option>
        </select>
      </div>

      <button type="submit" class="btn cm-btn-orange w-100 py-2" <?= daDangNhap() ? '' : 'disabled' ?>>
        Thanh Toán &amp; Nhận Vé QR
      </button>
    </aside>
  </form>
</main>
<script type="module" src="js/chon-ghe.js"></script>
<?php require __DIR__ . '/inc/footer.php'; ?>
