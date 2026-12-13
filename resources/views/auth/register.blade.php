@extends('layouts.app')

@section('title', 'Đăng ký')

@section('content')
<main class="container py-5" style="max-width:480px;">
  <section class="cm-panel">
    <h1 class="h4 fw-bold text-uppercase mb-1">Đăng Ký Thành Viên</h1>
    <p class="small text-cm-muted mb-4">Tạo tài khoản miễn phí để đặt vé nhanh tại CI NÊ MA.</p>

    @if($errors->any())
      <div class="alert alert-danger small" role="alert">{{ $errors->first() }}</div>
    @endif

    <form method="post" action="{{ route('register') }}">
      @csrf
      <div class="mb-3">
        <label for="name" class="form-label small fw-semibold">Họ và tên</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control" required>
      </div>
      <div class="mb-3">
        <label for="email" class="form-label small fw-semibold">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" required>
      </div>
      <div class="mb-3">
        <label for="so_dien_thoai" class="form-label small fw-semibold">Số điện thoại</label>
        <input type="text" id="so_dien_thoai" name="so_dien_thoai" value="{{ old('so_dien_thoai') }}" class="form-control">
      </div>
      <div class="mb-3">
        <label for="password" class="form-label small fw-semibold">Mật khẩu (tối thiểu 6 ký tự)</label>
        <input type="password" id="password" name="password" class="form-control" minlength="6" required>
      </div>
      <div class="mb-4">
        <label for="password_confirmation" class="form-label small fw-semibold">Xác nhận mật khẩu</label>
        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" minlength="6" required>
      </div>
      <button type="submit" class="btn cm-btn-orange w-100 py-2">Đăng ký</button>
    </form>
  </section>
</main>
@endsection
