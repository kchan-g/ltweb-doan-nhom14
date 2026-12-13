@extends('layouts.app')

@section('title', 'Trang chủ & Lịch chiếu')

@section('content')
@if($heroSlides->isNotEmpty())
<section class="cm-hero" aria-label="Phim nổi bật">
  <div id="cmHeroCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5500">
    <div class="carousel-inner">
      @foreach($heroSlides as $idx => $slide)
        <div class="carousel-item {{ $idx === 0 ? 'active' : '' }}">
          <div class="cm-hero__slide">
            <div class="cm-hero__bg" style="background-image:url('{{ \App\Support\AssetHelper::url($slide->poster) }}');"></div>
            <div class="cm-hero__overlay"></div>
            <div class="container cm-hero__content">
              <div class="row align-items-center">
                <div class="col-lg-8">
                  <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge bg-danger fw-bold px-2 py-1">{{ $slide->do_tuoi }}</span>
                    <span class="small text-cm-muted">{{ $slide->theLoai?->ten }} &bull; {{ $slide->thoi_luong }} phút</span>
                  </div>
                  <h1 class="display-5 fw-bold text-uppercase mb-3">{{ $slide->ten }}</h1>
                  <p class="text-cm-muted mb-4" style="max-width:600px;">
                    {{ \Illuminate\Support\Str::limit($slide->mo_ta, 175) }}
                  </p>
                  <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('phim.show', $slide->id) }}" class="btn cm-btn-orange px-4 py-2">
                      <i class="bi bi-ticket-perforated-fill me-1"></i> Mua vé
                    </a>
                    <a href="{{ route('phim.show', $slide->id) }}" class="btn btn-outline-light px-4 py-2">
                      <i class="bi bi-info-circle me-1"></i> Xem chi tiết
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      @endforeach
    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#cmHeroCarousel" data-bs-slide="prev" aria-label="Phim trước">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#cmHeroCarousel" data-bs-slide="next" aria-label="Phim tiếp">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
    </button>
  </div>

  @if($topHotStrip->isNotEmpty())
  <div class="cm-hot-strip">
    <div class="container">
      <div class="d-flex align-items-center justify-content-between mb-3">
        <div class="d-flex align-items-center gap-2">
          <span class="badge bg-danger px-2 py-1 fw-bold"><i class="bi bi-fire me-1"></i>HOT</span>
          <h2 class="h6 fw-bold text-uppercase mb-0 text-white">Phim Hot Trong Tháng</h2>
        </div>
        <a href="{{ route('phim.index') }}" class="small text-decoration-none" style="color:var(--cm-orange);">Xem tất cả &rarr;</a>
      </div>

      <div class="cm-hot-strip__grid">
        @foreach($topHotStrip as $rankIdx => $hp)
          <a href="{{ route('phim.show', $hp->id) }}" class="cm-hot-card">
            <span class="cm-hot-card__rank" aria-hidden="true">{{ $rankIdx + 1 }}</span>
            <div class="cm-hot-card__poster">
              <img src="{{ \App\Support\AssetHelper::url($hp->poster) }}" alt="{{ $hp->ten }}" loading="lazy">
            </div>
            <div class="cm-hot-card__title">{{ $hp->ten }}</div>
          </a>
        @endforeach
      </div>
    </div>
  </div>
  @endif
</section>
@endif

