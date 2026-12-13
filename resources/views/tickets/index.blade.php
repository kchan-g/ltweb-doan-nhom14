@extends('layouts.app')

@section('title', 'Vé điện tử QR của tôi')

@section('content')
<main class="container py-4 pb-5">
  <div class="gx-section-header">
    <div>
      <h1 class="gx-section-title mb-1">Vé Điện Tử QR Của Tôi</h1>
      <p class="small text-cm-muted mb-0">Xuất trình mã QR cho nhân viên soát vé tại cửa phòng chiếu.</p>
    </div>
    <a href="{{ route('home') }}" class="btn cm-btn-orange btn-sm px-3">Đặt thêm vé</a>
  </div>

  @if(session('success'))
    <div class="alert alert-success" role="status">{{ session('success') }}</div>
  @endif

  @if($dsVe->isEmpty())
    <div class="cm-panel text-center py-5">
      <p class="fw-semibold mb-2">Bạn chưa đặt vé nào.</p>
      <a href="{{ route('home') }}" class="btn cm-btn-orange btn-sm">Xem lịch chiếu ngay</a>
    </div>
  @else
    <div class="ticket-grid">
      @foreach($dsVe as $v)
        @php
          $daSoat = $v->da_soat_luc !== null;
          $choThanhToan = ($v->trang_thai_don ?? 'da_thanh_toan') === 'cho_thanh_toan';
        @endphp
        <article class="eticket">
          <div class="eticket__header">
            <h2 class="fw-bold small text-truncate text-uppercase mb-0">{{ $v->ten_phim }}</h2>
            @if($choThanhToan)
              <span class="badge bg-warning text-dark">Chờ thanh toán</span>
            @else
              <span class="badge {{ $daSoat ? 'bg-secondary' : 'bg-success' }}">
                {{ $daSoat ? 'Đã vào rạp' : 'Đã xác nhận' }}
              </span>
            @endif
          </div>

          <div class="eticket__body">
            @if($choThanhToan)
              <div class="eticket__qr text-center text-dark small fw-semibold" style="font-size:0.72rem;">
                Quét VietQR để mở khóa vé
              </div>
            @else
              <div class="eticket__qr" data-qr-code="{{ $v->ma_ve }}" role="img" aria-label="Mã QR vé {{ $v->ma_ghe }}"></div>
            @endif
            <div class="flex-grow-1">
              <div class="small text-cm-muted">{{ $v->ten_phong }}</div>
              <div class="fw-bold mb-2">{{ date('H:i', strtotime($v->bat_dau)) }} &bull; {{ date('d/m/Y', strtotime($v->bat_dau)) }}</div>
              <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge fs-6" style="background:var(--cm-orange-btn);">Ghế {{ $v->ma_ghe }}</span>
                <span class="small fw-semibold">{{ $v->ten_hang }}</span>
              </div>
              <div class="small text-cm-muted">Giá vé: <strong class="text-white">{{ number_format($v->gia_ve, 0, ',', '.') }} đ</strong></div>
              @if($daSoat)
                <div class="small text-success mt-1">Đã soát: {{ date('H:i d/m', strtotime($v->da_soat_luc)) }}</div>
              @endif
            </div>
          </div>

          <div class="eticket__footer flex-wrap gap-2">
            <span class="text-cm-muted">Đơn: <strong class="text-white">{{ $v->ma_don }}</strong></span>
            @if($choThanhToan)
              <div class="d-flex align-items-center gap-2 ms-auto">
                <a href="{{ url('/thanh-toan-vietqr/' . $v->ma_don) }}" class="btn cm-btn-orange btn-sm py-0 px-2">
                  Thanh toán VietQR
                </a>
                <form method="post" action="{{ url('/don-ve/' . $v->ma_don . '/huy') }}" class="m-0" onsubmit="return confirm('Hủy đơn #{{ $v->ma_don }} và trả lại ghế trống?');">
                  @csrf
                  <button type="submit" class="btn btn-outline-danger btn-sm py-0 px-2">Hủy</button>
                </form>
              </div>
            @else
              <code class="small" style="color:var(--cm-orange);">{{ $v->ma_ve }}</code>
            @endif
          </div>
        </article>
      @endforeach
    </div>
  @endif
</main>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script type="module" src="{{ asset('js/ve-qr.js') }}"></script>
@endpush
