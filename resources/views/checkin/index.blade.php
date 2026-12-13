@extends('layouts.app')

@section('title', 'Soát vé QR | CineMini')

@section('content')
<main class="container py-4 pb-5">
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div>
      <h1 class="h3 fw-bold text-uppercase mb-1">Soát Vé QR Tại Cổng</h1>
      <p class="small text-cm-muted mb-0">Quét mã QR bằng camera hoặc nhập mã vé thủ công. Lịch sử cập nhật tức thì.</p>
    </div>
    <form method="get" action="{{ url('/soat-ve') }}" class="d-flex align-items-center gap-2">
      <label for="select-suat" class="small text-cm-muted text-nowrap">Suất chiếu:</label>
      <select name="suat_id" id="select-suat" class="form-select form-select-sm" onchange="this.form.submit()">
        @foreach($dsSuat as $sc)
          <option value="{{ $sc->id }}" @selected((int) $sc->id === (int) $suatId)>
            {{ date('H:i d/m', strtotime($sc->bat_dau)) }} - {{ $sc->ten_phim }} ({{ $sc->ten_phong }})
          </option>
        @endforeach
      </select>
    </form>
  </div>

  <div class="row g-4">
    <div class="col-lg-5">
      <section class="cm-panel">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h2 class="h6 fw-bold text-uppercase mb-0">Máy Quét Camera</h2>
          <div class="d-flex gap-2">
            <button type="button" id="btn-bat-camera" class="btn cm-btn-orange btn-sm">Bật camera</button>
            <button type="button" id="btn-tat-camera" class="btn btn-outline-light btn-sm" disabled>Tắt</button>
          </div>
        </div>

        <div id="qr-reader" data-suat-id="{{ (int) $suatId }}" class="mb-3 rounded overflow-hidden bg-black" style="min-height: 220px;"></div>

        <form id="form-soat-ve" class="d-flex gap-2 mb-3">
          <input type="text" id="ma-ve-input" class="form-control form-control-sm" placeholder="Nhập hoặc quét mã vé (VD: VE-CM...)" required>
          <button type="submit" class="btn cm-btn-orange btn-sm text-nowrap">Kiểm tra</button>
        </form>

        <div id="scan-result-container" aria-live="polite"></div>
      </section>
    </div>

    <div class="col-lg-7">
      <section class="cm-panel">
        <h2 class="h6 fw-bold text-uppercase mb-3">Lịch Sử Soát Vé Gần Đây</h2>
        <div class="table-responsive">
          <table class="table table-dark table-hover align-middle mb-0 small">
            <thead>
              <tr>
                <th>Thời gian</th>
                <th>Khách / Ghế</th>
                <th>Kết quả</th>
                <th>Ghi chú</th>
              </tr>
            </thead>
            <tbody id="lich-su-soat-tbody">
              @forelse($lichSu as $ls)
                <tr>
                  <td class="small text-nowrap">{{ date('H:i:s', strtotime($ls->thoi_gian)) }}</td>
                  <td class="small">
                    @if($ls->ma_ghe)
                      <strong>{{ $ls->ma_ghe }}</strong> - {{ $ls->ten_khach }}
                    @else
                      ---
                    @endif
                  </td>
                  <td>
                    @if($ls->ket_qua === 'hop_le')
                      <span class="badge bg-success">Hợp lệ</span>
                    @elseif($ls->ket_qua === 'da_dung')
                      <span class="badge bg-warning text-dark">Đã dùng</span>
                    @elseif($ls->ket_qua === 'sai_suat')
                      <span class="badge bg-danger">Sai suất</span>
                    @else
                      <span class="badge bg-secondary">Không tồn tại</span>
                    @endif
                  </td>
                  <td class="small">{{ $ls->ghi_chu }}</td>
                </tr>
              @empty
                <tr>
                  <td colspan="4" class="text-center text-cm-muted py-4">Chưa có lượt soát vé nào cho suất chiếu này.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </section>
    </div>
  </div>
</main>
@endsection

@push('scripts')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script type="module" src="{{ asset('js/soat-ve.js') }}"></script>
@endpush
