<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\DatVeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SeatHoldController extends Controller
{
    public function __construct(private readonly DatVeService $datVeService)
    {
    }

    public function handle(Request $request): JsonResponse
    {
        $userId = Auth::id();
        if ($userId === null) {
            return response()->json(['thanh_cong' => false, 'loi' => 'Vui lòng đăng nhập để giữ ghế.'], 401);
        }

        $suatId = (int) $request->input('suat_id', 0);
        $gheId  = (int) $request->input('ghe_id', 0);
        $hanhDong = $request->isMethod('delete')
            ? 'bo'
            : (string) $request->input('hanh_dong', 'giu');

        if ($suatId < 1 || $gheId < 1) {
            return response()->json(['thanh_cong' => false, 'loi' => 'Thiếu mã suất chiếu hoặc mã ghế.'], 400);
        }

        $kq = $hanhDong === 'bo'
            ? $this->datVeService->boGiuGhe($suatId, $gheId, $userId)
            : $this->datVeService->giuGhe($suatId, $gheId, $userId);

        $code = (int) ($kq['code'] ?? ($kq['thanh_cong'] ? 200 : 400));
        unset($kq['code']);

        return response()->json($kq, $code);
    }
}
