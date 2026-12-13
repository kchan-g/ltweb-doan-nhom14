<?php

namespace App\Http\Controllers;

use App\Services\DatVeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function __construct(private readonly DatVeService $datVeService)
    {
    }

    public function store(Request $request)
    {
        $suatId = (int) $request->input('suat_id', 0);
        $gheIds = $request->input('ghe_ids', []);
        $phuongThuc = (string) $request->input('phuong_thuc', 'vietqr');

        if ($suatId < 1) {
            return back()->with('error', 'Suất chiếu không hợp lệ.');
        }

        $kq = $this->datVeService->xacNhanDatVe(
            $suatId,
            (int) Auth::id(),
            is_array($gheIds) ? $gheIds : [],
            $phuongThuc
        );

        if (!$kq['thanh_cong']) {
            return back()->with('error', $kq['thong_bao']);
        }

        if (($kq['trang_thai'] ?? '') === 'cho_thanh_toan' && !empty($kq['ma_don'])) {
            return redirect('/thanh-toan-vietqr/' . $kq['ma_don'])->with('success', $kq['thong_bao']);
        }

        return redirect('/ve-cua-toi')->with('success', $kq['thong_bao']);
    }

    public function vietqr(string $maDon)
    {
        $don = $this->datVeService->timDonTheoMa($maDon, (int) Auth::id());
        if (!$don) {
            abort(404, 'Không tìm thấy đơn vé.');
        }

        if ($don->trang_thai === 'da_thanh_toan') {
            return redirect('/ve-cua-toi')->with('success', "Đơn #{$maDon} đã thanh toán thành công!");
        }
        if ($don->trang_thai === 'da_huy') {
            return redirect('/chon-ghe/' . $don->suat_chieu_id)->with('error', "Đơn #{$maDon} đã hết hạn 10 phút hoặc đã hủy, ghế đã được trả lại.");
        }

        $hetHanLuc = \Illuminate\Support\Carbon::parse($don->ngay_dat)->addMinutes(10);
        $giayConLai = max(0, (int) now()->diffInSeconds($hetHanLuc, false));

        $bankId      = trim((string) env('VIETQR_BANK_ID', 'MB'));
        $accountNo   = trim((string) env('VIETQR_ACCOUNT_NO', '0123456789'));
        $accountName = trim((string) env('VIETQR_ACCOUNT_NAME', 'CINEMINI RAP CHIEU PHIM'));
        $soTien      = (int) $don->tong_tien;
        $noiDung     = $don->ma_don;

        $vietQrUrl = sprintf(
            'https://img.vietqr.io/image/%s-%s-compact2.png?amount=%d&addInfo=%s&accountName=%s',
            rawurlencode($bankId),
            rawurlencode($accountNo),
            $soTien,
            rawurlencode($noiDung),
            rawurlencode($accountName)
        );

        return view('booking.vietqr', compact('don', 'bankId', 'accountNo', 'accountName', 'soTien', 'noiDung', 'vietQrUrl', 'giayConLai'));
    }

    public function cancelOrder(string $maDon)
    {
        $kq = $this->datVeService->huyDonChoThanhToan($maDon, (int) Auth::id());
        $redirectUrl = !empty($kq['suat_chieu_id']) ? '/chon-ghe/' . $kq['suat_chieu_id'] : '/ve-cua-toi';

        if ($kq['thanh_cong']) {
            return redirect($redirectUrl)->with('success', $kq['thong_bao']);
        }

        return redirect($redirectUrl)->with('error', $kq['thong_bao']);
    }

    public function simulateVietqr(string $maDon)
    {
        if (!config('app.debug')) {
            abort(403, 'Chức năng giả lập chỉ bật trong môi trường phát triển.');
        }

        $don = $this->datVeService->timDonTheoMa($maDon, (int) Auth::id());
        if (!$don) {
            abort(404);
        }

        $kq = $this->datVeService->xacNhanThanhToanVietQR($maDon, (int) $don->tong_tien);
        if ($kq['thanh_cong']) {
            return redirect('/ve-cua-toi')->with('success', 'Thanh toán VietQR thành công! Vé điện tử QR của bạn đã sẵn sàng.');
        }

        return back()->with('error', $kq['thong_bao']);
    }

    public function checkPayment(Request $request): JsonResponse
    {
        $maDon = trim((string) $request->query('ma_don', ''));
        if ($maDon === '') {
            return response()->json(['loi' => 'Thiếu mã đơn hàng'], 400);
        }

        $this->datVeService->giaiPhongDonQuaHan();

        $don = DB::table('don_ve')
            ->where('ma_don', $maDon)
            ->where('user_id', Auth::id())
            ->select(['ma_don', 'trang_thai', 'tong_tien'])
            ->first();

        if (!$don) {
            return response()->json(['loi' => 'Không tìm thấy đơn vé'], 404);
        }

        return response()->json([
            'thanh_cong' => true,
            'ma_don'     => $don->ma_don,
            'trang_thai' => $don->trang_thai,
            'tong_tien'  => (int) $don->tong_tien,
        ]);
    }

    public function webhookVietqr(Request $request): JsonResponse
    {
        $secret = trim((string) env('VIETQR_WEBHOOK_SECRET', ''));
        if ($secret !== '') {
            $token = (string) ($request->header('X-Webhook-Secret') ?? $request->header('Authorization', ''));
            $token = preg_replace('/^Apikey\s+/i', '', $token) ?? $token;
            if (!hash_equals($secret, trim($token))) {
                return response()->json(['thanh_cong' => false, 'loi' => 'Sai chữ ký Webhook'], 401);
            }
        }

        $noiDung = strtoupper(trim((string) ($request->input('ma_don') ?? $request->input('content') ?? $request->input('description') ?? '')));
        $soTien  = $request->input('so_tien') ?? $request->input('transferAmount') ?? $request->input('amount');

        if ($noiDung === '') {
            return response()->json(['thanh_cong' => false, 'loi' => 'Thiếu mã đơn hoặc nội dung chuyển khoản'], 400);
        }

        $maDon = $noiDung;
        if (preg_match('/CM[A-Z0-9]{8,20}/', $noiDung, $m)) {
            $maDon = $m[0];
        }

        $kq = $this->datVeService->xacNhanThanhToanVietQR($maDon, $soTien !== null ? (int) $soTien : null);

        return response()->json($kq, $kq['thanh_cong'] ? 200 : 400);
    }
}
