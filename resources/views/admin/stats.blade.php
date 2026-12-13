@extends('layouts.app')

@section('title', 'Thống kê Doanh thu & Vé | CineMini')

@section('content')
<main class="container py-4 pb-5">
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
      <h1 class="h3 fw-bold text-uppercase mb-1">Thống Kê Doanh Thu &amp; Vé Bán</h1>
      <p class="small text-cm-muted mb-0">Chỉ tính các đơn hàng đã xác nhận thanh toán (<code>da_thanh_toan</code>).</p>
    </div>
    <div class="d-flex align-items-center gap-2 flex-wrap">
      <form method="get" action="{{ url('/thong-ke') }}" class="d-flex align-items-center gap-2 flex-wrap">
        <label for="tu-ngay" class="small text-cm-muted">Từ:</label>
        <input type="date" id="tu-ngay" name="tu_ngay" value="{{ $tuNgay ?? '' }}" class="form-control form-control-sm" style="width:auto;">
        <label for="den-ngay" class="small text-cm-muted">Đến:</label>
        <input type="date" id="den-ngay" name="den_ngay" value="{{ $denNgay ?? '' }}" class="form-control form-control-sm" style="width:auto;">
        <button type="submit" class="btn cm-btn-orange btn-sm">Lọc</button>
        @if(!empty($tuNgay) || !empty($denNgay))
          <a href="{{ url('/thong-ke') }}" class="btn btn-outline-light btn-sm">Đặt lại</a>
        @endif
      </form>
      <a href="{{ url('/quan-tri') }}" class="btn btn-outline-light btn-sm">Quay lại Quản trị</a>
    </div>
  </div>

  <div class="row g-3 mb-4">
    <div class="col-md-4">
      <div class="cm-panel">
        <div class="small text-cm-muted text-uppercase">Tổng Doanh Thu</div>
        <div class="fs-3 fw-bold mt-1" style="color:var(--cm-orange);">{{ number_format($tongDoanhThu, 0, ',', '.') }} đ</div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="cm-panel">
        <div class="small text-cm-muted text-uppercase">Số Vé Đã Bán</div>
        <div class="fs-3 fw-bold mt-1 text-white">{{ $tongVeDaBan }} vé</div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="cm-panel">
        <div class="small text-cm-muted text-uppercase">Vé Đã Soát Vào Rạp</div>
        <div class="fs-3 fw-bold mt-1 text-success">{{ $tongVeDaSoat }} / {{ $tongVeDaBan }}</div>
      </div>
    </div>
  </div>

  <div id="charts-wrapper"
       class="row g-4 mb-4"
       data-suat='@json($chartSuat)'
       data-hang='@json($chartHang)'>
    <div class="col-lg-8">
      <section class="cm-panel h-100">
        <h2 class="h6 fw-bold text-uppercase mb-3">Doanh Thu Theo Suất Chiếu</h2>
        <canvas id="chart-doanh-thu" height="120"></canvas>
      </section>
    </div>
    <div class="col-lg-4">
      <section class="cm-panel h-100">
        <h2 class="h6 fw-bold text-uppercase mb-3">Tỷ Lệ Vé Theo Hạng</h2>
        <canvas id="chart-hang-ve" height="220"></canvas>
      </section>
    </div>
  </div>

  <section class="cm-panel">
    <h2 class="h6 fw-bold text-uppercase mb-3">Chi Tiết Theo Suất Chiếu</h2>
    <div class="table-responsive">
      <table class="table table-dark table-hover align-middle mb-0 small">
        <thead>
          <tr>
            <th>Phim</th>
            <th>Phòng</th>
            <th>Giờ chiếu</th>
            <th class="text-end">Vé bán</th>
            <th class="text-end">Doanh thu</th>
          </tr>
        </thead>
        <tbody>
          @foreach($theoSuat as $sc)
            <tr>
              <td class="fw-semibold">{{ $sc->ten_phim }}</td>
              <td>{{ $sc->ten_phong }}</td>
              <td>{{ date('H:i d/m/Y', strtotime($sc->bat_dau)) }}</td>
              <td class="text-end">{{ $sc->so_ve_ban }} / {{ $sc->tong_ghe }}</td>
              <td class="text-end fw-bold" style="color:var(--cm-orange);">{{ number_format($sc->doanh_thu, 0, ',', '.') }} đ</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </section>
</main>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script type="module" src="{{ asset('js/thong-ke.js') }}"></script>
@endpush
