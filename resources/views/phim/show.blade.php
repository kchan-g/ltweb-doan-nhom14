@extends('layouts.app')

@section('title', $phim->ten)

@section('content')
<section class="gx-detail-hero">
  <div class="gx-detail-hero__bg" style="background-image:url('{{ \App\Support\AssetHelper::url($phim->poster) }}');"></div>
  <div class="container gx-detail-hero__content">
    <nav aria-label="Breadcrumb" class="small text-cm-muted mb-3">
      <a href="{{ route('home') }}" class="text-cm-muted text-decoration-none">Trang chủ</a> /
      <a href="{{ route('phim.index') }}" class="text-cm-muted text-decoration-none">Kho phim</a> /
      <span class="text-white">{{ $phim->ten }}</span>
    </nav>

    <div class="row g-4 align-items-center">
      <div class="col-md-3 col-sm-5">
        <img src="{{ \App\Support\AssetHelper::url($phim->poster) }}" alt="Poster {{ $phim->ten }}"
             class="img-fluid rounded-3 shadow-lg w-100 border border-secondary"
             style="aspect-ratio:2/3;object-fit:cover;">
      </div>
      <div class="col-md-9 col-sm-7">
        <div class="d-flex align-items-center flex-wrap gap-2 mb-2">
          <span class="cm-age-tag">{{ $phim->do_tuoi }}</span>
          <a href="{{ route('phim.index', ['tl' => $phim->the_loai_id]) }}" class="badge bg-dark border border-secondary text-white text-decoration-none">
            {{ $phim->theLoai?->ten }}
          </a>
          <span class="badge {{ $phim->trang_thai === 'dang_chieu' ? 'bg-success' : 'bg-secondary' }}">
            {{ $phim->trang_thai === 'dang_chieu' ? 'Đang chiếu' : 'Sắp chiếu' }}
          </span>
        </div>

        <h1 class="h2 fw-bold text-uppercase mb-3">{{ $phim->ten }}</h1>
        <div class="mb-4 text-light" style="max-width:740px;line-height:1.7;">
          {!! nl2br(e($phim->mo_ta)) !!}
        </div>

        <dl class="row small mb-4 g-2">
          <dt class="col-sm-3 col-lg-2 text-cm-muted">Đạo diễn</dt>
          <dd class="col-sm-9 col-lg-10 mb-0">{{ $phim->dao_dien }}</dd>
          <dt class="col-sm-3 col-lg-2 text-cm-muted">Diễn viên</dt>
          <dd class="col-sm-9 col-lg-10 mb-0">{{ $phim->dien_vien ?: 'Đang cập nhật' }}</dd>
          <dt class="col-sm-3 col-lg-2 text-cm-muted">Thời lượng</dt>
          <dd class="col-sm-9 col-lg-10 mb-0">{{ $phim->thoi_luong }} phút</dd>
          <dt class="col-sm-3 col-lg-2 text-cm-muted">Khởi chiếu</dt>
          <dd class="col-sm-9 col-lg-10 mb-0">{{ date('d/m/Y', strtotime($phim->ngay_khoi_chieu)) }}</dd>
          @if($giaTu !== null)
            <dt class="col-sm-3 col-lg-2 text-cm-muted">Giá vé từ</dt>
            <dd class="col-sm-9 col-lg-10 mb-0 fw-bold" style="color:var(--cm-orange);">{{ number_format($giaTu, 0, ',', '.') }} đ</dd>
          @endif
        </dl>

        @if($dsSuat->isNotEmpty())
          <a href="#suat-chieu" class="btn cm-btn-orange px-4 py-2">
            <i class="bi bi-ticket-perforated-fill me-1"></i> Đặt vé ngay
          </a>
        @endif
      </div>
    </div>
  </div>
</section>

<main class="container py-4 pb-5">
  <section id="suat-chieu" class="cm-panel">
    <div class="gx-section-header mb-3">
      <h2 class="gx-section-title">Chọn Suất Chiếu</h2>
    </div>

    @if($dsSuat->isEmpty())
      <div class="text-center py-4">
        <p class="text-cm-muted mb-3">Phim hiện chưa có suất chiếu mở bán.</p>
        <a href="{{ route('home') }}#lich-chieu" class="btn cm-btn-orange btn-sm">Xem lịch chiếu các phim khác</a>
      </div>
    @else
      <div class="d-flex flex-wrap gap-3">
        @foreach($dsSuat as $sc)
          @php $con = max(0, (int)$sc->tong_ghe - (int)$sc->da_ban); @endphp
          <a href="{{ url('/chon-ghe/' . $sc->id) }}" class="gx-showtime-btn text-decoration-none" style="min-width:170px;padding:12px 16px;">
            <span class="gx-showtime-btn__time">{{ date('H:i', strtotime($sc->bat_dau)) }} &bull; {{ date('d/m', strtotime($sc->bat_dau)) }}</span>
            <span class="gx-showtime-btn__meta mt-1">{{ $sc->ten_phong }} &bull; {{ number_format($sc->gia_co_ban, 0, ',', '.') }} đ</span>
            <span class="badge bg-warning text-dark mt-2">Còn {{ $con }}/{{ $sc->tong_ghe }} ghế</span>
          </a>
        @endforeach
      </div>
    @endif
  </section>
</main>
@endsection
