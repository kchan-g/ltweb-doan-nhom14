<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Vé điện tử #{{ $don->ma_don }}</title>
</head>
<body style="margin:0;padding:24px;background:#0c0a09;font-family:Arial,Helvetica,sans-serif;color:#f5f5f4;">
  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:600px;margin:0 auto;background:#1c1917;border:1px solid #332f2b;border-radius:14px;overflow:hidden;">
    <tr>
      <td style="background:#f58020;padding:18px 24px;color:#111111;">
        <strong style="font-size:20px;letter-spacing:1px;">CI NÊ MA</strong>
        <span style="display:block;font-size:12px;font-weight:bold;">HÓA ĐƠN GIAO DỊCH &amp; VÉ ĐIỆN TỬ QR</span>
      </td>
    </tr>
    <tr>
      <td style="padding:24px;">
        <h1 style="margin:0 0 8px;font-size:20px;color:#ffffff;">Đặt vé thành công!</h1>
        <p style="margin:0 0 18px;font-size:14px;color:#a8a29e;">
          Xin chào <strong style="color:#ffffff;">{{ $don->ten_khach }}</strong>, thanh toán cho đơn hàng <strong style="color:#f58020;">#{{ $don->ma_don }}</strong> đã được xác nhận.
        </p>

        <table role="presentation" width="100%" cellspacing="0" cellpadding="8" style="background:#141210;border:1px solid #332f2b;border-radius:10px;font-size:14px;margin-bottom:20px;">
          <tr>
            <td style="color:#a8a29e;width:36%;">Phim</td>
            <td style="color:#ffffff;font-weight:bold;">{{ $don->ten_phim }}</td>
          </tr>
          <tr>
            <td style="color:#a8a29e;">Rạp / Phòng</td>
            <td style="color:#ffffff;">CI NÊ MA &bull; {{ $don->ten_phong }}</td>
          </tr>
          <tr>
            <td style="color:#a8a29e;">Suất chiếu</td>
            <td style="color:#ffffff;">{{ date('H:i d/m/Y', strtotime($don->bat_dau)) }}</td>
          </tr>
          <tr>
            <td style="color:#a8a29e;">Ghế đã đặt</td>
            <td style="color:#f58020;font-weight:bold;">{{ $dsVe->pluck('ma_ghe')->implode(', ') }}</td>
          </tr>
          <tr>
            <td style="color:#a8a29e;">Tổng thanh toán</td>
            <td style="color:#f58020;font-weight:bold;font-size:16px;">{{ number_format((int) $don->tong_tien, 0, ',', '.') }} đ</td>
          </tr>
        </table>

        <h2 style="margin:0 0 12px;font-size:15px;color:#ffffff;text-transform:uppercase;">Mã QR soát vé tại cổng</h2>
        @foreach($dsVe as $ve)
          <div style="background:#141210;border:1px solid #332f2b;border-radius:10px;padding:14px;margin-bottom:12px;text-align:center;">
            <div style="margin-bottom:8px;font-size:14px;">
              Ghế <strong style="color:#f58020;">{{ $ve->ma_ghe }}</strong> &mdash; Mã vé: <code style="color:#ffffff;">{{ $ve->ma_ve }}</code>
            </div>
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=160x160&data={{ urlencode($ve->ma_ve) }}"
                 alt="QR {{ $ve->ma_ve }}" width="160" height="160"
                 style="background:#ffffff;padding:8px;border-radius:8px;display:inline-block;">
          </div>
        @endforeach

        <p style="margin:18px 0 0;font-size:12px;color:#a8a29e;">
          Vui lòng đưa mã QR này cho nhân viên soát vé tại rạp trước giờ chiếu 15 phút. Chúc bạn xem phim vui vẻ!
        </p>
      </td>
    </tr>
  </table>
</body>
</html>
