@extends('errors.layout')

@section('code', '403')
@section('icon', 'bi-shield-lock-fill')
@section('heading', 'Không có quyền truy cập')
@section('summary', 'Oops! Tài khoản hiện tại không đủ quyền thực hiện thao tác này.')
@section('detail')
  {{ !empty($exception) && $exception->getMessage() ? $exception->getMessage() : 'Khu vực này chỉ dành cho Quản trị viên, Ban tổ chức hoặc Nhân viên soát vé. Vui lòng đăng nhập bằng tài khoản phù hợp.' }}
@endsection
