<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\SeatMapService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SeatStatusController extends Controller
{
    public function __construct(private readonly SeatMapService $seatMapService)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $suatId = (int) $request->query('suat_id', 0);
        if ($suatId < 1) {
            return response()->json(['loi' => 'Thiếu hoặc sai mã suất chiếu (suat_id)'], 400);
        }

        return $this->buildResponse($suatId);
    }

    public function show(int $id): JsonResponse
    {
        if ($id < 1) {
            return response()->json(['loi' => 'Mã suất chiếu không hợp lệ'], 400);
        }

        return $this->buildResponse($id);
    }

    private function buildResponse(int $suatId): JsonResponse
    {
        $duLieu = $this->seatMapService->soDoGhe($suatId, Auth::id());
        if ($duLieu['suat'] === null) {
            return response()->json(['loi' => 'Không tìm thấy suất chiếu'], 404);
        }

        return response()->json([
            'thanh_cong'   => true,
            'suat_id'      => $suatId,
            'giay_con_lai' => $duLieu['giay_con_lai'],
            'ghe'          => $duLieu['ghe'],
        ]);
    }
}
