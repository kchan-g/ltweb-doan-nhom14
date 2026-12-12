<?php
/**
 * dang-ky.php — Đăng ký tài khoản khách hàng (không nhận vai_tro từ form, băm mật khẩu password_hash).
 */

declare(strict_types=1);

require __DIR__ . '/inc/config.php';

if (daDangNhap()) {
    header('Location: index.php');
    exit;
}

$loi = [];
$f = ['ho_ten' => '', 'email' => '', 'sdt' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $f['ho_ten'] = trim(chuoi($_POST['ho_ten'] ?? ''));
    $f['email']  = mb_strtolower(trim(chuoi($_POST['email'] ?? '')));
    $f['sdt']    = trim(chuoi($_POST['so_dien_thoai'] ?? ''));
    $mk          = chuoi($_POST['mat_khau'] ?? '');

    if (mb_strlen($f['ho_ten']) < 2 || mb_strlen($f['ho_ten']) > 100) {
        $loi['ho_ten'] = 'Họ tên từ 2 đến 100 ký tự.';
    }
    if (!filter_var($f['email'], FILTER_VALIDATE_EMAIL)) {
        $loi['email'] = 'Email không hợp lệ.';
    }
    if (mb_strlen($mk) < 8) {
        $loi['mat_khau'] = 'Mật khẩu tối thiểu 8 ký tự.';
    }

    if (!$loi) {
        try {
            $hash = password_hash($mk, PASSWORD_DEFAULT);
            $st = db()->prepare(
                "INSERT INTO nguoi_dung (email, ho_ten, mat_khau, vai_tro, so_dien_thoai)
                 VALUES (?, ?, ?, 'khach_hang', ?)"
            );
            $st->execute([$f['email'], $f['ho_ten'], $hash, $f['sdt'] !== '' ? $f['sdt'] : null]);
            dangNhap((int)db()->lastInsertId());
            flash('Đăng ký tài khoản thành công!');
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if (($e->errorInfo[1] ?? 0) === 1062) {
                $loi['email'] = 'Email này đã được đăng ký.';
            } else {
                throw $e;
            }
        }
    }
}

$tieuDe = 'Đăng ký tài khoản';
require __DIR__ . '/inc/header.php';
?>
<main class="container py-5">
  <div class="cm-panel mx-auto" style="max-width:460px;">
    <h1 class="h4 fw-bold mb-3">Đăng ký tài khoản CineMini</h1>

    <form method="post" action="dang-ky.php">
      <?= csrfField() ?>
      <div class="mb-3">
        <label for="ho_ten" class="form-label small fw-semibold">Họ và tên</label>
        <input type="text" id="ho_ten" name="ho_ten" value="<?= e($f['ho_ten']) ?>" class="form-control" required>
        <?php if (isset($loi['ho_ten'])): ?><div class="text-danger small mt-1"><?= e($loi['ho_ten']) ?></div><?php endif; ?>
      </div>
      <div class="mb-3">
        <label for="email" class="form-label small fw-semibold">Email</label>
        <input type="email" id="email" name="email" value="<?= e($f['email']) ?>" class="form-control" required>
        <?php if (isset($loi['email'])): ?><div class="text-danger small mt-1"><?= e($loi['email']) ?></div><?php endif; ?>
      </div>
      <div class="mb-3">
        <label for="sdt" class="form-label small fw-semibold">Số điện thoại (tùy chọn)</label>
        <input type="tel" id="sdt" name="so_dien_thoai" value="<?= e($f['sdt']) ?>" class="form-control">
      </div>
      <div class="mb-3">
        <label for="mat_khau" class="form-label small fw-semibold">Mật khẩu (≥ 8 ký tự)</label>
        <input type="password" id="mat_khau" name="mat_khau" class="form-control" minlength="8" required>
        <?php if (isset($loi['mat_khau'])): ?><div class="text-danger small mt-1"><?= e($loi['mat_khau']) ?></div><?php endif; ?>
      </div>
      <button type="submit" class="btn btn-primary w-100">Tạo tài khoản</button>
    </form>
    <p class="small text-muted mt-3 mb-0">Đã có tài khoản? <a href="dang-nhap.php">Đăng nhập</a></p>
  </div>
</main>
<?php require __DIR__ . '/inc/footer.php'; ?>
