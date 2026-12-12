<?php
/**
 * index.php — Trang chủ Rạp Chiếu Phim Mini (Dark Cinema giống video demo CineMê)
 */

declare(strict_types=1);

require __DIR__ . '/inc/config.php';

use App\Data\KhoPhim;
use App\Data\KhoRap;

$khoRap  = new KhoRap(db());
$khoPhim = new KhoPhim(db());

$ngayLoc = trim(chuoi($_GET['ngay'] ?? ''));
if ($ngayLoc !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $ngayLoc)) {
    $ngayLoc = '';
}

$tatCaSuat = $khoRap->danhSachSuatChieu(null, null);
$dsSuat = $ngayLoc !== '' ? $khoRap->danhSachSuatChieu(null, $ngayLoc) : $tatCaSuat;

// Danh sách ngày có suất chiếu cho thẻ ngày hình vuông màu cam
$ngayCoSuat = [];
foreach ($tatCaSuat as $s) {
    $ts = strtotime($s['bat_dau']);
    $dIso = date('Y-m-d', $ts);
    $ngayCoSuat[$dIso] = [
        'day'   => date('d', $ts),
        'month' => 'Th' . date('n', $ts),
    ];
}

// Gom suất chiếu theo từng phim
$theoPhim = [];
foreach ($dsSuat as $s) {
    $pid = (int)$s['phim_id'];
    if (!isset($theoPhim[$pid])) {
        $theoPhim[$pid] = [
            'phim_id'      => $pid,
            'ten_phim'     => $s['ten_phim'],
            'poster'       => $s['poster'],
            'thoi_luong'   => $s['thoi_luong'],
            'do_tuoi'      => $s['do_tuoi'],
            'ten_the_loai' => $s['ten_the_loai'],
            'mo_ta'        => $s['mo_ta'],
            'suat'         => [],
        ];
    }
    $theoPhim[$pid]['suat'][] = $s;
}

$phimDangChieu = $khoPhim->trang(['trang_thai' => 'dang_chieu'], 'moi', 8, 0);
$phimSapChieu  = $khoPhim->trang(['trang_thai' => 'sap_chieu'], 'moi', 8, 0);
$heroSlides    = array_slice($phimDangChieu, 0, 4);
$topHotStrip   = array_slice($phimDangChieu, 0, 7);

$tb = flash();
$tieuDe = 'Trang chủ & Lịch chiếu';
$trang  = 'index';
require __DIR__ . '/inc/header.php';
?>

<!-- HERO BANNER + PHIM HOT TRONG THÁNG (1..7) -->
<?php if (!empty($heroSlides)): ?>
<section class="cm-hero" aria-label="Phim nổi bật">
  <div id="cmHeroCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5500">
    <div class="carousel-inner">
      <?php foreach ($heroSlides as $idx => $slide): ?>
        <div class="carousel-item <?= $idx === 0 ? 'active' : '' ?>">
          <div class="cm-hero__slide">
            <div class="cm-hero__bg" style="background-image:url('<?= e($slide['poster'] ?: '') ?>');"></div>
            <div class="cm-hero__overlay"></div>
            <div class="container cm-hero__content">
              <div class="row align-items-center">
                <div class="col-lg-8">
                  <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge bg-danger fw-bold px-2 py-1"><?= e($slide['do_tuoi']) ?></span>
                    <span class="small text-cm-muted"><?= e($slide['ten_the_loai']) ?> &bull; <?= (int)$slide['thoi_luong'] ?> phút</span>
                  </div>
                  <h1 class="display-5 fw-bold text-uppercase mb-3"><?= e($slide['ten']) ?></h1>
                  <p class="text-cm-muted mb-4" style="max-width:600px;">
                    <?= e(mb_strimwidth((string)$slide['mo_ta'], 0, 175, '...')) ?>
                  </p>
                  <div class="d-flex flex-wrap gap-2">
                    <a href="chi-tiet-phim.php?id=<?= (int)$slide['id'] ?>" class="btn cm-btn-orange px-4 py-2">
                      <i class="bi bi-ticket-perforated-fill me-1"></i> Mua vé
                    </a>
                    <a href="chi-tiet-phim.php?id=<?= (int)$slide['id'] ?>" class="btn btn-outline-light px-4 py-2">
                      <i class="bi bi-info-circle me-1"></i> Xem chi tiết
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#cmHeroCarousel" data-bs-slide="prev" aria-label="Phim trước">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#cmHeroCarousel" data-bs-slide="next" aria-label="Phim tiếp">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
    </button>
  </div>

  <?php if (!empty($topHotStrip)): ?>
  <div class="cm-hot-strip">
    <div class="container">
      <div class="d-flex align-items-center justify-content-between mb-3">
        <div class="d-flex align-items-center gap-2">
          <span class="badge bg-danger px-2 py-1 fw-bold"><i class="bi bi-fire me-1"></i>HOT</span>
          <h2 class="h6 fw-bold text-uppercase mb-0 text-white">Phim Hot Trong Tháng</h2>
        </div>
        <a href="phim.php" class="small text-decoration-none" style="color:var(--cm-orange);">Xem tất cả &rarr;</a>
      </div>

      <div class="cm-hot-strip__grid">
        <?php foreach ($topHotStrip as $rankIdx => $hp): ?>
          <a href="chi-tiet-phim.php?id=<?= (int)$hp['id'] ?>" class="cm-hot-card">
            <span class="cm-hot-card__rank" aria-hidden="true"><?= $rankIdx + 1 ?></span>
            <div class="cm-hot-card__poster">
              <img src="<?= e($hp['poster'] ?: '') ?>" alt="<?= e($hp['ten']) ?>" loading="lazy">
            </div>
            <div class="cm-hot-card__title"><?= e($hp['ten']) ?></div>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
  <?php endif; ?>
