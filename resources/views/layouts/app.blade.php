<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Trang chủ') | CI NÊ MA - Xem là mê</title>
  <meta name="description" content="Hệ thống đặt vé xem phim trực tuyến Dark Cinema có chọn ghế và vé điện tử QR - CI NÊ MA.">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="icon" type="image/jpeg" href="{{ asset('img/logo-cinema.jpg') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ @filemtime(public_path('css/style.css')) }}">
</head>
<body class="d-flex flex-column min-vh-100">
  <header class="cm-header">
    <div class="container d-flex align-items-center justify-content-between gap-3 flex-wrap py-2">
      <a href="{{ route('home') }}" class="cm-brand text-decoration-none">
        <img src="{{ asset('img/logo-cinema.jpg') }}" alt="Logo CI NÊ MA" class="cm-brand__logo">
        <span class="cm-brand__text">
          <span class="cm-brand__name">CI NÊ MA</span>
          <span class="cm-brand__sub">Xem là mê</span>
        </span>
      </a>

      <button type="button" class="cm-menu-btn btn btn-outline-light btn-sm d-lg-none" id="cm-menu-toggle" aria-expanded="false" aria-controls="cm-nav">
        Menu
      </button>

      <nav id="cm-nav" class="cm-nav" aria-label="Điều hướng chính">
        <ul class="cm-nav__list list-unstyled mb-0">
          <li>
            <a href="{{ route('home') }}" class="cm-nav__link {{ request()->routeIs('home') ? 'is-active' : '' }}">
              Phim &amp; Lịch chiếu
            </a>
          </li>
          <li>
            <a href="{{ route('phim.index') }}" class="cm-nav__link {{ request()->routeIs('phim.*') ? 'is-active' : '' }}">
              Kho phim
            </a>
          </li>
          @auth
            <li>
              <a href="{{ route('tickets.index') }}" class="cm-nav__link {{ request()->routeIs('tickets.*') ? 'is-active' : '' }}">
                Vé của tôi
              </a>
            </li>
            @if(in_array(auth()->user()->vai_tro, ['quan_tri', 'ban_to_chuc', 'nhan_vien_soat_ve'], true))
              <li>
                <a href="{{ route('checkin.index') }}" class="cm-nav__link {{ request()->routeIs('checkin.*') ? 'is-active' : '' }}">
                  Soát vé QR
                </a>
              </li>
            @endif
            @if(in_array(auth()->user()->vai_tro, ['quan_tri', 'ban_to_chuc'], true))
              <li>
                <a href="{{ route('admin.index') }}" class="cm-nav__link {{ request()->routeIs('admin.index') ? 'is-active' : '' }}">
                  Quản trị
                </a>
              </li>
              <li>
                <a href="{{ route('admin.stats') }}" class="cm-nav__link {{ request()->routeIs('admin.stats') ? 'is-active' : '' }}">
                  Thống kê
                </a>
              </li>
            @endif
          @endauth
        </ul>
      </nav>

      <div class="d-flex align-items-center gap-2">
        <span class="cm-lang-pill d-none d-sm-inline-flex align-items-center gap-1" aria-label="Ngôn ngữ Tiếng Việt">
          <span class="cm-lang-dot"></span> VIE
        </span>
        @guest
          <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">Đăng nhập</a>
          <a href="{{ route('register') }}" class="btn cm-btn-orange btn-sm">Đăng ký</a>
        @else
          <a href="{{ route('password.edit') }}" class="cm-user-pill d-none d-md-inline-flex align-items-center gap-2 text-decoration-none">
            <span class="cm-user-pill__avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
            <span>{{ auth()->user()->name }}</span>
          </a>
          <form method="post" action="{{ route('logout') }}" class="m-0">
            @csrf
            <button type="submit" class="btn btn-outline-light btn-sm">Đăng xuất</button>
          </form>
        @endguest
      </div>
    </div>
  </header>

  @if(session('success') || session('error'))
    <div class="container pt-3">
      @if(session('success'))
        <div class="alert alert-success cm-alert-rich mb-0" role="status">
          <span class="cm-alert-rich__icon text-success"><i class="bi bi-check-circle-fill"></i></span>
          <div>
            <div class="fw-bold small text-uppercase text-success">Thành công</div>
            <div class="small">{{ session('success') }}</div>
          </div>
        </div>
      @endif
      @if(session('error'))
        <div class="alert alert-danger cm-alert-rich mb-0 mt-2" role="alert">
          <span class="cm-alert-rich__icon text-danger"><i class="bi bi-exclamation-octagon-fill"></i></span>
          <div>
            <div class="fw-bold small text-uppercase text-danger">Có lỗi xảy ra</div>
            <div class="small">{{ session('error') }}</div>
          </div>
        </div>
      @endif
    </div>
  @endif

  @yield('content')

  <footer class="cm-footer mt-auto">
    <div class="container py-5">
      <div class="row g-4">
        <div class="col-lg-4 col-md-6">
          <div class="d-flex align-items-center gap-2 mb-3">
            <img src="{{ asset('img/logo-cinema.jpg') }}" alt="Logo CI NÊ MA" class="cm-brand__logo">
            <div>
              <strong class="text-white fs-5 d-block lh-1">CI NÊ MA</strong>
              <small style="color:var(--cm-orange);font-size:0.72rem;font-weight:700;">XEM LÀ MÊ</small>
            </div>
          </div>
          <p class="small text-cm-muted mb-2">
            Hệ thống đặt vé xem phim trực tuyến Laravel MVC — chọn ghế theo thời gian thực và nhận vé điện tử QR.
          </p>
          <div class="small text-cm-muted">
            459 Tôn Đức Thắng, Liên Chiểu, Đà Nẵng
          </div>
        </div>

        <div class="col-lg-2 col-md-6 col-6">
          <h3 class="cm-footer__heading">Giới thiệu</h3>
          <ul class="list-unstyled cm-footer__links">
            <li><a href="{{ route('home') }}">Trang chủ</a></li>
            <li><a href="{{ route('phim.index') }}">Kho phim (30 phim)</a></li>
            <li><a href="{{ route('home') }}#lich-chieu">Lịch chiếu theo ngày</a></li>
          </ul>
        </div>

        <div class="col-lg-3 col-md-6 col-6">
          <h3 class="cm-footer__heading">Góc điện ảnh</h3>
          <ul class="list-unstyled cm-footer__links">
            <li><a href="{{ route('phim.index', ['trang_thai' => 'dang_chieu']) }}">Phim đang chiếu</a></li>
            <li><a href="{{ route('phim.index', ['trang_thai' => 'sap_chieu']) }}">Phim sắp chiếu</a></li>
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
        <span>&copy; {{ date('Y') }} CI NÊ MA Cinema (Laravel {{ app()->version() }}).</span>
        <span>Đặt vé trực tuyến &amp; Vé QR 24/7</span>
      </div>
    </div>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script type="module" src="{{ asset('js/main.js') }}"></script>
  @stack('scripts')
</body>
</html>
