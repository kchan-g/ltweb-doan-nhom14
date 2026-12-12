<?php
declare(strict_types=1);
?>
  <footer class="cm-footer mt-auto">
    <div class="container py-5">
      <div class="row g-4">
        <div class="col-lg-4 col-md-6">
          <div class="d-flex align-items-center gap-2 mb-3">
            <img src="img/logo-cinema.jpg" alt="Logo CI NÊ MA" class="cm-brand__logo">
            <div>
              <strong class="text-white fs-5 d-block lh-1">CI NÊ MA</strong>
              <small style="color:var(--cm-orange);font-size:0.72rem;font-weight:700;">XEM LÀ MÊ</small>
            </div>
          </div>
          <p class="small text-cm-muted mb-2">
            Hệ thống đặt vé xem phim trực tuyến Dark Cinema — chọn ghế theo thời gian thực và nhận vé điện tử QR.
          </p>
          <div class="small text-cm-muted">
            459 Tôn Đức Thắng, Liên Chiểu, Đà Nẵng
          </div>
        </div>

        <div class="col-lg-2 col-md-6 col-6">
          <h3 class="cm-footer__heading">Giới thiệu</h3>
          <ul class="list-unstyled cm-footer__links">
            <li><a href="index.php">Trang chủ</a></li>
            <li><a href="phim.php">Kho phim (30 phim)</a></li>
            <li><a href="index.php#lich-chieu">Lịch chiếu theo ngày</a></li>
          </ul>
        </div>

        <div class="col-lg-3 col-md-6 col-6">
          <h3 class="cm-footer__heading">Góc điện ảnh</h3>
          <ul class="list-unstyled cm-footer__links">
            <li><a href="phim.php?trang_thai=dang_chieu">Phim đang chiếu</a></li>
            <li><a href="phim.php?trang_thai=sap_chieu">Phim sắp chiếu</a></li>
            <li><a href="ve-cua-toi.php">Vé điện tử QR của tôi</a></li>
          </ul>
        </div>

        <div class="col-lg-3 col-md-6">
          <h3 class="cm-footer__heading">Hỗ trợ</h3>
          <ul class="list-unstyled cm-footer__links">
            <li>Hotline: <strong class="text-white">(0236) 3841 323</strong></li>
            <li>Giờ mở cửa: 08:30 – 23:30</li>
            <li>Đồ án LTW08 — ĐH Sư phạm – ĐHĐN</li>
          </ul>
        </div>
      </div>

      <hr class="border-secondary border-opacity-25 my-4">
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 small text-cm-muted">
        <span>&copy; <?= date('Y') ?> CineMini Cinema.</span>
        <span>Đặt vé trực tuyến &amp; Vé QR 24/7</span>
      </div>
    </div>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script type="module" src="js/main.js"></script>
</body>
</html>
