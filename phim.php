<?php
/**
 * phim.php — Danh sách phim phong cách Galaxy Cinema với tìm kiếm, lọc và phân trang.
 */

declare(strict_types=1);

require __DIR__ . '/inc/config.php';

use App\Data\KhoPhim;

$kho = new KhoPhim(db());
$duong = ['options' => ['min_range' => 1]];

$loc = [
    'q'          => trim(chuoi($_GET['q'] ?? '')),
    'tl'         => filter_var($_GET['tl'] ?? '', FILTER_VALIDATE_INT, $duong) ?: null,
    'do_tuoi'    => chuoi($_GET['do_tuoi'] ?? ''),
    'trang_thai' => chuoi($_GET['trang_thai'] ?? ''),
];

$sx = chuoi($_GET['sx'] ?? 'moi');
$moiTrang = 12;
$tong = $kho->dem($loc);
$soTrang = max(1, (int)ceil($tong / $moiTrang));
$hienTai = filter_var($_GET['trang'] ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'default' => 1]]);
$hienTai = min($hienTai, $soTrang);

$dsPhim = $kho->trang($loc, $sx, $moiTrang, ($hienTai - 1) * $moiTrang);
$dsTheLoai = $kho->danhSachTheLoai();

function lienKetTrang(int $so): string
{
    return '?' . http_build_query(array_merge($_GET, ['trang' => $so]));
}