<div class="cm-marquee-wrap" aria-hidden="true">
  <div class="cm-marquee-band cm-marquee-band--orange">
    <div class="cm-marquee-track">
      <span>CHÀO MỪNG BẠN ĐẾN VỚI CI NÊ MA</span><span>&bull;</span>
      <span>CHÀO MỪNG BẠN ĐẾN VỚI CI NÊ MA</span><span>&bull;</span>
      <span>CHÀO MỪNG BẠN ĐẾN VỚI CI NÊ MA</span><span>&bull;</span>
      <span>CHÀO MỪNG BẠN ĐẾN VỚI CI NÊ MA</span><span>&bull;</span>
      <span>CHÀO MỪNG BẠN ĐẾN VỚI CI NÊ MA</span>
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
  <nav class="cm-stepper" aria-label="Quy trình đặt vé">
    <div class="cm-step is-active"><span class="cm-step__circle">1</span><span class="cm-step__label">Trang chủ</span></div>
    <div class="cm-step"><span class="cm-step__circle">2</span><span class="cm-step__label">Chọn phim</span></div>
    <div class="cm-step"><span class="cm-step__circle">3</span><span class="cm-step__label">Đặt vé</span></div>
    <div class="cm-step"><span class="cm-step__circle">4</span><span class="cm-step__label">Thanh toán</span></div>
  </nav>

  <section class="mb-5" aria-label="Danh sách phim">
    <div class="gx-section-header">
      <div class="d-flex align-items-center flex-wrap gap-4">
        <h2 class="gx-section-title">Phim</h2>
        <div class="gx-tabs" role="tablist">
          <button type="button" id="gx-tab-dang-chieu" class="gx-tab-btn is-active" data-gx-tab="dang-chieu" role="tab" aria-selected="true" aria-controls="gx-panel-dang-chieu">Đang chiếu</button>
        </div>
      </div>
      <a href="{{ route('phim.index') }}" class="btn btn-outline-primary btn-sm px-3">
        Xem tất cả <i class="bi bi-chevron-right"></i>
      </a>
    </div>

    <div id="gx-panel-dang-chieu" class="row g-3 g-md-4" role="tabpanel" aria-labelledby="gx-tab-dang-chieu">
      @foreach($phimDangChieu as $p)
        <div class="col-6 col-md-4 col-lg-3">
          <article class="gx-movie-card">
            <div class="gx-poster-wrap">
              <img src="{{ \App\Support\AssetHelper::url($p->poster) }}" alt="Poster {{ $p->ten }}" class="gx-poster-img" loading="lazy">
              <span class="gx-age-badge gx-age-badge--{{ $p->do_tuoi }}">{{ $p->do_tuoi }}</span>
              <span class="gx-duration-badge"><i class="bi bi-clock me-1"></i>{{ $p->thoi_luong }}p</span>
              <div class="gx-poster-overlay">
                <a href="{{ route('phim.show', $p->id) }}" class="btn cm-btn-orange btn-sm w-75">
                  <i class="bi bi-ticket-perforated-fill me-1"></i> Mua vé
                </a>
                <a href="{{ route('phim.show', $p->id) }}" class="btn btn-outline-light btn-sm w-75">
                  Xem chi tiết
                </a>
              </div>
            </div>
            <h3 class="gx-movie-title">
              <a href="{{ route('phim.show', $p->id) }}">{{ $p->ten }}</a>
            </h3>
            <div class="small text-cm-muted">{{ $p->theLoai?->ten }}</div>
          </article>
        </div>
      @endforeach
    </div>

    <div id="gx-panel-sap-chieu" class="row g-3 g-md-4 d-none" role="tabpanel" aria-labelledby="gx-tab-sap-chieu">
      @forelse($phimSapChieu as $p)
        <div class="col-6 col-md-4 col-lg-3">
          <article class="gx-movie-card">
            <div class="gx-poster-wrap">
              <img src="{{ \App\Support\AssetHelper::url($p->poster) }}" alt="Poster {{ $p->ten }}" class="gx-poster-img" loading="lazy">
              <span class="gx-age-badge gx-age-badge--{{ $p->do_tuoi }}">{{ $p->do_tuoi }}</span>
              <span class="gx-duration-badge">{{ date('d/m', strtotime($p->ngay_khoi_chieu)) }}</span>
              <div class="gx-poster-overlay">
                <a href="{{ route('phim.show', $p->id) }}" class="btn btn-outline-light btn-sm w-75">Xem chi tiết</a>
              </div>
            </div>
            <h3 class="gx-movie-title"><a href="{{ route('phim.show', $p->id) }}">{{ $p->ten }}</a></h3>
            <div class="small text-cm-muted">{{ $p->theLoai?->ten }}</div>
          </article>
        </div>
      @empty
        <div class="col-12">
          <div class="cm-panel text-center py-4 text-cm-muted">Hiện chưa có phim sắp chiếu mới.</div>
        </div>
      @endforelse
    </div>
  </section>

  <section id="lich-chieu" aria-label="Lịch chiếu phim theo ngày">
    <div class="gx-section-header">
      <div>
        <h2 class="gx-section-title mb-1">Lịch Chiếu Tại Rạp</h2>
        <p class="small text-cm-muted mb-0">Chọn ngày và suất chiếu để mở sơ đồ ghế ngồi.</p>
      </div>
    </div>

    <div class="cm-date-squares mb-4">
      <a href="{{ route('home') }}#lich-chieu" class="cm-date-square {{ $ngayLoc === '' ? 'is-active' : '' }}">
        <span class="cm-date-square__day"><i class="bi bi-calendar3"></i></span>
        <span class="cm-date-square__month">Tất cả</span>
      </a>
      @foreach($ngayCoSuat as $dIso => $dInfo)
        <a href="{{ route('home', ['ngay' => $dIso]) }}#lich-chieu"
           class="cm-date-square {{ $ngayLoc === $dIso ? 'is-active' : '' }}">
          <span class="cm-date-square__day">{{ $dInfo['day'] }}</span>
          <span class="cm-date-square__month">{{ $dInfo['month'] }}</span>
        </a>
      @endforeach
    </div>

    @if(empty($theoPhim))
      <div class="cm-panel text-center py-5">
        <p class="fw-semibold mb-2">Chưa có suất chiếu nào trong ngày đã chọn.</p>
        <a href="{{ route('home') }}#lich-chieu" class="btn btn-outline-primary btn-sm">Xem toàn bộ lịch chiếu</a>
      </div>
    @else
      <div class="d-flex flex-column gap-3">
        @foreach($theoPhim as $p)
          <article class="cm-movie-row">
            <a href="{{ route('phim.show', $p['phim_id']) }}" class="flex-shrink-0">
              <img src="{{ \App\Support\AssetHelper::url($p['poster'] ?? '') }}" alt="Poster {{ $p['ten_phim'] }}" class="cm-poster" width="115" height="168">
            </a>
            <div class="flex-grow-1">
              <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                <span class="cm-age-tag">{{ $p['do_tuoi'] }}</span>
                <span class="small text-cm-muted">{{ $p['ten_the_loai'] }} &bull; {{ $p['thoi_luong'] }} phút</span>
              </div>
              <h3 class="h5 fw-bold mb-1">
                <a href="{{ route('phim.show', $p['phim_id']) }}" class="text-decoration-none text-white">
                  {{ $p['ten_phim'] }}
                </a>
              </h3>
              <p class="small text-cm-muted mb-3">
                {{ \Illuminate\Support\Str::limit($p['mo_ta'], 210) }}
                <a href="{{ route('phim.show', $p['phim_id']) }}" class="text-decoration-none fw-semibold ms-1" style="color:var(--cm-orange);">Xem chi tiết &rarr;</a>
              </p>

              <div class="d-flex flex-wrap gap-2">
                @foreach($p['suat'] as $sc)
                  @php $con = max(0, (int)$sc->tong_ghe - (int)$sc->da_ban); @endphp
                  <a href="{{ url('/chon-ghe/' . $sc->id) }}" class="gx-showtime-btn">
                    <span class="gx-showtime-btn__time">{{ date('H:i', strtotime($sc->bat_dau)) }}</span>
                    <span class="gx-showtime-btn__meta">{{ date('d/m', strtotime($sc->bat_dau)) }} &bull; Còn {{ $con }} ghế</span>
                  </a>
                @endforeach
              </div>
            </div>
          </article>
        @endforeach
      </div>
    @endif
  </section>
</main>
@endsection

@push('scripts')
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
@endpush
