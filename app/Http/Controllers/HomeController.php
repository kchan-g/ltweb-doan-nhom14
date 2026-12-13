<?php

namespace App\Http\Controllers;

use App\Models\Phim;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $ngayLoc = trim((string) $request->query('ngay', ''));
        if ($ngayLoc !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $ngayLoc)) {
            $ngayLoc = '';
        }

        $baseQuery = DB::table('suat_chieu as sc')
            ->join('phim as p', 'p.id', '=', 'sc.phim_id')
            ->join('the_loai as tl', 'tl.id', '=', 'p.the_loai_id')
            ->join('phong_chieu as pc', 'pc.id', '=', 'sc.phong_chieu_id')
            ->where('sc.trang_thai', 'dang_mo')
            ->where('sc.bat_dau', '>=', now()->startOfDay())
            ->select(
                'sc.*',
                'p.ten as ten_phim', 'p.poster', 'p.thoi_luong', 'p.do_tuoi', 'p.mo_ta',
                'tl.ten as ten_the_loai',
                'pc.ten as ten_phong',
                DB::raw('(SELECT COUNT(*) FROM ghe g WHERE g.phong_chieu_id = pc.id) as tong_ghe'),
                DB::raw('(SELECT COUNT(*) FROM ve v WHERE v.suat_chieu_id = sc.id) as da_ban')
            )
            ->orderBy('sc.bat_dau');

        $tatCaSuat = (clone $baseQuery)->get();
        $dsSuat = $ngayLoc !== ''
            ? (clone $baseQuery)->whereDate('sc.bat_dau', $ngayLoc)->get()
            : $tatCaSuat;

        $ngayCoSuat = [];
        foreach ($tatCaSuat as $s) {
            $ts = strtotime($s->bat_dau);
            $dIso = date('Y-m-d', $ts);
            $ngayCoSuat[$dIso] = [
                'day' => date('d', $ts),
                'month' => 'Th' . date('n', $ts),
            ];
        }

        $theoPhim = [];
        foreach ($dsSuat as $s) {
            $pid = (int) $s->phim_id;
            if (!isset($theoPhim[$pid])) {
                $theoPhim[$pid] = [
                    'phim_id' => $pid,
                    'ten_phim' => $s->ten_phim,
                    'poster' => $s->poster,
                    'thoi_luong' => $s->thoi_luong,
                    'do_tuoi' => $s->do_tuoi,
                    'ten_the_loai' => $s->ten_the_loai,
                    'mo_ta' => $s->mo_ta,
                    'suat' => [],
                ];
            }
            $theoPhim[$pid]['suat'][] = $s;
        }

        $phimDangChieu = Phim::with('theLoai')
            ->where('trang_thai', 'dang_chieu')
            ->orderByDesc('ngay_khoi_chieu')
            ->orderByDesc('id')
            ->limit(8)
            ->get();

        $phimSapChieu = Phim::with('theLoai')
            ->where('trang_thai', 'sap_chieu')
            ->orderByDesc('ngay_khoi_chieu')
            ->limit(8)
            ->get();

        $heroSlides = $phimDangChieu->take(4);
        $topHotStrip = $phimDangChieu->take(7);

        return view('home', compact(
            'heroSlides', 'topHotStrip', 'phimDangChieu', 'phimSapChieu',
            'ngayCoSuat', 'ngayLoc', 'theoPhim'
        ));
    }
}