</section>
<?php endif; ?>

<!-- DẢI BĂNG RÔN CHÉO (MARQUEE) -->
<div class="cm-marquee-wrap" aria-hidden="true">
  <div class="cm-marquee-band cm-marquee-band--orange">
    <div class="cm-marquee-track">
      <span>CHÀO MỪNG BẠN ĐẾN VỚI CINEMINI</span><span>&bull;</span>
      <span>CHÀO MỪNG BẠN ĐẾN VỚI CINEMINI</span><span>&bull;</span>
      <span>CHÀO MỪNG BẠN ĐẾN VỚI CINEMINI</span><span>&bull;</span>
      <span>CHÀO MỪNG BẠN ĐẾN VỚI CINEMINI</span><span>&bull;</span>
      <span>CHÀO MỪNG BẠN ĐẾN VỚI CINEMINI</span><span>&bull;</span>
      <span>CHÀO MỪNG BẠN ĐẾN VỚI CINEMINI</span>
    </div>
  </div>
  <div class="cm-marquee-band cm-marquee-band--dark">
    <div class="cm-marquee-track">
      <span>XEM LÀ MÊ</span><span>&bull;</span>
      <span>ĐẶT VÉ NHANH CHÓNG</span><span>&bull;</span>
      <span>GIỮ GHẾ 10 PHÚT</span><span>&bull;</span>
      <span>VÉ ĐIỆN TỬ QR</span><span>&bull;</span>
      <span>XEM LÀ MÊ</span><span>&bull;</span>
      <span>ĐẶT VÉ NHANH CHÓNG</span><span>&bull;</span>
      <span>GIỮ GHẾ 10 PHÚT</span><span>&bull;</span>
      <span>VÉ ĐIỆN TỬ QR</span>
    </div>
  </div>
</div>

