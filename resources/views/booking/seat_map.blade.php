@extends('layouts.app')

@section('title', 'Chọn ghế - ' . $suat->ten_phim . ' | CineMini')

@section('content')
<main class="container py-4 pb-5">
  <nav class="cm-stepper" aria-label="Quy trình đặt vé">
    <div class="cm-step is-done">
      <span class="cm-step__circle"><i class="bi bi-check-lg"></i></span>
      <span class="cm-step__label">Trang chủ</span>
    </div>
    <div class="cm-step is-done">
      <span class="cm-step__circle"><i class="bi bi-check-lg"></i></span>
      <span class="cm-step__label">Chọn phim</span>
    </div>
    <div class="cm-step is-active">
      <span class="cm-step__circle">3</span>
      <span class="cm-step__label">Đặt vé</span>
    </div>
    <div class="cm-step">
      <span class="cm-step__circle">4</span>
      <span class="cm-step__label">Thanh toán</span>
    </div>
  </nav>

  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
      <nav aria-label="Breadcrumb" class="small text-cm-muted mb-1">
        <a href="{{ url('/') }}" class="text-cm-muted text-decoration-none">Trang chủ</a> /
        <a href="{{ url('/phim/' . $suat->phim_id) }}" class="text-cm-muted text-decoration-none">{{ $suat->ten_phim }}</a> /
        <span class="text-white">Chọn ghế</span>
      </nav>
      <h1 class="h4 fw-bold mb-0 text-uppercase">{{ $suat->ten_phim }}</h1>
    </div>

    <div class="hold-timer-box" id="hold-timer-box" data-giay="{{ (int) $giayConLai }}">
      <i class="bi bi-clock-history"></i>
      <span>Giữ ghế tạm:</span>
      <span id="hold-timer-text">{{ $giayConLai > 0 ? gmdate('i:s', (int) $giayConLai) : '10:00' }}</span>
    </div>
  </div>

  @if(session('error'))
    <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
  @endif

  @guest
    <div class="alert alert-warning d-flex justify-content-between align-items-center flex-wrap gap-2">
      <span>Bạn cần đăng nhập để giữ ghế 10 phút và nhận vé QR.</span>
      <a href="{{ url('/dang-nhap') }}" class="btn cm-btn-orange btn-sm">Đăng nhập ngay</a>
    </div>
  @endguest

  <form method="post" action="{{ url('/dat-ve') }}" id="form-dat-ve" class="cinema-layout-3col" data-suat-id="{{ (int) $suat->id }}">
    @csrf
    <input type="hidden" name="suat_id" value="{{ (int) $suat->id }}">

    {{-- CỘT TRÁI: Thông tin phim & đổi suất chiếu nhanh --}}
    <aside class="cm-panel cinema-col-info">
      <div class="d-flex gap-3 align-items-start mb-3">
        <img src="{{ \App\Support\AssetHelper::url($suat->poster) }}" alt="Poster {{ $suat->ten_phim }}"
             class="rounded border border-secondary flex-shrink-0" width="76" height="112" style="object-fit:cover;">
        <div>
          <span class="cm-age-tag mb-1">{{ $suat->do_tuoi }}</span>
          <h2 class="h6 fw-bold mb-1">{{ $suat->ten_phim }}</h2>
          <div class="small text-cm-muted">{{ $suat->ten_the_loai }}</div>
          <div class="small text-cm-muted">{{ (int) $suat->thoi_luong }} phút</div>
        </div>
      </div>

      <hr class="border-secondary border-opacity-25">

      <div class="small fw-bold text-uppercase mb-2" style="color:var(--cm-orange);">Suất chiếu phim này</div>
      <div class="d-flex flex-wrap gap-2">
        @foreach($suatCungPhim as $sc)
          <a href="{{ url('/chon-ghe/' . $sc->id) }}"
             class="gx-showtime-btn {{ (int) $sc->id === (int) $suat->id ? 'is-current' : '' }}"
             style="min-width:100px;padding:6px 10px;">
            <span class="gx-showtime-btn__time">{{ date('H:i', strtotime($sc->bat_dau)) }}</span>
            <span class="gx-showtime-btn__meta">{{ date('d/m', strtotime($sc->bat_dau)) }} &bull; {{ $sc->ten_phong }}</span>
          </a>
        @endforeach
      </div>
    </aside>

    {{-- CỘT GIỮA: Sơ đồ ghế --}}
    <section class="cm-panel" aria-label="Sơ đồ ghế phòng chiếu">
      <h2 class="h6 fw-bold text-center text-uppercase mb-3">Chọn Ghế Ngồi</h2>
      <div class="cinema-screen">Màn hình</div>
      <div id="seat-status-msg" class="small text-cm-muted text-center mb-3" aria-live="polite">
        Chọn tối đa 6 ghế. Sơ đồ tự động đồng bộ mỗi 4 giây.
      </div>

      <div class="seat-map-scroll">
        <div class="seat-grid-rows">
          @foreach($theoHang as $hangChu => $dsGheHang)
            <div class="seat-row">
              <span class="seat-row__label">{{ $hangChu }}</span>
              @foreach($dsGheHang as $idx => $g)
                @if($idx === 5)
                  <span aria-hidden="true"></span>
                @endif
                @php
                  $lop = 'seat-item';
                  if ((int) $g['hang_ve_id'] === 2) $lop .= ' seat-item--vip';
                  if ((int) $g['hang_ve_id'] === 3) $lop .= ' seat-item--doi';
                  $disabled = false;
                  $checked = false;
                  if ($g['trang_thai'] === 'da_ban') {
                      $lop .= ' seat-item--da-ban';
                      $disabled = true;
                  } elseif ($g['trang_thai'] === 'dang_giu') {
                      $lop .= ' seat-item--dang-giu';
                      $disabled = true;
                  } elseif ($g['trang_thai'] === 'dang_giu_boi_toi') {
                      $lop .= ' seat-item--chon';
                      $checked = true;
                  }
                @endphp
                <label class="{{ $lop }}"
                       data-ghe-id="{{ (int) $g['id'] }}"
                       data-ma-ghe="{{ $g['ma_ghe'] }}"
                       data-hang="{{ $g['ten_hang'] }}"
                       data-gia="{{ (int) $g['gia_ve'] }}"
                       title="{{ $g['ma_ghe'] . ' - ' . $g['ten_hang'] . ' (' . number_format($g['gia_ve'], 0, ',', '.') . ' đ)' }}">
                  <input type="checkbox" name="ghe_ids[]" value="{{ (int) $g['id'] }}" @checked($checked) @disabled($disabled)>
                  <span>{{ $g['ma_ghe'] }}</span>
                </label>
              @endforeach
            </div>
          @endforeach
        </div>
      </div>

      <div class="seat-legend" role="group" aria-label="Chú thích màu ghế">
        <span class="seat-legend__item"><span class="seat-legend__swatch seat-legend__swatch--std" aria-hidden="true"></span> Standard</span>
        <span class="seat-legend__item"><span class="seat-legend__swatch seat-legend__swatch--vip" aria-hidden="true"></span> VIP</span>
        <span class="seat-legend__item"><span class="seat-legend__swatch seat-legend__swatch--doi" aria-hidden="true"></span> Ghế đôi</span>
        <span class="seat-legend__item"><span class="seat-legend__swatch seat-legend__swatch--chon" aria-hidden="true">✓</span> Đang chọn</span>
        <span class="seat-legend__item"><span class="seat-legend__swatch seat-legend__swatch--giu" aria-hidden="true"></span> Đang giữ</span>
        <span class="seat-legend__item"><span class="seat-legend__swatch seat-legend__swatch--ban" aria-hidden="true">×</span> Đã bán</span>
      </div>
    </section>

    {{-- CỘT PHẢI: Vé xem phim & Thanh toán --}}
    <aside class="cm-panel">
      <div class="d-flex align-items-center justify-content-between mb-3">
        <h2 class="h6 fw-bold text-uppercase mb-0">Vé Xem Phim</h2>
        <span class="badge bg-dark border border-secondary">{{ $suat->ten_phong }}</span>
      </div>

      <div class="small text-cm-muted mb-3">
        <div>Ngày: <strong class="text-white">{{ date('d/m/Y', strtotime($suat->bat_dau)) }}</strong></div>
        <div>Giờ chiếu: <strong class="text-white">{{ date('H:i', strtotime($suat->bat_dau)) }}</strong></div>
      </div>

      <ul id="selected-seats-list" class="list-unstyled small mb-3">
        @if(empty($gheDangGiuCuaToi))
          <li class="text-cm-muted">Chưa chọn ghế nào.</li>
        @else
          @foreach($gheDangGiuCuaToi as $gd)
            <li class="d-flex justify-content-between py-1 border-bottom border-secondary border-opacity-25">
              <span>{{ $gd['ma_ghe'] }} ({{ $gd['ten_hang'] }})</span>
              <strong>{{ number_format($gd['gia_ve'], 0, ',', '.') }} đ</strong>
            </li>
          @endforeach
        @endif
      </ul>

      <div class="d-flex justify-content-between align-items-center py-2 border-top border-bottom border-secondary border-opacity-25 mb-3">
        <span class="fw-semibold">Tổng Cộng:</span>
        <strong class="fs-5" style="color: var(--cm-orange);" id="total-price">
          @php $tong = array_sum(array_column($gheDangGiuCuaToi, 'gia_ve')); @endphp
          {{ $tong > 0 ? number_format($tong, 0, ',', '.') . ' đ' : '0 đ' }}
        </strong>
      </div>

      <div class="mb-3">
        <label for="phuong-thuc" class="form-label small fw-semibold">Hình thức thanh toán</label>
        <select name="phuong_thuc" id="phuong-thuc" class="form-select form-select-sm">
          <option value="vietqr" selected>Thanh toán trực tuyến (VietQR)</option>
          <option value="gia_lap_online">Thanh toán nhanh (Giả lập)</option>
          <option value="tai_quay">Thanh toán tại quầy</option>
        </select>
      </div>

      <button type="submit" class="btn cm-btn-orange w-100 py-2" @disabled(!auth()->check())>
        Thanh Toán &amp; Nhận Vé QR
      </button>
    </aside>
  </form>
</main>
@endsection

@push('scripts')
<script type="module" src="{{ asset('js/chon-ghe.js') }}?v={{ @filemtime(public_path('js/chon-ghe.js')) }}"></script>
@endpush
