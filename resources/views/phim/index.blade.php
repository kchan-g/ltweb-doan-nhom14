@extends('layouts.app')

@section('title', 'Kho phim')

@section('content')
<main class="container py-4 pb-5">
  <div class="gx-section-header">
    <div>
      <h1 class="gx-section-title mb-1">Kho Phim CI NÊ MA ({{ $dsPhim->total() }})</h1>
      <p class="small text-cm-muted mb-0">Khám phá 30 bộ phim chiếu rạp mới nhất.</p>
    </div>

    <div class="gx-tabs" role="tablist">
      <a href="{{ route('phim.index', array_merge(request()->except('trang_thai', 'page'))) }}"
         class="gx-tab-btn text-decoration-none {{ $trangThai === '' ? 'is-active' : '' }}">Tất cả</a>
      <a href="{{ route('phim.index', array_merge(request()->except('page'), ['trang_thai' => 'dang_chieu'])) }}"
         class="gx-tab-btn text-decoration-none {{ $trangThai === 'dang_chieu' ? 'is-active' : '' }}">Đang chiếu</a>
      <a href="{{ route('phim.index', array_merge(request()->except('page'), ['trang_thai' => 'sap_chieu'])) }}"
         class="gx-tab-btn text-decoration-none {{ $trangThai === 'sap_chieu' ? 'is-active' : '' }}">Sắp chiếu</a>
    </div>
  </div>

  <form method="get" action="{{ route('phim.index') }}" class="cm-panel mb-4">
    @if($trangThai !== '')
      <input type="hidden" name="trang_thai" value="{{ $trangThai }}">
    @endif
    <div class="row g-2 align-items-end">
      <div class="col-md-4">
        <label for="q" class="form-label small fw-semibold">Từ khóa (tên phim / đạo diễn)</label>
        <input type="text" id="q" name="q" value="{{ $q }}" class="form-control form-control-sm" placeholder="VD: Sakamoto, Dune, Trại Giam...">
      </div>
      <div class="col-md-3">
        <label for="tl" class="form-label small fw-semibold">Thể loại</label>
        <select id="tl" name="tl" class="form-select form-select-sm">
          <option value="">Tất cả thể loại</option>
          @foreach($dsTheLoai as $item)
            <option value="{{ $item->id }}" {{ $item->id === $tl ? 'selected' : '' }}>{{ $item->ten }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2">
        <label for="do_tuoi" class="form-label small fw-semibold">Độ tuổi</label>
        <select id="do_tuoi" name="do_tuoi" class="form-select form-select-sm">
          <option value="">Tất cả</option>
          @foreach(['P', 'K', 'T13', 'T16', 'T18'] as $dt)
            <option value="{{ $dt }}" {{ $doTuoi === $dt ? 'selected' : '' }}>{{ $dt }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2">
        <label for="sx" class="form-label small fw-semibold">Sắp xếp</label>
        <select id="sx" name="sx" class="form-select form-select-sm">
          <option value="moi" {{ $sx === 'moi' ? 'selected' : '' }}>Mới nhất</option>
          <option value="ten" {{ $sx === 'ten' ? 'selected' : '' }}>Tên A–Z</option>
          <option value="thoi-luong" {{ $sx === 'thoi-luong' ? 'selected' : '' }}>Thời lượng giảm dần</option>
          <option value="cu" {{ $sx === 'cu' ? 'selected' : '' }}>Khởi chiếu cũ nhất</option>
        </select>
      </div>
      <div class="col-md-1 d-grid">
        <button type="submit" class="btn cm-btn-orange btn-sm">Lọc</button>
      </div>
    </div>
  </form>

  @if($dsPhim->isEmpty())
    <div class="cm-panel text-center py-5">
      <p class="fw-semibold mb-2">Không tìm thấy bộ phim nào phù hợp.</p>
      <a href="{{ route('phim.index') }}" class="btn btn-outline-primary btn-sm">Xóa bộ lọc</a>
    </div>
  @else
    <div class="row g-3 g-md-4 mb-4">
      @foreach($dsPhim as $p)
        <div class="col-6 col-md-4 col-lg-3">
          <article class="gx-movie-card">
            <div class="gx-poster-wrap">
              <img src="{{ asset($p->poster ?: '') }}" alt="Poster {{ $p->ten }}" class="gx-poster-img" loading="lazy">
              <span class="gx-age-badge gx-age-badge--{{ $p->do_tuoi }}">{{ $p->do_tuoi }}</span>
              <span class="gx-duration-badge"><i class="bi bi-clock me-1"></i>{{ $p->thoi_luong }}p</span>
              <div class="gx-poster-overlay">
                <a href="{{ route('phim.show', $p->id) }}" class="btn cm-btn-orange btn-sm w-75">
                  <i class="bi bi-ticket-perforated-fill me-1"></i> Mua vé
                </a>
                <a href="{{ route('phim.show', $p->id) }}" class="btn btn-outline-light btn-sm w-75">Chi tiết</a>
              </div>
            </div>
            <h2 class="gx-movie-title"><a href="{{ route('phim.show', $p->id) }}">{{ $p->ten }}</a></h2>
            <div class="small text-cm-muted">{{ $p->theLoai?->ten }}</div>
          </article>
        </div>
      @endforeach
    </div>

    <div class="d-flex justify-content-center">
      {{ $dsPhim->links('pagination::bootstrap-5') }}
    </div>
  @endif
</main>
@endsection
