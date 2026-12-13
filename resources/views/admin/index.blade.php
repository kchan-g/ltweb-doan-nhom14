@extends('layouts.app')

@section('title', 'Quản trị Phim & Suất chiếu | CineMini')

@section('content')
<main class="container py-4 pb-5">
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div>
      <h1 class="h3 fw-bold text-uppercase mb-1">Quản Trị Rạp Phim</h1>
      <p class="small text-cm-muted mb-0">Thêm phim mới, upload poster an toàn và lên lịch suất chiếu theo khung giờ.</p>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ url('/soat-ve') }}" class="btn btn-outline-light btn-sm"><i class="bi bi-qr-code-scan me-1"></i>Soát vé QR</a>
      <a href="{{ url('/thong-ke') }}" class="btn cm-btn-orange btn-sm"><i class="bi bi-bar-chart-line me-1"></i>Thống kê</a>
    </div>
  </div>

  @if(session('success'))
    <div class="alert alert-success" role="status">{{ session('success') }}</div>
  @endif
  @if(session('error'))
    <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
  @endif
  @if($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0 small">
        @foreach($errors->all() as $err)
          <li>{{ $err }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <div class="row g-4 mb-4">
    {{-- Form thêm phim --}}
    <div class="col-lg-6">
      <section class="cm-panel h-100">
        <h2 class="h5 fw-bold text-uppercase mb-3" style="color:var(--cm-orange);">Thêm Phim Mới</h2>
        <form method="post" action="{{ url('/quan-tri/phim') }}" enctype="multipart/form-data" class="row g-3">
          @csrf
          <div class="col-md-8">
            <label for="ten-phim" class="form-label small fw-semibold">Tên phim</label>
            <input type="text" id="ten-phim" name="ten" class="form-control form-control-sm" required>
          </div>
          <div class="col-md-4">
            <label for="do-tuoi" class="form-label small fw-semibold">Độ tuổi</label>
            <select id="do-tuoi" name="do_tuoi" class="form-select form-select-sm">
              @foreach(['P', 'K', 'T13', 'T16', 'T18'] as $age)
                <option value="{{ $age }}">{{ $age }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-6">
            <label for="the-loai" class="form-label small fw-semibold">Thể loại</label>
            <select id="the-loai" name="the_loai_id" class="form-select form-select-sm" required>
              <option value="">-- Chọn thể loại --</option>
              @foreach($theLoai as $tl)
                <option value="{{ $tl->id }}">{{ $tl->ten }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-6">
            <label for="thoi-luong" class="form-label small fw-semibold">Thời lượng (phút)</label>
            <input type="number" id="thoi-luong" name="thoi_luong" class="form-control form-control-sm" value="120" min="15" max="360" required>
          </div>
          <div class="col-md-6">
            <label for="dao-dien" class="form-label small fw-semibold">Đạo diễn</label>
            <input type="text" id="dao-dien" name="dao_dien" class="form-control form-control-sm" required>
          </div>
          <div class="col-md-6">
            <label for="ngay-kc" class="form-label small fw-semibold">Ngày khởi chiếu</label>
            <input type="date" id="ngay-kc" name="ngay_khoi_chieu" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" required>
          </div>
          <div class="col-12">
            <label for="dien-vien" class="form-label small fw-semibold">Diễn viên</label>
            <input type="text" id="dien-vien" name="dien_vien" class="form-control form-control-sm">
          </div>
          <div class="col-12">
            <label for="poster-file" class="form-label small fw-semibold">Poster phim (JPG/PNG/WEBP, tối đa 2MB)</label>
            <input type="file" id="poster-file" name="poster_file" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.webp">
          </div>
          <div class="col-12">
            <label for="mo-ta" class="form-label small fw-semibold">Nội dung phim</label>
            <textarea id="mo-ta" name="mo_ta" rows="3" class="form-control form-control-sm"></textarea>
          </div>
          <div class="col-12">
            <button type="submit" class="btn cm-btn-orange btn-sm px-4">Lưu Phim Mới</button>
          </div>
        </form>
      </section>
    </div>

    {{-- Form thêm suất chiếu bằng bảng chọn --}}
    <div class="col-lg-6">
      <section class="cm-panel h-100">
        <h2 class="h5 fw-bold text-uppercase mb-3" style="color:var(--cm-orange);">Thêm Suất Chiếu Mới</h2>
        <form method="post" action="{{ url('/quan-tri/suat-chieu') }}" class="row g-3">
          @csrf
          <div class="col-12">
            <label for="suat-phim" class="form-label small fw-semibold">Chọn phim</label>
            <select id="suat-phim" name="phim_id" class="form-select form-select-sm" required>
              <option value="">-- Chọn phim --</option>
              @foreach($dsPhim as $p)
                <option value="{{ $p->id }}">{{ $p->ten }} ({{ $p->thoi_luong }} phút)</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-6">
            <label for="suat-phong" class="form-label small fw-semibold">Phòng chiếu</label>
            <select id="suat-phong" name="phong_chieu_id" class="form-select form-select-sm" required>
              <option value="">-- Chọn phòng chiếu --</option>
              @foreach($phongChieu as $pc)
                <option value="{{ $pc->id }}">{{ $pc->ten }} ({{ $pc->tong_ghe }} ghế)</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-6">
            <label for="suat-gia" class="form-label small fw-semibold">Giá cơ bản (VNĐ)</label>
            <select id="suat-gia" name="gia_co_ban" class="form-select form-select-sm">
              <option value="75000">75.000 đ (Tiêu chuẩn)</option>
              <option value="85000" selected>85.000 đ (Phổ biến)</option>
              <option value="95000">95.000 đ (Giờ vàng)</option>
              <option value="110000">110.000 đ (Cuối tuần / VIP)</option>
            </select>
          </div>
          <div class="col-md-6">
            <label for="ngay-chieu" class="form-label small fw-semibold">Ngày chiếu (bảng chọn)</label>
            <select id="ngay-chieu" name="ngay_chieu" class="form-select form-select-sm" required>
              <option value="">-- Chọn ngày chiếu --</option>
              @foreach($ngayOptions as $opt)
                <option value="{{ $opt['value'] }}">{{ $opt['label'] }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-6">
            <label for="gio-chieu" class="form-label small fw-semibold">Khung giờ chiếu (bảng chọn)</label>
            <select id="gio-chieu" name="gio_chieu" class="form-select form-select-sm" required>
              <option value="">-- Chọn khung giờ --</option>
              @foreach($khungGioOptions as $gio)
                <option value="{{ $gio }}">{{ $gio }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-12 pt-2">
            <button type="submit" class="btn cm-btn-orange btn-sm px-4">Tạo Suất Chiếu</button>
          </div>
        </form>

        <hr class="border-secondary border-opacity-25 my-4">
        <h3 class="h6 fw-bold text-uppercase mb-2">Suất chiếu sắp tới</h3>
        <div class="table-responsive" style="max-height:220px;">
          <table class="table table-dark table-sm align-middle mb-0 small">
            <thead>
              <tr>
                <th>Phim</th>
                <th>Phòng</th>
                <th>Giờ chiếu</th>
                <th class="text-end">Giá</th>
                <th class="text-end">Xóa</th>
              </tr>
            </thead>
            <tbody>
              @foreach($suatChieu as $sc)
                <tr>
                  <td>{{ $sc->ten_phim }}</td>
                  <td>{{ $sc->ten_phong }}</td>
                  <td>{{ date('H:i d/m', strtotime($sc->bat_dau)) }}</td>
                  <td class="text-end">{{ number_format($sc->gia_co_ban, 0, ',', '.') }} đ</td>
                  <td class="text-end">
                    <form method="post" action="{{ url('/quan-tri/suat-chieu/' . $sc->id) }}" class="d-inline" onsubmit="return confirm('Xóa suất chiếu này?');">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-outline-danger btn-sm py-0 px-2">&times;</button>
                    </form>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </section>
    </div>
  </div>

  {{-- Tạo phòng chiếu mới (tự sinh lưới ghế chuẩn) --}}
  <section class="cm-panel mb-4">
    <h2 class="h5 fw-bold text-uppercase mb-3" style="color:var(--cm-orange);">Thêm Phòng Chiếu Mới</h2>
    <form method="post" action="{{ url('/quan-tri/phong-chieu') }}" class="row g-3 align-items-end">
      @csrf
      <div class="col-md-4">
        <label for="room-name" class="form-label small fw-semibold">Tên phòng chiếu</label>
        <input type="text" id="room-name" name="ten" class="form-control form-control-sm" placeholder="VD: Phòng 03 (IMAX)" required>
      </div>
      <div class="col-md-2 col-6">
        <label for="room-rows" class="form-label small fw-semibold">Số hàng (4–12)</label>
        <input type="number" id="room-rows" name="so_hang" class="form-control form-control-sm" value="7" min="4" max="12" required>
      </div>
      <div class="col-md-2 col-6">
        <label for="room-cols" class="form-label small fw-semibold">Số cột (6–14)</label>
        <input type="number" id="room-cols" name="so_cot" class="form-control form-control-sm" value="10" min="6" max="14" required>
      </div>
      <div class="col-md-2">
        <label for="room-desc" class="form-label small fw-semibold">Mô tả ngắn</label>
        <input type="text" id="room-desc" name="mo_ta" class="form-control form-control-sm" placeholder="Màn hình lớn">
      </div>
      <div class="col-md-2">
        <button type="submit" class="btn cm-btn-orange btn-sm w-100">Tạo Phòng + Ghế</button>
      </div>
    </form>
  </section>

  {{-- Thiết kế bố cục ghế ngồi nhanh theo lưới (giống video demo) --}}
  <section class="cm-panel mb-4" id="seat-builder-section">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
      <div>
        <h2 class="h5 fw-bold text-uppercase mb-1" style="color:var(--cm-orange);">Thiết Kế Bố Cục Ghế Ngồi Nhanh</h2>
        <p class="small text-cm-muted mb-0">Chọn số hàng, số cột, chọn công cụ vẽ ghế (Standard / VIP / Ghế đôi / Lối đi) và click vào lưới để tạo nhanh.</p>
      </div>
      <span class="badge bg-dark border border-secondary px-3 py-2">Tổng ghế: <strong id="builder-seat-count" style="color:var(--cm-orange);">70</strong></span>
    </div>

    <div class="row g-4">
      <div class="col-lg-4">
        <form method="post" action="{{ url('/quan-tri/bo-cuc-ghe') }}" id="form-seat-builder">
          @csrf
          <input type="hidden" name="layout_json" id="layout-json-input">

          <div class="mb-3">
            <label for="builder-phong" class="form-label small fw-semibold">Áp dụng cho phòng chiếu</label>
            <select name="phong_chieu_id" id="builder-phong" class="form-select form-select-sm">
              @foreach($phongChieu as $pc)
                <option value="{{ $pc->id }}">{{ $pc->ten }} (Hiện có {{ $pc->tong_ghe }} ghế)</option>
              @endforeach
            </select>
          </div>

          <div class="row g-2 mb-3">
            <div class="col-6">
              <label for="builder-rows" class="form-label small fw-semibold">Số hàng (<span id="lbl-rows">7</span>)</label>
              <input type="range" id="builder-rows" class="form-range" min="4" max="12" value="7">
            </div>
            <div class="col-6">
              <label for="builder-cols" class="form-label small fw-semibold">Số cột (<span id="lbl-cols">10</span>)</label>
              <input type="range" id="builder-cols" class="form-range" min="6" max="14" value="10">
            </div>
          </div>

          <div class="mb-3">
            <div class="small fw-semibold mb-2">Công cụ vẽ ghế:</div>
            <div class="d-grid gap-2">
              <button type="button" class="btn btn-sm btn-outline-light text-start builder-tool active" data-tool="1">
                <span class="badge bg-secondary me-2">1</span> Standard (Ghế thường)
              </button>
              <button type="button" class="btn btn-sm btn-outline-light text-start builder-tool" data-tool="2">
                <span class="badge me-2" style="background:#f58020;">2</span> VIP (Ghế trung tâm)
              </button>
              <button type="button" class="btn btn-sm btn-outline-light text-start builder-tool" data-tool="3">
                <span class="badge me-2" style="background:#ec4899;">3</span> Ghế đôi (Sweetbox)
              </button>
              <button type="button" class="btn btn-sm btn-outline-secondary text-start builder-tool" data-tool="0">
                <span class="badge bg-dark border border-secondary me-2">&times;</span> Lối đi / Xóa ghế
              </button>
            </div>
          </div>

          <div class="d-flex flex-wrap gap-2 mb-3">
            <button type="button" class="btn btn-outline-light btn-sm" id="btn-preset-cinema">Mẫu rạp chuẩn (VIP giữa + Đôi cuối)</button>
          </div>

          <button type="submit" class="btn cm-btn-orange w-100 py-2 fw-bold">
            <i class="bi bi-save me-1"></i>Lưu Bố Cục Ghế
          </button>
        </form>
      </div>

      <div class="col-lg-8">
        <div class="p-3 rounded-3 border border-secondary border-opacity-25 bg-black bg-opacity-25 text-center overflow-auto">
          <div class="cinema-screen mb-3">Màn hình chiếu</div>
          <div id="seat-builder-canvas" class="cm-seat-builder-grid"></div>
        </div>
      </div>
    </div>
  </section>

  {{-- Danh sách phim --}}
  <section class="cm-panel">
    <h2 class="h5 fw-bold text-uppercase mb-3">Danh Sách Phim ({{ $dsPhim->count() }})</h2>
    <div class="table-responsive">
      <table class="table table-dark table-hover align-middle mb-0 small">
        <thead>
          <tr>
            <th>#</th>
            <th>Phim</th>
            <th>Thể loại</th>
            <th>Thời lượng</th>
            <th>Khởi chiếu</th>
            <th class="text-end">Thao tác</th>
          </tr>
        </thead>
        <tbody>
          @foreach($dsPhim as $p)
            <tr>
              <td>{{ $p->id }}</td>
              <td class="fw-semibold">{{ $p->ten }} <span class="cm-age-tag ms-1">{{ $p->do_tuoi }}</span></td>
              <td>{{ $p->ten_the_loai }}</td>
              <td>{{ $p->thoi_luong }} phút</td>
              <td>{{ date('d/m/Y', strtotime($p->ngay_khoi_chieu)) }}</td>
              <td class="text-end text-nowrap">
                <button type="button"
                        class="btn btn-outline-warning btn-sm py-0 px-2 me-1 btn-edit-movie"
                        data-bs-toggle="modal"
                        data-bs-target="#modal-sua-phim"
                        data-id="{{ $p->id }}"
                        data-ten="{{ $p->ten }}"
                        data-the-loai="{{ $p->the_loai_id }}"
                        data-dao-dien="{{ $p->dao_dien }}"
                        data-dien-vien="{{ $p->dien_vien }}"
                        data-thoi-luong="{{ $p->thoi_luong }}"
                        data-do-tuoi="{{ $p->do_tuoi }}"
                        data-ngay-kc="{{ $p->ngay_khoi_chieu }}"
                        data-trang-thai="{{ $p->trang_thai }}"
                        data-mo-ta="{{ $p->mo_ta }}">Sửa</button>
                <form method="post" action="{{ url('/quan-tri/phim/' . $p->id) }}" class="d-inline" onsubmit="return confirm('Xóa phim này?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-outline-danger btn-sm py-0 px-2">Xóa</button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </section>

  {{-- Quản lý Thể loại (Danh mục) --}}
  <section class="cm-panel mt-4">
    <h2 class="h5 fw-bold text-uppercase mb-3" style="color:var(--cm-orange);">Quản Lý Thể Loại (Danh Mục)</h2>
    <form method="post" action="{{ url('/quan-tri/the-loai') }}" class="row g-2 align-items-end mb-3">
      @csrf
      <div class="col-md-4">
        <label for="genre-name" class="form-label small fw-semibold">Tên thể loại mới</label>
        <input type="text" id="genre-name" name="ten" class="form-control form-control-sm" placeholder="VD: Khoa học viễn tưởng" required>
      </div>
      <div class="col-md-5">
        <label for="genre-desc" class="form-label small fw-semibold">Mô tả ngắn</label>
        <input type="text" id="genre-desc" name="mo_ta" class="form-control form-control-sm">
      </div>
      <div class="col-md-3">
        <button type="submit" class="btn cm-btn-orange btn-sm w-100">Thêm Thể Loại</button>
      </div>
    </form>

    <div class="table-responsive">
      <table class="table table-dark table-sm align-middle mb-0 small">
        <thead>
          <tr>
            <th>#</th>
            <th>Tên thể loại</th>
            <th>Slug</th>
            <th class="text-end">Thao tác</th>
          </tr>
        </thead>
        <tbody>
          @foreach($theLoai as $tl)
            <tr>
              <td>{{ $tl->id }}</td>
              <td>
                <form method="post" action="{{ url('/quan-tri/the-loai/' . $tl->id) }}" class="d-flex gap-2 align-items-center">
                  @csrf
                  @method('PUT')
                  <input type="text" name="ten" value="{{ $tl->ten }}" class="form-control form-control-sm" style="max-width:220px;" required>
                  <button type="submit" class="btn btn-outline-warning btn-sm py-0 px-2">Lưu</button>
                </form>
              </td>
              <td class="text-cm-muted"><code>{{ $tl->slug }}</code></td>
              <td class="text-end">
                <form method="post" action="{{ url('/quan-tri/the-loai/' . $tl->id) }}" class="d-inline" onsubmit="return confirm('Xóa thể loại {{ $tl->ten }}?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-outline-danger btn-sm py-0 px-2">Xóa</button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </section>

  {{-- Modal Sửa Phim --}}
  <div class="modal fade" id="modal-sua-phim" tabindex="-1" role="dialog" aria-modal="true" aria-labelledby="modalSuaPhimLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content bg-dark text-white border border-secondary">
        <div class="modal-header border-secondary">
          <h3 class="modal-title h5 fw-bold text-uppercase" id="modalSuaPhimLabel" style="color:var(--cm-orange);">Cập Nhật Thông Tin Phim</h3>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Đóng"></button>
        </div>
        <form method="post" id="form-sua-phim" enctype="multipart/form-data">
          @csrf
          @method('PUT')
          <div class="modal-body row g-3">
            <div class="col-md-8">
              <label for="edit-ten" class="form-label small fw-semibold">Tên phim</label>
              <input type="text" id="edit-ten" name="ten" class="form-control form-control-sm" required>
            </div>
            <div class="col-md-4">
              <label for="edit-do-tuoi" class="form-label small fw-semibold">Độ tuổi</label>
              <select id="edit-do-tuoi" name="do_tuoi" class="form-select form-select-sm">
                @foreach(['P', 'K', 'T13', 'T16', 'T18'] as $age)
                  <option value="{{ $age }}">{{ $age }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-4">
              <label for="edit-the-loai" class="form-label small fw-semibold">Thể loại</label>
              <select id="edit-the-loai" name="the_loai_id" class="form-select form-select-sm" required>
                <option value="">-- Chọn thể loại --</option>
                @foreach($theLoai as $tl)
                  <option value="{{ $tl->id }}">{{ $tl->ten }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-4">
              <label for="edit-thoi-luong" class="form-label small fw-semibold">Thời lượng (phút)</label>
              <input type="number" id="edit-thoi-luong" name="thoi_luong" class="form-control form-control-sm" min="15" max="360" required>
            </div>
            <div class="col-md-4">
              <label for="edit-trang-thai" class="form-label small fw-semibold">Trạng thái</label>
              <select id="edit-trang-thai" name="trang_thai" class="form-select form-select-sm">
                <option value="dang_chieu">Đang chiếu</option>
                <option value="sap_chieu">Sắp chiếu</option>
                <option value="ngung_chieu">Ngừng chiếu</option>
              </select>
            </div>
            <div class="col-md-6">
              <label for="edit-dao-dien" class="form-label small fw-semibold">Đạo diễn</label>
              <input type="text" id="edit-dao-dien" name="dao_dien" class="form-control form-control-sm" required>
            </div>
            <div class="col-md-6">
              <label for="edit-ngay-kc" class="form-label small fw-semibold">Ngày khởi chiếu</label>
              <input type="date" id="edit-ngay-kc" name="ngay_khoi_chieu" class="form-control form-control-sm" required>
            </div>
            <div class="col-12">
              <label for="edit-dien-vien" class="form-label small fw-semibold">Diễn viên</label>
              <input type="text" id="edit-dien-vien" name="dien_vien" class="form-control form-control-sm">
            </div>
            <div class="col-12">
              <label for="edit-poster" class="form-label small fw-semibold">Đổi poster (để trống nếu giữ nguyên)</label>
              <input type="file" id="edit-poster" name="poster_file" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.webp">
            </div>
            <div class="col-12">
              <label for="edit-mo-ta" class="form-label small fw-semibold">Nội dung phim</label>
              <textarea id="edit-mo-ta" name="mo_ta" rows="3" class="form-control form-control-sm"></textarea>
            </div>
          </div>
          <div class="modal-footer border-secondary">
            <button type="button" class="btn btn-outline-light btn-sm" data-bs-dismiss="modal">Hủy</button>
            <button type="submit" class="btn cm-btn-orange btn-sm px-4">Lưu Thay Đổi</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</main>
@endsection

@push('scripts')
<script>
(() => {
  const rowsInput = document.getElementById('builder-rows');
  const colsInput = document.getElementById('builder-cols');
  const lblRows = document.getElementById('lbl-rows');
  const lblCols = document.getElementById('lbl-cols');
  const canvas = document.getElementById('seat-builder-canvas');
  const countEl = document.getElementById('builder-seat-count');
  const jsonInput = document.getElementById('layout-json-input');
  const form = document.getElementById('form-seat-builder');
  const btnPreset = document.getElementById('btn-preset-cinema');
  const tools = document.querySelectorAll('.builder-tool');

  if (!canvas || !rowsInput || !colsInput) return;

  let activeTool = 1;
  let grid = [];

  function initGrid(usePreset = true) {
    const rCount = Number(rowsInput.value);
    const cCount = Number(colsInput.value);
    lblRows.textContent = rCount;
    lblCols.textContent = cCount;
    grid = [];
    for (let r = 0; r < rCount; r++) {
      const row = [];
      for (let c = 0; c < cCount; c++) {
        let type = 1;
        if (usePreset) {
          if (r === rCount - 1) type = 3;
          else if (r >= 2 && r <= rCount - 2 && c >= 1 && c <= cCount - 2) type = 2;
        }
        row.push(type);
      }
      grid.push(row);
    }
    renderGrid();
  }

  function renderGrid() {
    canvas.textContent = '';
    let total = 0;
    const payload = [];
    grid.forEach((row, rIdx) => {
      const rowLetter = String.fromCharCode(65 + rIdx);
      const rowEl = document.createElement('div');
      rowEl.className = 'cm-seat-builder-row';

      const lbl = document.createElement('span');
      lbl.className = 'seat-row__label';
      lbl.textContent = rowLetter;
      rowEl.appendChild(lbl);

      let seatNum = 0;
      row.forEach((cellType, cIdx) => {
        const btn = document.createElement('button');
        btn.type = 'button';
        let cls = 'cm-seat-cell ';
        if (cellType === 1) cls += 'cm-seat-cell--std';
        else if (cellType === 2) cls += 'cm-seat-cell--vip';
        else if (cellType === 3) cls += 'cm-seat-cell--doi';
        else cls += 'cm-seat-cell--aisle';
        btn.className = cls;

        if (cellType > 0) {
          seatNum++;
          total++;
          const code = rowLetter + seatNum;
          btn.textContent = code;
          payload.push({ hang_chu: rowLetter, so_cot: seatNum, ma_ghe: code, hang_ve_id: cellType });
        } else {
          btn.textContent = '·';
        }

        btn.addEventListener('click', () => {
          grid[rIdx][cIdx] = activeTool;
          renderGrid();
        });
        rowEl.appendChild(btn);
      });
      canvas.appendChild(rowEl);
    });
    countEl.textContent = total;
    jsonInput.value = JSON.stringify(payload);
  }

  tools.forEach((t) => {
    t.addEventListener('click', () => {
      tools.forEach((x) => x.classList.remove('active', 'border-warning'));
      t.classList.add('active', 'border-warning');
      activeTool = Number(t.dataset.tool);
    });
  });

  rowsInput.addEventListener('input', () => initGrid(true));
  colsInput.addEventListener('input', () => initGrid(true));
  btnPreset?.addEventListener('click', () => initGrid(true));
  form?.addEventListener('submit', () => renderGrid());

  initGrid(true);

  const editForm = document.getElementById('form-sua-phim');
  document.querySelectorAll('.btn-edit-movie').forEach((btn) => {
    btn.addEventListener('click', () => {
      if (!editForm) return;
      editForm.action = `/quan-tri/phim/${btn.dataset.id}`;
      document.getElementById('edit-ten').value = btn.dataset.ten || '';
      document.getElementById('edit-the-loai').value = btn.dataset.theLoai || '';
      document.getElementById('edit-dao-dien').value = btn.dataset.daoDien || '';
      document.getElementById('edit-dien-vien').value = btn.dataset.dienVien || '';
      document.getElementById('edit-thoi-luong').value = btn.dataset.thoiLuong || 120;
      document.getElementById('edit-do-tuoi').value = btn.dataset.doTuoi || 'P';
      document.getElementById('edit-ngay-kc').value = btn.dataset.ngayKc || '';
      document.getElementById('edit-trang-thai').value = btn.dataset.trangThai || 'dang_chieu';
      document.getElementById('edit-mo-ta').value = btn.dataset.moTa || '';
    });
  });
})();
</script>
@endpush
