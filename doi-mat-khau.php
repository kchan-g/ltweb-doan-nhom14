<?php
/**
 * doi-mat-khau.php — Đổi mật khẩu tài khoản đang đăng nhập.
 */

declare(strict_types=1);

require __DIR__ . '/inc/config.php';
yeuCauDangNhap();

$loi = '';
$nd = nguoiDung();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mkCu  = chuoi($_POST['mat_khau_cu'] ?? '');
    $mkMoi = chuoi($_POST['mat_khau_moi'] ?? '');
    $mkLap = chuoi($_POST['xac_nhan_mat_khau'] ?? '');

    if ($mkCu === '' || $mkMoi === '' || $mkLap === '') {
        $loi = 'Vui lòng nhập đầy đủ các trường mật khẩu.';
    } elseif (mb_strlen($mkMoi) < 6) {
        $loi = 'Mật khẩu mới phải có ít nhất 6 ký tự.';
    } elseif ($mkMoi !== $mkLap) {
        $loi = 'Xác nhận mật khẩu mới không khớp.';
    } else {
        $st = db()->prepare('SELECT mat_khau FROM nguoi_dung WHERE id = ?');
        $st->execute([(int)$nd['id']]);
        $hashHienTai = (string)$st->fetchColumn();

        if ($hashHienTai === '' || !password_verify($mkCu, $hashHienTai)) {
            $loi = 'Mật khẩu hiện tại không đúng.';
        } else {
            $hashMoi = password_hash($mkMoi, PASSWORD_DEFAULT);
            db()->prepare('UPDATE nguoi_dung SET mat_khau = ? WHERE id = ?')
               ->execute([$hashMoi, (int)$nd['id']]);
            session_regenerate_id(true);
            flash('Đổi mật khẩu thành công.');
            header('Location: doi-mat-khau.php');
            exit;
        }
    }
}

$tb = flash();
$tieuDe = 'Đổi mật khẩu';
$trang  = '';
require __DIR__ . '/inc/header.php';
?>
<main class="container py-5" style="max-width:500px;">
  <section class="cm-panel">
    <h1 class="h4 fw-bold text-uppercase mb-1">Đổi Mật Khẩu</h1>
    <p class="small text-cm-muted mb-4">Tài khoản: <strong class="text-white"><?= e($nd['email']) ?></strong></p>

    <?php if ($tb): ?>
      <div class="alert alert-success" role="status"><?= e($tb) ?></div>
    <?php endif; ?>
    <?php if ($loi !== ''): ?>
      <div class="alert alert-danger" role="alert"><?= e($loi) ?></div>
    <?php endif; ?>

    <form method="post" action="doi-mat-khau.php">
      <?= csrfField() ?>
      <div class="mb-3">
        <label for="mk-cu" class="form-label small fw-semibold">Mật khẩu hiện tại</label>
        <input type="password" id="mk-cu" name="mat_khau_cu" class="form-control" required autocomplete="current-password">
      </div>
      <div class="mb-3">
        <label for="mk-moi" class="form-label small fw-semibold">Mật khẩu mới (tối thiểu 6 ký tự)</label>
        <input type="password" id="mk-moi" name="mat_khau_moi" class="form-control" minlength="6" required autocomplete="new-password">
      </div>
      <div class="mb-4">
        <label for="mk-lap" class="form-label small fw-semibold">Xác nhận mật khẩu mới</label>
        <input type="password" id="mk-lap" name="xac_nhan_mat_khau" class="form-control" minlength="6" required autocomplete="new-password">
      </div>
      <button type="submit" class="btn cm-btn-orange w-100">Cập nhật mật khẩu</button>
    </form>
  </section>
</main>
<?php require __DIR__ . '/inc/footer.php'; ?>