<main class="container pb-5">
  <!-- THANH TIẾN TRÌNH 4 BƯỚC -->
  <nav class="cm-stepper" aria-label="Quy trình đặt vé">
    <div class="cm-step is-active">
      <span class="cm-step__circle">1</span>
      <span class="cm-step__label">Trang chủ</span>
    </div>
    <div class="cm-step">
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

  <?php if ($tb): ?>
    <div class="alert alert-success" role="status"><?= e($tb) ?></div>
  <?php endif; ?>

  <!-- MỤC PHIM (Đang chiếu / Sắp chiếu) -->
  <section class="mb-5" aria-label="Danh sách phim">
    <div class="gx-section-header">
      <div class="d-flex align-items-center flex-wrap gap-4">
        <h2 class="gx-section-title">Phim</h2>
        <div class="gx-tabs" role="tablist">
          <button type="button" class="gx-tab-btn is-active" data-gx-tab="dang-chieu" role="tab" aria-selected="true">Đang chiếu</button>
          <button type="button" class="gx-tab-btn" data-gx-tab="sap-chieu" role="tab" aria-selected="false">Sắp chiếu</button>
        </div>
      </div>
      <a href="phim.php" class="btn btn-outline-primary btn-sm px-3">
        Xem tất cả <i class="bi bi-chevron-right"></i>
      </a>
    </div>

    <div id="gx-panel-dang-chieu" class="row g-3 g-md-4">
      <?php foreach ($phimDangChieu as $p): ?>
        <?php $ageClass = 'gx-age-badge--' . preg_replace('/[^A-Za-z0-9]/', '', (string)$p['do_tuoi']); ?>
        <div class="col-6 col-md-4 col-lg-3">
          <article class="gx-movie-card">
            <div class="gx-poster-wrap">
              <img src="<?= e($p['poster'] ?: '') ?>" alt="Poster <?= e($p['ten']) ?>" class="gx-poster-img" loading="lazy">
              <span class="gx-age-badge <?= e($ageClass) ?>"><?= e($p['do_tuoi']) ?></span>
              <span class="gx-duration-badge"><i class="bi bi-clock me-1"></i><?= (int)$p['thoi_luong'] ?>p</span>
              <div class="gx-poster-overlay">
                <a href="chi-tiet-phim.php?id=<?= (int)$p['id'] ?>" class="btn cm-btn-orange btn-sm w-75">
                  <i class="bi bi-ticket-perforated-fill me-1"></i> Mua vé
                </a>
                <a href="chi-tiet-phim.php?id=<?= (int)$p['id'] ?>" class="btn btn-outline-light btn-sm w-75">
                  Xem chi tiết
                </a>
              </div>
            </div>
            <h3 class="gx-movie-title">
              <a href="chi-tiet-phim.php?id=<?= (int)$p['id'] ?>"><?= e($p['ten']) ?></a>
            </h3>
            <div class="small text-cm-muted"><?= e($p['ten_the_loai']) ?></div>
          </article>
        </div>
      <?php endforeach; ?>
    </div>

    <div id="gx-panel-sap-chieu" class="row g-3 g-md-4 d-none">
      <?php if (empty($phimSapChieu)): ?>
        <div class="col-12">
          <div class="cm-panel text-center py-4 text-cm-muted">Hiện chưa có phim sắp chiếu mới.</div>
        </div>
      <?php else: ?>
        <?php foreach ($phimSapChieu as $p): ?>
          <?php $ageClass = 'gx-age-badge--' . preg_replace('/[^A-Za-z0-9]/', '', (string)$p['do_tuoi']); ?>
          <div class="col-6 col-md-4 col-lg-3">
            <article class="gx-movie-card">
              <div class="gx-poster-wrap">
                <img src="<?= e($p['poster'] ?: '') ?>" alt="Poster <?= e($p['ten']) ?>" class="gx-poster-img" loading="lazy">
                <span class="gx-age-badge <?= e($ageClass) ?>"><?= e($p['do_tuoi']) ?></span>
                <span class="gx-duration-badge"><?= e(date('d/m', strtotime($p['ngay_khoi_chieu']))) ?></span>
                <div class="gx-poster-overlay">
                  <a href="chi-tiet-phim.php?id=<?= (int)$p['id'] ?>" class="btn btn-outline-light btn-sm w-75">
                    Xem chi tiết
                  </a>
                </div>
              </div>
              <h3 class="gx-movie-title">
                <a href="chi-tiet-phim.php?id=<?= (int)$p['id'] ?>"><?= e($p['ten']) ?></a>
              </h3>
              <div class="small text-cm-muted"><?= e($p['ten_the_loai']) ?> &bull; <?= e(date('d/m/Y', strtotime($p['ngay_khoi_chieu']))) ?></div>
            </article>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </section>

  <!-- MỤC LỊCH CHIẾU (Thẻ ngày vuông màu cam giống video) -->
  <section id="lich-chieu" aria-label="Lịch chiếu phim theo ngày">
    <div class="gx-section-header">
      <div>
        <h2 class="gx-section-title mb-1">Lịch Chiếu Tại Rạp</h2>
        <p class="small text-cm-muted mb-0">Chọn ngày và suất chiếu để mở sơ đồ ghế ngồi.</p>
      </div>
    </div>

    <div class="cm-date-squares mb-4">
      <a href="index.php#lich-chieu" class="cm-date-square <?= $ngayLoc === '' ? 'is-active' : '' ?>">
        <span class="cm-date-square__day"><i class="bi bi-calendar3"></i></span>
        <span class="cm-date-square__month">Tất cả</span>
      </a>
      <?php foreach ($ngayCoSuat as $dIso => $dInfo): ?>
        <a href="index.php?ngay=<?= e($dIso) ?>#lich-chieu"
           class="cm-date-square <?= $ngayLoc === $dIso ? 'is-active' : '' ?>">
          <span class="cm-date-square__day"><?= e($dInfo['day']) ?></span>
          <span class="cm-date-square__month"><?= e($dInfo['month']) ?></span>
        </a>
      <?php endforeach; ?>
    </div>

    <?php if (empty($theoPhim)): ?>
      <div class="cm-panel text-center py-5">
        <p class="fw-semibold mb-2">Chưa có suất chiếu nào trong ngày đã chọn.</p>
        <a href="index.php#lich-chieu" class="btn btn-outline-primary btn-sm">Xem toàn bộ lịch chiếu</a>
      </div>
    <?php else: ?>
      <div class="d-flex flex-column gap-3">
        <?php foreach ($theoPhim as $p): ?>
          <article class="cm-movie-row">
            <a href="chi-tiet-phim.php?id=<?= (int)$p['phim_id'] ?>" class="flex-shrink-0">
              <img src="<?= e($p['poster'] ?: '') ?>" alt="Poster <?= e($p['ten_phim']) ?>" class="cm-poster" width="115" height="168">
            </a>
            <div class="flex-grow-1">
              <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                <span class="cm-age-tag"><?= e($p['do_tuoi']) ?></span>
                <span class="small text-cm-muted"><?= e($p['ten_the_loai']) ?> &bull; <?= (int)$p['thoi_luong'] ?> phút</span>
              </div>
              <h3 class="h5 fw-bold mb-1">
                <a href="chi-tiet-phim.php?id=<?= (int)$p['phim_id'] ?>" class="text-decoration-none text-white">
                  <?= e($p['ten_phim']) ?>
                </a>
              </h3>
              <p class="small text-cm-muted mb-3">
                <?= e(mb_strimwidth((string)$p['mo_ta'], 0, 210, '...')) ?>
                <a href="chi-tiet-phim.php?id=<?= (int)$p['phim_id'] ?>" class="text-decoration-none fw-semibold ms-1" style="color:var(--cm-orange);">Xem chi tiết &rarr;</a>
              </p>

              <div class="d-flex flex-wrap gap-2">
                <?php foreach ($p['suat'] as $sc): ?>
                  <?php $con = max(0, (int)$sc['tong_ghe'] - (int)$sc['da_ban']); ?>
                  <?php if ($con > 0): ?>
                    <a href="chon-ghe.php?suat_id=<?= (int)$sc['id'] ?>" class="gx-showtime-btn">
                      <span class="gx-showtime-btn__time"><?= e(date('H:i', strtotime($sc['bat_dau']))) ?></span>
                      <span class="gx-showtime-btn__meta"><?= e(date('d/m', strtotime($sc['bat_dau']))) ?> &bull; Còn <?= $con ?> ghế</span>
                    </a>
                  <?php else: ?>
                    <span class="gx-showtime-btn opacity-50" aria-disabled="true">
                      <span class="gx-showtime-btn__time"><?= e(date('H:i', strtotime($sc['bat_dau']))) ?></span>
                      <span class="gx-showtime-btn__meta">Hết vé</span>
                    </span>
                  <?php endif; ?>
                <?php endforeach; ?>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>
</main>

<script>
document.querySelectorAll('[data-gx-tab]').forEach(function (btn) {
  btn.addEventListener('click', function () {
    var target = btn.getAttribute('data-gx-tab');
    document.querySelectorAll('[data-gx-tab]').forEach(function (b) {
      b.classList.remove('is-active');
      b.setAttribute('aria-selected', 'false');
    });
    btn.classList.add('is-active');
    btn.setAttribute('aria-selected', 'true');
    document.getElementById('gx-panel-dang-chieu').classList.toggle('d-none', target !== 'dang-chieu');
    document.getElementById('gx-panel-sap-chieu').classList.toggle('d-none', target !== 'sap-chieu');
  });
});
</script>

<?php require __DIR__ . '/inc/footer.php'; ?>
