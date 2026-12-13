@extends('layouts.app')

@section('title', 'Thanh toán VietQR - ' . $don->ma_don . ' | CineMini')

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
    <div class="cm-step is-done">
      <span class="cm-step__circle"><i class="bi bi-check-lg"></i></span>
      <span class="cm-step__label">Đặt vé</span>
    </div>
    <div class="cm-step is-active">
      <span class="cm-step__circle">4</span>
      <span class="cm-step__label">Thanh toán VietQR</span>
    </div>
  </nav>

  @if(session('success'))
    <div class="alert alert-info" role="status">{{ session('success') }}</div>
  @endif
  @if(session('error'))
    <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
  @endif

  <div class="row g-4 justify-content-center">
    <div class="col-lg-5">
      <section class="cm-panel text-center">
        <h1 class="h5 fw-bold text-uppercase mb-1">Quét Mã VietQR</h1>
        <p class="small text-cm-muted mb-3">Dùng ứng dụng Ngân hàng hoặc Ví điện tử quét mã bên dưới</p>

        <div class="bg-white p-3 rounded-3 d-inline-block mb-3 shadow-sm">
          <img src="{{ $vietQrUrl }}" alt="Mã thanh toán VietQR cho đơn {{ $don->ma_don }}"
               width="280" height="330" style="max-width:100%;height:auto;">
        </div>

        <div id="vietqr-status" class="alert alert-warning py-2 small mb-0" data-ma-don="{{ $don->ma_don }}">
          <span class="spinner-border spinner-border-sm me-1" aria-hidden="true"></span>
          Đang chờ xác nhận chuyển khoản tự động...
        </div>
      </section>
    </div>

    <div class="col-lg-6">
      <section class="cm-panel h-100 d-flex flex-column justify-content-between">
        <div>
          <h2 class="h5 fw-bold text-uppercase mb-3">Thông Tin Đơn &amp; Chuyển Khoản</h2>
          <dl class="row small mb-4 g-2">
            <dt class="col-sm-5 text-cm-muted">Phim</dt>
            <dd class="col-sm-7 fw-semibold mb-0">{{ $don->ten_phim }}</dd>
            <dt class="col-sm-5 text-cm-muted">Suất chiếu</dt>
            <dd class="col-sm-7 mb-0">{{ date('H:i d/m/Y', strtotime($don->bat_dau)) }} &bull; {{ $don->ten_phong }}</dd>
            <dt class="col-sm-5 text-cm-muted">Ghế đã giữ</dt>
            <dd class="col-sm-7 fw-bold mb-0" style="color:var(--cm-orange);">{{ $don->danh_sach_ghe }}</dd>
            <dt class="col-sm-5 text-cm-muted">Ngân hàng</dt>
            <dd class="col-sm-7 fw-semibold mb-0">{{ $bankId }}</dd>
            <dt class="col-sm-5 text-cm-muted">Số tài khoản</dt>
            <dd class="col-sm-7 mb-0">
              <code class="fs-6 text-white" id="vq-acc">{{ $accountNo }}</code>
              <button type="button" class="btn btn-outline-light btn-sm py-0 px-2 ms-1" data-copy-target="vq-acc">Chép</button>
            </dd>
            <dt class="col-sm-5 text-cm-muted">Chủ tài khoản</dt>
            <dd class="col-sm-7 mb-0">{{ $accountName }}</dd>
            <dt class="col-sm-5 text-cm-muted">Số tiền</dt>
            <dd class="col-sm-7 fs-5 fw-bold mb-0" style="color:var(--cm-orange);">{{ number_format($soTien, 0, ',', '.') }} đ</dd>
            <dt class="col-sm-5 text-cm-muted">Nội dung CK</dt>
            <dd class="col-sm-7 mb-0">
              <code class="fs-6" style="color:var(--cm-orange);" id="vq-note">{{ $noiDung }}</code>
              <button type="button" class="btn btn-outline-light btn-sm py-0 px-2 ms-1" data-copy-target="vq-note">Chép</button>
            </dd>
          </dl>

          <div class="small text-cm-muted border-top border-secondary border-opacity-25 pt-3">
            Hệ thống kiểm tra trạng thái tự động mỗi 3 giây. Sau khi API Webhook (<code>/api/webhook-vietqr</code>) nhận giao dịch thành công, vé điện tử QR sẽ được kích hoạt ngay.
          </div>
        </div>

        <div class="d-flex flex-wrap gap-2 mt-4 align-items-center">
          @if(config('app.debug'))
            <form method="post" action="{{ url('/thanh-toan-vietqr/' . $don->ma_don) }}" class="m-0">
              @csrf
              <button type="submit" class="btn cm-btn-orange btn-sm">
                Giả lập đã chuyển khoản (Test)
              </button>
            </form>
          @endif
          <form method="post" action="{{ url('/don-ve/' . $don->ma_don . '/huy') }}" class="m-0" onsubmit="return confirm('Hủy đơn này và trả lại ghế trống để chọn lại?');">
            @csrf
            <button type="submit" class="btn btn-outline-danger btn-sm">
              Hủy đơn &amp; Chọn lại ghế
            </button>
          </form>
          <a href="{{ url('/ve-cua-toi') }}" class="btn btn-outline-light btn-sm">Xem danh sách vé của tôi</a>
          @isset($giayConLai)
            <span class="small text-cm-muted ms-auto" id="vietqr-expire-countdown" data-giay="{{ (int) $giayConLai }}">
              Hạn giữ đơn: <strong class="text-warning" id="vietqr-expire-text">{{ gmdate('i:s', (int) $giayConLai) }}</strong>
            </span>
          @endisset
        </div>
      </section>
    </div>
  </div>
</main>
@endsection

@push('scripts')
<script type="module" src="{{ asset('js/vietqr.js') }}"></script>
@endpush
