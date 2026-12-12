<?php
/**
 * dang-nhap.php — Đăng nhập với chống đoán mật khẩu (5 lần / 15 phút -> 429) và đổi mã phiên.
 */

declare(strict_types=1);

require __DIR__ . '/inc/config.php';

if (daDangNhap()) {
    header('Location: index.php');
    exit;
}

$loi = '';
$emailCu = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim(chuoi($_POST['email'] ?? ''));
    $mk    = chuoi($_POST['mat_khau'] ?? '');
    $emailCu = $email;

    if ($email === '' || $mk === '') {
        $loi = 'Vui lòng nhập đầy đủ email và mật khẩu.';
    } elseif (soLanSai($email) >= 5) {
        http_response_code(429);
        $loi = 'Bạn đã nhập sai quá nhiều lần. Vui lòng thử lại sau 15 phút.';
    } else {
        $st = db()->prepare('SELECT id, mat_khau FROM nguoi_dung WHERE email = ?');
        $st->execute([$email]);
        $nd = $st->fetch();

        if ($nd && password_verify($mk, $nd['mat_khau'])) {
            if (password_needs_rehash($nd['mat_khau'], PASSWORD_DEFAULT)) {
                $moi = password_hash($mk, PASSWORD_DEFAULT);
                db()->prepare('UPDATE nguoi_dung SET mat_khau = ? WHERE id = ?')->execute([$moi, $nd['id']]);
            }
            db()->prepare('DELETE FROM dang_nhap_sai WHERE email = ?')->execute([$email]);
            dangNhap((int)$nd['id']);
            flash('Đăng nhập thành công.');
            header('Location: index.php');
            exit;
        }

        ghiLanSai($email);
        $loi = 'Sai email hoặc mật khẩu.';
    }
}

$tb = flash();
$tieuDe = 'Đăng nhập';
require __DIR__ . '/inc/header.php';
?>
<main class="container py-5">
  <div class="cm-panel mx-auto" style="max-width:440px;">
    <h1 class="h4 fw-bold mb-3">Đăng nhập CineMini</h1>

    <?php if ($tb): ?><div class="alert alert-info"><?= e($tb) ?></div><?php endif; ?>
    <?php if ($loi !== ''): ?><div class="alert alert-danger" role="alert"><?= e($loi) ?></div><?php endif; ?>

    <form method="post" action="dang-nhap.php">
      <?= csrfField() ?>
      <div class="mb-3">
        <label for="email" class="form-label small fw-semibold">Email</label>
        <input type="email" id="email" name="email" value="<?= e($emailCu) ?>" class="form-control" required>
      </div>
      <div class="mb-3">
        <label for="mat_khau" class="form-label small fw-semibold">Mật khẩu</label>
        <input type="password" id="mat_khau" name="mat_khau" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-primary w-100">Đăng nhập</button>
    </form>

    <div class="mt-3 pt-3 border-top small text-muted">
      <div>Chưa có tài khoản? <a href="dang-ky.php">Đăng ký ngay</a></div>
      <div class="mt-2">
        <strong>Tài khoản thử (pass: <code>matkhau123</code>):</strong><br>
        Khách: <code>lan@cinemini.vn</code> | Soát vé: <code>soatve@cinemini.vn</code> | Quản trị: <code>admin@cinemini.vn</code>
      </div>
    </div>
  </div>
</main>
<?php require __DIR__ . '/inc/footer.php'; ?>
