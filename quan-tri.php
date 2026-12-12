<?php
/**
 * quan-tri.php — Quản trị Phim & Suất chiếu (CRUD phim, thêm suất chiếu, bắt lỗi 1451, PRG + flash).
 */

declare(strict_types=1);

require __DIR__ . '/inc/config.php';
yeuCauQuyen('quan_tri');

use App\Data\KhoPhim;
use App\Data\KhoRap;

$khoPhim = new KhoPhim(db());
$khoRap  = new KhoRap(db());
$loi = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = chuoi($_POST['hanh_dong'] ?? '');

    if ($act === 'them_phim') {
        $ten       = trim(chuoi($_POST['ten'] ?? ''));
        $daoDien   = trim(chuoi($_POST['dao_dien'] ?? ''));
        $theLoaiId = filter_var($_POST['the_loai_id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $thoiLuong = filter_var($_POST['thoi_luong'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 15, 'max_range' => 360]]);
        $doTuoi    = chuoi($_POST['do_tuoi'] ?? 'P');
        $ngayKC    = trim(chuoi($_POST['ngay_khoi_chieu'] ?? date('Y-m-d')));
        $moTa      = trim(chuoi($_POST['mo_ta'] ?? ''));

        if (mb_strlen($ten) < 2 || $daoDien === '' || !$theLoaiId || !$thoiLuong || !in_array($doTuoi, ['P','K','T13','T16','T18'], true)) {
            $loi = 'Vui lòng nhập đầy đủ thông tin phim hợp lệ.';
        } else {
            $khoPhim->them([
                'the_loai_id'     => $theLoaiId,
                'ten'             => $ten,
                'dao_dien'        => $daoDien,
                'dien_vien'       => trim(chuoi($_POST['dien_vien'] ?? '')),
                'thoi_luong'      => $thoiLuong,
                'do_tuoi'         => $doTuoi,
                'ngay_khoi_chieu' => $ngayKC,
                'poster'          => 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?auto=format&fit=crop&w=500&q=80',
                'mo_ta'           => $moTa,
                'trang_thai'      => 'dang_chieu',
            ]);
            flash("Đã thêm phim \"{$ten}\" thành công.");
            header('Location: quan-tri.php');
            exit;
        }
    } elseif ($act === 'xoa_phim') {
        $idXoa = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($idXoa) {
            try {
                $khoPhim->xoa($idXoa);
                flash("Đã xóa phim #{$idXoa}.");
                header('Location: quan-tri.php');
                exit;
            } catch (PDOException $e) {
                $loi = (($e->errorInfo[1] ?? 0) === 1451)
                    ? 'Không thể xóa phim này vì đã có suất chiếu hoặc vé bán liên quan (ràng buộc khóa ngoại 1451).'
                    : 'Lỗi khi xóa phim.';
            }
        }
    } elseif ($act === 'them_suat') {
        $phimId   = filter_var($_POST['phim_id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $phongId  = filter_var($_POST['phong_chieu_id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $ngayChieu = trim(chuoi($_POST['ngay_chieu'] ?? ''));
        $gioBd     = trim(chuoi($_POST['gio_bat_dau'] ?? ''));
        $batDau    = str_replace('T', ' ', trim(chuoi($_POST['bat_dau'] ?? '')));
        $ketThuc   = str_replace('T', ' ', trim(chuoi($_POST['ket_thuc'] ?? '')));
        $giaCoBan  = filter_var($_POST['gia_co_ban'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);

        if ($ngayChieu !== '' && $gioBd !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $ngayChieu) && preg_match('/^\d{2}:\d{2}$/', $gioBd)) {
            $batDau = $ngayChieu . ' ' . $gioBd . ':00';
            if ($phimId && ($phimRow = $khoPhim->timTheoId($phimId))) {
                $phutTong = (int)$phimRow['thoi_luong'] + 15;
                $ketThuc = date('Y-m-d H:i:s', strtotime($batDau) + $phutTong * 60);
            }
        }

        if (!$phimId || !$phongId || $batDau === '' || $ketThuc === '' || $giaCoBan === false) {
            $loi = 'Thông tin suất chiếu chưa hợp lệ.';
        } elseif (strtotime($ketThuc) <= strtotime($batDau)) {
            $loi = 'Thời gian kết thúc phải sau thời gian bắt đầu.';
        } else {
            $khoRap->themSuatChieu($phimId, $phongId, $batDau, $ketThuc, $giaCoBan);
            flash('Đã mở suất chiếu mới.');
            header('Location: quan-tri.php');
            exit;
        }
    }
}

$dsTheLoai = $khoPhim->danhSachTheLoai();
$dsPhim    = $khoPhim->trang([], 'moi', 30, 0);
$dsPhong   = $khoRap->danhSachPhongChieu();
$dsSuat    = $khoRap->danhSachSuatChieu(null, null, false);
$tb        = flash();

$tieuDe = 'Quản trị rạp CineMini';
$trang  = 'quan-tri';
require __DIR__ . '/inc/header.php';
?>
<main class="container py-4">
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <h1 class="h3 fw-bold mb-0">Quản trị Rạp Phim Mini</h1>
    <a href="thong-ke.php" class="btn btn-outline-primary btn-sm">Xem Thống kê doanh thu</a>
  </div>

  <?php if ($tb): ?><div class="alert alert-success"><?= e($tb) ?></div><?php endif; ?>
  <?php if ($loi !== ''): ?><div class="alert alert-danger" role="alert"><?= e($loi) ?></div><?php endif; ?>

  <div class="row g-4 mb-4">
    <!-- Thêm phim -->
    <div class="col-lg-6">
      <section class="cm-panel h-100">
        <h2 class="h5 fw-bold mb-3">Thêm phim mới</h2>
        <form method="post" action="quan-tri.php">
          <?= csrfField() ?>
          <input type="hidden" name="hanh_dong" value="them_phim">
          <div class="row g-2">
            <div class="col-md-8 mb-2">
              <label for="ten-phim" class="form-label small fw-semibold">Tên phim</label>
              <input type="text" id="ten-phim" name="ten" class="form-control form-control-sm" required>
            </div>
            <div class="col-md-4 mb-2">
              <label for="do-tuoi" class="form-label small fw-semibold">Độ tuổi</label>
              <select id="do-tuoi" name="do_tuoi" class="form-select form-select-sm">
                <option value="P">P</option><option value="K">K</option><option value="T13">T13</option><option value="T16">T16</option><option value="T18">T18</option>
              </select>
            </div>
            <div class="col-md-6 mb-2">
              <label for="the-loai-id" class="form-label small fw-semibold">Thể loại</label>
              <select id="the-loai-id" name="the_loai_id" class="form-select form-select-sm" required>
                <?php foreach ($dsTheLoai as $tl): ?>
                  <option value="<?= (int)$tl['id'] ?>"><?= e($tl['ten']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-6 mb-2">
              <label for="dao-dien" class="form-label small fw-semibold">Đạo diễn</label>
              <input type="text" id="dao-dien" name="dao_dien" class="form-control form-control-sm" required>
            </div>
            <div class="col-md-6 mb-2">
              <label for="thoi-luong" class="form-label small fw-semibold">Thời lượng (phút)</label>
              <input type="number" id="thoi-luong" name="thoi_luong" class="form-control form-control-sm" value="110" min="15" max="360" required>
            </div>
            <div class="col-md-6 mb-2">
              <label for="ngay-kc" class="form-label small fw-semibold">Ngày khởi chiếu</label>
              <input type="date" id="ngay-kc" name="ngay_khoi_chieu" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>" required>
            </div>
            <div class="col-12 mb-2">
              <label for="mo-ta" class="form-label small fw-semibold">Mô tả ngắn</label>
              <textarea id="mo-ta" name="mo_ta" rows="2" class="form-control form-control-sm"></textarea>
            </div>
          </div>
          <button type="submit" class="btn btn-primary btn-sm mt-2">Lưu phim</button>
        </form>
      </section>
    </div>

    <!-- Thêm suất chiếu -->
    <div class="col-lg-6">
      <section class="cm-panel h-100">
        <h2 class="h5 fw-bold mb-3">Mở suất chiếu mới</h2>
        <form method="post" action="quan-tri.php">
          <?= csrfField() ?>
          <input type="hidden" name="hanh_dong" value="them_suat">
          <div class="mb-2">
            <label for="sc-phim" class="form-label small fw-semibold">Chọn phim</label>
            <select id="sc-phim" name="phim_id" class="form-select form-select-sm" required>
              <?php foreach ($dsPhim as $p): ?>
                <option value="<?= (int)$p['id'] ?>" data-duration="<?= (int)$p['thoi_luong'] ?>">
                  <?= e($p['ten']) ?> (<?= (int)$p['thoi_luong'] ?> phút)
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="row g-2">
            <div class="col-md-6 mb-2">
              <label for="sc-phong" class="form-label small fw-semibold">Phòng chiếu</label>
              <select id="sc-phong" name="phong_chieu_id" class="form-select form-select-sm" required>
                <?php foreach ($dsPhong as $pc): ?>
                  <option value="<?= (int)$pc['id'] ?>"><?= e($pc['ten']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-6 mb-2">
              <label for="sc-gia" class="form-label small fw-semibold">Giá cơ bản (VNĐ)</label>
              <select id="sc-gia" name="gia_co_ban" class="form-select form-select-sm" required>
                <option value="45000">45.000 đ (Suất thường / Sáng)</option>
                <option value="50000" selected>50.000 đ (Tiêu chuẩn)</option>
                <option value="55000">55.000 đ (Chiều / Tối)</option>
                <option value="60000">60.000 đ (Giờ vàng)</option>
                <option value="65000">65.000 đ (Cuối tuần / Đặc biệt)</option>
                <option value="75000">75.000 đ (Suất IMAX / VIP)</option>
              </select>
            </div>
            <div class="col-md-6 mb-2">
              <label for="sc-ngay" class="form-label small fw-semibold">Chọn ngày chiếu</label>
              <select id="sc-ngay" name="ngay_chieu" class="form-select form-select-sm" required>
                <?php
                  $thu = ['Chủ Nhật', 'Thứ Hai', 'Thứ Ba', 'Thứ Tư', 'Thứ Năm', 'Thứ Sáu', 'Thứ Bảy'];
                  for ($i = 0; $i < 14; $i++) {
                      $ts = strtotime("+{$i} days");
                      $val = date('Y-m-d', $ts);
                      $nhan = $thu[(int)date('w', $ts)] . ', ' . date('d/m/Y', $ts) . ($i === 0 ? ' (Hôm nay)' : '');
                      echo '<option value="' . e($val) . '">' . e($nhan) . '</option>';
                  }
                ?>
              </select>
            </div>
            <div class="col-md-6 mb-2">
              <label for="sc-gio" class="form-label small fw-semibold">Khung giờ bắt đầu</label>
              <select id="sc-gio" name="gio_bat_dau" class="form-select form-select-sm" required>
                <?php foreach (['08:30', '09:30', '10:45', '12:15', '13:45', '15:00', '16:30', '17:30', '18:15', '19:00', '19:45', '20:30', '21:15', '22:00', '22:45'] as $g): ?>
                  <option value="<?= $g ?>" <?= $g === '19:00' ? 'selected' : '' ?>><?= $g ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
          <div class="small text-cm-muted mt-1 mb-2" id="sc-ket-thuc-preview">
            Dự kiến kết thúc: <strong class="text-white" id="sc-kt-text">--:--</strong> (tự động cộng thời lượng phim + 15 phút dọn phòng)
          </div>
          <input type="hidden" name="bat_dau" id="sc-bd-hidden">
          <input type="hidden" name="ket_thuc" id="sc-kt-hidden">
          <button type="submit" class="btn cm-btn-orange btn-sm mt-1">Tạo suất chiếu</button>
        </form>
        <script>
        (function () {
          var selPhim = document.getElementById('sc-phim');
          var selNgay = document.getElementById('sc-ngay');
          var selGio  = document.getElementById('sc-gio');
          var ktText  = document.getElementById('sc-kt-text');
          var bdHide  = document.getElementById('sc-bd-hidden');
          var ktHide  = document.getElementById('sc-kt-hidden');
          if (!selPhim || !selNgay || !selGio) return;

          function capNhatKetThuc() {
            var opt = selPhim.options[selPhim.selectedIndex];
            var dur = parseInt(opt ? opt.getAttribute('data-duration') : '120', 10) || 120;
            var ngay = selNgay.value;
            var gio = selGio.value;
            var parts = gio.split(':');
            var start = new Date(ngay + 'T' + gio + ':00');
            if (isNaN(start.getTime())) return;
            var end = new Date(start.getTime() + (dur + 15) * 60000);
            var pad = function (n) { return String(n).padStart(2, '0'); };
            var endDate = end.getFullYear() + '-' + pad(end.getMonth() + 1) + '-' + pad(end.getDate());
            var endTime = pad(end.getHours()) + ':' + pad(end.getMinutes());
            bdHide.value = ngay + ' ' + gio + ':00';
            ktHide.value = endDate + ' ' + endTime + ':00';
            ktText.textContent = endTime + ' ngày ' + pad(end.getDate()) + '/' + pad(end.getMonth() + 1) + ' (' + dur + 'p + 15p)';
          }
          selPhim.addEventListener('change', capNhatKetThuc);
          selNgay.addEventListener('change', capNhatKetThuc);
          selGio.addEventListener('change', capNhatKetThuc);
          capNhatKetThuc();
        })();
        </script>
      </section>
    </div>
  </div>

  <!-- Danh sách phim -->
  <section class="cm-panel mb-4">
    <h2 class="h5 fw-bold mb-3">Danh sách phim mới nhất</h2>
    <div class="table-responsive">
      <table class="table table-sm table-bordered align-middle mb-0">
        <thead class="table-light">
          <tr><th>ID</th><th>Tên phim</th><th>Thể loại</th><th>Thời lượng</th><th>Độ tuổi</th><th>Thao tác</th></tr>
        </thead>
        <tbody>
          <?php foreach ($dsPhim as $p): ?>
            <tr>
              <td>#<?= (int)$p['id'] ?></td>
              <td class="fw-semibold"><?= e($p['ten']) ?></td>
              <td class="small"><?= e($p['ten_the_loai']) ?></td>
              <td><?= (int)$p['thoi_luong'] ?> phút</td>
              <td><span class="cm-age-tag"><?= e($p['do_tuoi']) ?></span></td>
              <td>
                <form method="post" action="quan-tri.php" class="d-inline">
                  <?= csrfField() ?>
                  <input type="hidden" name="hanh_dong" value="xoa_phim">
                  <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                  <button type="submit" class="btn btn-outline-danger btn-sm">Xóa</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>

  <!-- Danh sách suất chiếu -->
  <section class="cm-panel">
    <h2 class="h5 fw-bold mb-3">Các suất chiếu đang quản lý</h2>
    <div class="table-responsive">
      <table class="table table-sm table-bordered align-middle mb-0">
        <thead class="table-light">
          <tr><th>ID</th><th>Phim</th><th>Phòng</th><th>Thời gian</th><th class="text-end">Giá gốc</th><th class="text-end">Đã bán</th><th>Sơ đồ</th></tr>
        </thead>
        <tbody>
          <?php foreach ($dsSuat as $s): ?>
            <tr>
              <td>#<?= (int)$s['id'] ?></td>
              <td class="fw-semibold"><?= e($s['ten_phim']) ?></td>
              <td class="small"><?= e($s['ten_phong']) ?></td>
              <td class="small text-nowrap"><?= e(date('H:i d/m/Y', strtotime($s['bat_dau']))) ?></td>
              <td class="text-end"><?= e(vnd((int)$s['gia_co_ban'])) ?></td>
              <td class="text-end"><?= (int)$s['da_ban'] ?>/<?= (int)$s['tong_ghe'] ?></td>
              <td><a href="chon-ghe.php?suat_id=<?= (int)$s['id'] ?>" class="btn btn-outline-primary btn-sm">Xem ghế</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
</main>
<?php require __DIR__ . '/inc/footer.php'; ?>
