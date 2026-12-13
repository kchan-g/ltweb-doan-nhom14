@extends('errors.layout')

@section('code', '429')
@section('variant', 'cm-error-card--warn')
@section('icon', 'bi-speedometer2')
@section('heading', 'Thao tác quá nhanh')
@section('summary', 'Hệ thống tạm giới hạn số lần gửi yêu cầu liên tiếp.')
@section('detail', 'Để bảo vệ tài khoản và chống spam, vui lòng chờ ít phút rồi thử lại.')