$tieuDe = 'Danh sách phim';
$trang  = 'phim';
require __DIR__ . '/inc/header.php';
?>
<main class="container py-4 pb-5">
  <div class="gx-section-header">
    <div>
      <h1 class="gx-section-title mb-1">Kho Phim CineMini (<?= $tong ?>)</h1>
      <p class="small text-muted mb-0">Khám phá phim đang chiếu và sắp chiếu tại rạp.</p>
    </div>

    <div class="gx-tabs" role="tablist">
      <a href="<?= e('?' . http_build_query(array_merge($_GET, ['trang_thai' => '', 'trang' => 1]))) ?>"
         class="gx-tab-btn text-decoration-none <?= $loc['trang_thai'] === '' ? 'is-active' : '' ?>">Tất cả</a>
      <a href="<?= e('?' . http_build_query(array_merge($_GET, ['trang_thai' => 'dang_chieu', 'trang' => 1]))) ?>"
         class="gx-tab-btn text-decoration-none <?= $loc['trang_thai'] === 'dang_chieu' ? 'is-active' : '' ?>">Đang chiếu</a>
      <a href="<?= e('?' . http_build_query(array_merge($_GET, ['trang_thai' => 'sap_chieu', 'trang' => 1]))) ?>"
         class="gx-tab-btn text-decoration-none <?= $loc['trang_thai'] === 'sap_chieu' ? 'is-active' : '' ?>">Sắp chiếu</a>
    </div>
  </div>

  <form method="get" action="phim.php" class="cm-panel mb-4">
    <?php if ($loc['trang_thai'] !== ''): ?>
      <input type="hidden" name="trang_thai" value="<?= e($loc['trang_thai']) ?>">
    <?php endif; ?>
    <div class="row g-2 align-items-end">
      <div class="col-md-4">
        <label for="q" class="form-label small fw-semibold">Từ khóa (tên phim / đạo diễn)</label>
        <input type="text" id="q" name="q" value="<?= e($loc['q']) ?>" class="form-control form-control-sm" placeholder="VD: Đào, Phở, Nolan...">
      </div>
      <div class="col-md-3">
        <label for="tl" class="form-label small fw-semibold">Thể loại</label>
        <select id="tl" name="tl" class="form-select form-select-sm">
          <option value="">Tất cả thể loại</option>
          <?php foreach ($dsTheLoai as $tl): ?>
            <option value="<?= (int)$tl['id'] ?>" <?= (int)$tl['id'] === $loc['tl'] ? 'selected' : '' ?>>
              <?= e($tl['ten']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2">
        <label for="do_tuoi" class="form-label small fw-semibold">Độ tuổi</label>
        <select id="do_tuoi" name="do_tuoi" class="form-select form-select-sm">
          <option value="">Tất cả</option>
          <?php foreach (['P', 'K', 'T13', 'T16', 'T18'] as $dt): ?>
            <option value="<?= $dt ?>" <?= $loc['do_tuoi'] === $dt ? 'selected' : '' ?>><?= $dt ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2">
        <label for="sx" class="form-label small fw-semibold">Sắp xếp</label>
        <select id="sx" name="sx" class="form-select form-select-sm">
          <option value="moi" <?= $sx === 'moi' ? 'selected' : '' ?>>Mới nhất</option>
          <option value="ten" <?= $sx === 'ten' ? 'selected' : '' ?>>Tên A–Z</option>
          <option value="thoi-luong" <?= $sx === 'thoi-luong' ? 'selected' : '' ?>>Thời lượng giảm dần</option>
          <option value="cu" <?= $sx === 'cu' ? 'selected' : '' ?>>Khởi chiếu cũ nhất</option>
        </select>
      </div>
      <div class="col-md-1 d-grid">
        <button type="submit" class="btn cm-btn-orange btn-sm">Lọc</button>
      </div>
    </div>
  </form>

  <?php if (empty($dsPhim)): ?>
    <div class="cm-panel text-center py-5">
      <p class="fw-semibold mb-2">Không tìm thấy bộ phim nào phù hợp.</p>
      <a href="phim.php" class="btn btn-outline-primary btn-sm">Xóa bộ lọc</a>
    </div>
  <?php else: ?>
    <div class="row g-3 g-md-4 mb-4">
      <?php foreach ($dsPhim as $p): ?>
        <?php $ageClass = 'gx-age-badge--' . preg_replace('/[^A-Za-z0-9]/', '', (string)$p['do_tuoi']); ?>
        <div class="col-6 col-md-4 col-lg-3">
          <article class="gx-movie-card">
            <div class="gx-poster-wrap">
              <img src="<?= e($p['poster'] ?: '') ?>" alt="Poster <?= e($p['ten']) ?>" class="gx-poster-img" loading="lazy">
              <span class="gx-age-badge <?= e($ageClass) ?>"><?= e($p['do_tuoi']) ?></span>
              <span class="gx-duration-badge"><?= (int)$p['thoi_luong'] ?> phút</span>
              <div class="gx-poster-overlay">
                <a href="chi-tiet-phim.php?id=<?= (int)$p['id'] ?>" class="btn cm-btn-orange btn-sm w-75">
                  <i class="bi bi-ticket-perforated-fill me-1"></i> Mua vé
                </a>
                <a href="chi-tiet-phim.php?id=<?= (int)$p['id'] ?>" class="btn btn-outline-light btn-sm w-75">
                  Chi tiết
                </a>
              </div>
            </div>
            <h2 class="gx-movie-title">
              <a href="chi-tiet-phim.php?id=<?= (int)$p['id'] ?>"><?= e($p['ten']) ?></a>
            </h2>
            <div class="d-flex justify-content-between align-items-center small text-muted gap-2">
              <span class="text-truncate"><?= e($p['ten_the_loai']) ?></span>
              <span class="badge <?= $p['trang_thai'] === 'dang_chieu' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' ?>">
                <?= $p['trang_thai'] === 'dang_chieu' ? 'Đang chiếu' : 'Sắp chiếu' ?>
              </span>
            </div>
          </article>
        </div>
      <?php endforeach; ?>
    </div>

    <?php if ($soTrang > 1): ?>
      <nav aria-label="Phân trang phim">
        <ul class="pagination justify-content-center">
          <?php for ($i = 1; $i <= $soTrang; $i++): ?>
            <li class="page-item <?= $i === $hienTai ? 'active' : '' ?>">
              <a class="page-link" href="<?= e(lienKetTrang($i)) ?>"><?= $i ?></a>
            </li>
          <?php endfor; ?>
        </ul>
      </nav>
    <?php endif; ?>
  <?php endif; ?>
</main>
<?php require __DIR__ . '/inc/footer.php'; ?>
