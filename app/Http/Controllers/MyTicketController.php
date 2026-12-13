<?php

namespace App\Http\Controllers;

use App\Services\DatVeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MyTicketController extends Controller
{
    public function index(Request $request, DatVeService $datVeService): View
    {
        $datVeService->giaiPhongDonQuaHan();

        $dsVe = DB::table('ve as v')
            ->join('don_ve as dv', 'dv.id', '=', 'v.don_ve_id')
            ->join('suat_chieu as sc', 'sc.id', '=', 'v.suat_chieu_id')
            ->join('phim as p', 'p.id', '=', 'sc.phim_id')
            ->join('phong_chieu as pc', 'pc.id', '=', 'sc.phong_chieu_id')
            ->join('ghe as g', 'g.id', '=', 'v.ghe_id')
            ->join('hang_ve as hv', 'hv.id', '=', 'g.hang_ve_id')
            ->where('v.user_id', $request->user()->id)
            ->select(
                'v.id', 'v.ma_ve', 'v.gia_ve', 'v.da_soat_luc',
                'dv.ma_don', 'dv.ngay_dat', 'dv.phuong_thuc', 'dv.trang_thai as trang_thai_don',
                'sc.bat_dau', 'p.ten as ten_phim', 'pc.ten as ten_phong',
                'g.ma_ghe', 'hv.ten as ten_hang'
            )
            ->orderByDesc('sc.bat_dau')
            ->orderByDesc('v.id')
            ->get();

        return view('tickets.index', compact('dsVe'));
    }
}
