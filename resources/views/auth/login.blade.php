@extends('layouts.app')

@section('title', 'Đăng nhập')

@section('content')
<main class="container py-5" style="max-width:460px;">
  <section class="cm-panel">
    <h1 class="h4 fw-bold text-uppercase mb-1">Đăng Nhập</h1>
    <p class="small text-cm-muted mb-4">Đăng nhập để giữ ghế 10 phút, thanh toán VietQR và xem vé điện tử.</p>

    @if($errors->any())
      <div class="alert alert-danger small" role="alert">{{ $errors->first() }}</div>
    @endif

    <form method="post" action="{{ route('login') }}">
      @csrf
      <div class="mb-3">
        <label for="email" class="form-label small fw-semibold">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
      </div>
      <div class="mb-3">
        <label for="password" class="form-label small fw-semibold">Mật khẩu</label>
        <input type="password" id="password" name="password" class="form-control" required>
      </div>
      <button type="submit" class="btn cm-btn-orange w-100 py-2">Đăng nhập</button>
    </form>

    <div class="small text-cm-muted text-center mt-3">
      Chưa có tài khoản? <a href="{{ route('register') }}" style="color:var(--cm-orange);">Đăng ký ngay</a>
    </div>
  </section>
</main>
@endsection
