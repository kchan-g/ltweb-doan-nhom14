@extends('layouts.app')

@section('title', 'Đổi mật khẩu')

@section('content')
<main class="container py-5" style="max-width:480px;">
  <section class="cm-panel">
    <h1 class="h4 fw-bold text-uppercase mb-1">Đổi Mật Khẩu</h1>
    <p class="small text-cm-muted mb-4">Tài khoản: <strong class="text-white">{{ auth()->user()->email }}</strong></p>

    @if(session('success'))
      <div class="alert alert-success small">{{ session('success') }}</div>
    @endif
    @if($errors->any())
      <div class="alert alert-danger small">{{ $errors->first() }}</div>
    @endif

    <form method="post" action="{{ route('password.update') }}">
      @csrf
      <div class="mb-3">
        <label for="current_password" class="form-label small fw-semibold">Mật khẩu hiện tại</label>
        <input type="password" id="current_password" name="current_password" class="form-control" required>
      </div>
      <div class="mb-3">
        <label for="password" class="form-label small fw-semibold">Mật khẩu mới</label>
        <input type="password" id="password" name="password" class="form-control" minlength="6" required>
      </div>
      <div class="mb-4">
        <label for="password_confirmation" class="form-label small fw-semibold">Xác nhận mật khẩu mới</label>
        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" minlength="6" required>
      </div>
      <button type="submit" class="btn cm-btn-orange w-100 py-2">Cập nhật mật khẩu</button>
    </form>
  </section>
</main>
@endsection
