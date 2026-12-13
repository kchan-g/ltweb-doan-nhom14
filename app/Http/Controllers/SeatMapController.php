<?php

namespace App\Http\Controllers;

use App\Services\SeatMapService;
use Illuminate\Support\Facades\Auth;

class SeatMapController extends Controller
{
    public function __construct(private readonly SeatMapService $seatMapService)
    {
    }

    public function show(int $suatId)
    {
        $duLieu = $this->seatMapService->soDoGhe($suatId, Auth::id());
        if ($duLieu['suat'] === null) {
            abort(404, 'Không tìm thấy suất chiếu.');
        }

        $suat = $duLieu['suat'];
        if ($suat->trang_thai !== 'dang_mo' || \Illuminate\Support\Carbon::parse($suat->bat_dau)->lte(now())) {
            return redirect('/phim/' . $suat->phim_id)
                ->with('error', 'Suất chiếu này đã qua giờ chiếu hoặc đã ngừng mở bán.');
        }

        $suatCungPhim = $this->seatMapService->suatCungPhim((int) $suat->phim_id);

        $theoHang = [];
        $gheDangGiuCuaToi = [];
        foreach ($duLieu['ghe'] as $g) {
            $theoHang[$g['hang_chu']][] = $g;
            if ($g['trang_thai'] === 'dang_giu_boi_toi') {
                $gheDangGiuCuaToi[] = $g;
            }
        }

        return view('booking.seat_map', [
            'suat'             => $suat,
            'suatCungPhim'     => $suatCungPhim,
            'theoHang'         => $theoHang,
            'gheDangGiuCuaToi' => $gheDangGiuCuaToi,
            'giayConLai'       => $duLieu['giay_con_lai'],
        ]);
    }
}
