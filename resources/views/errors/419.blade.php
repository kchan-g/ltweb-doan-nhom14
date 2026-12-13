@extends('errors.layout')

@section('code', '419')
@section('variant', 'cm-error-card--warn')
@section('icon', 'bi-clock-history')
@section('heading', 'Phiên làm việc đã hết hạn')
@section('summary', 'Mã bảo mật CSRF của biểu mẫu không còn hiệu lực.')
@section('detail', 'Bạn đã mở trang này quá lâu trước khi gửi biểu mẫu. Vui lòng tải lại trang và thực hiện lại thao tác.')
