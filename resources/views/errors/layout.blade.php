@extends('layouts.app')

@section('title', $__env->yieldContent('code') . ' - ' . $__env->yieldContent('heading'))

@section('content')
<main class="cm-error-wrap">
  <section class="cm-error-card @yield('variant')">
    <div class="cm-error-card__banner">
      <div class="cm-error-icon" aria-hidden="true">
        <i class="bi @yield('icon', 'bi-exclamation-triangle-fill')"></i>
      </div>
      <div>
        <span class="cm-error-code">Mã lỗi @yield('code', '500')</span>
        <h1 class="h4 fw-bold text-uppercase mb-0 text-white">@yield('heading')</h1>
      </div>
    </div>

    <div class="cm-error-card__body">
      <p class="text-white fw-semibold mb-2">@yield('summary')</p>
      <div class="cm-error-detail">
        @yield('detail')
      </div>

      <div class="d-flex flex-wrap gap-2">
        <a href="{{ url('/') }}" class="btn cm-btn-orange btn-sm px-3">
          <i class="bi bi-house-door me-1"></i>Về trang chủ
        </a>
        <button type="button" class="btn btn-outline-light btn-sm px-3" onclick="history.back()">
          <i class="bi bi-arrow-left me-1"></i>Quay lại trang trước
        </button>
      </div>
    </div>
  </section>
</main>
@endsection
