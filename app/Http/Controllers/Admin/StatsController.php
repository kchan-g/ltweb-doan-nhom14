<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StatsController extends Controller
{
    public function index()
    {
        if (!Auth::check() || !in_array(Auth::user()->vai_tro, ['quan_tri', 'ban_to_chuc'], true)) {
            abort(403, 'Chỉ ban tổ chức hoặc quản trị mới được xem thống kê.');
        }

        $tongVeDaBan = DB::table('ve as v')
            ->join('don_ve as d', 'd.id', '=', 'v.don_ve_id')
            ->where('d.trang_thai', 'da_thanh_toan')
            ->count();

        $tongDoanhThu = (int) DB::table('don_ve')
            ->where('trang_thai', 'da_thanh_toan')
            ->sum('tong_tien');

        $tongVeDaSoat = DB::table('ve as v')
            ->join('don_ve as d', 'd.id', '=', 'v.don_ve_id')
            ->where('d.trang_thai', 'da_thanh_toan')
            ->whereNotNull('v.da_soat_luc')
            ->count();

        $theoSuat = DB::table('suat_chieu as sc')
            ->join('phim as p', 'p.id', '=', 'sc.phim_id')
            ->join('phong_chieu as pc', 'pc.id', '=', 'sc.phong_chieu_id')
            ->leftJoin('ve as v', 'v.suat_chieu_id', '=', 'sc.id')
            ->leftJoin('don_ve as d', function ($join) {
                $join->on('d.id', '=', 'v.don_ve_id')
                    ->where('d.trang_thai', '=', 'da_thanh_toan');
            })
            ->groupBy('sc.id', 'p.ten', 'pc.id', 'pc.ten', 'sc.bat_dau')
            ->orderBy('sc.bat_dau')
            ->select([
                'sc.id',
                'p.ten as ten_phim',
                'pc.ten as ten_phong',
                DB::raw('(SELECT COUNT(*) FROM ghe g WHERE g.phong_chieu_id = pc.id) as tong_ghe'),
                'sc.bat_dau',
                DB::raw('COUNT(d.id) as so_ve_ban'),
                DB::raw('COALESCE(SUM(CASE WHEN d.id IS NOT NULL THEN v.gia_ve ELSE 0 END), 0) as doanh_thu'),
            ])
            ->get();

        $theoHang = DB::table('hang_ve as hv')
            ->leftJoin('ghe as g', 'g.hang_ve_id', '=', 'hv.id')
            ->leftJoin('ve as v', 'v.ghe_id', '=', 'g.id')
            ->leftJoin('don_ve as d', function ($join) {
                $join->on('d.id', '=', 'v.don_ve_id')
                    ->where('d.trang_thai', '=', 'da_thanh_toan');
            })
            ->groupBy('hv.id', 'hv.ten', 'hv.ma_mau')
            ->orderBy('hv.id')
            ->select([
                'hv.ten',
                'hv.ma_mau',
                DB::raw('COUNT(d.id) as so_luong'),
                DB::raw('COALESCE(SUM(CASE WHEN d.id IS NOT NULL THEN v.gia_ve ELSE 0 END), 0) as doanh_thu'),
            ])
            ->get();

        $chartSuat = [
            'labels'   => $theoSuat->map(fn ($r) => date('H:i d/m', strtotime($r->bat_dau)) . ' - ' . $r->ten_phim)->values()->all(),
            'doanhThu' => $theoSuat->map(fn ($r) => (int) $r->doanh_thu)->values()->all(),
        ];

        $chartHang = [
            'labels' => $theoHang->pluck('ten')->values()->all(),
            'soVe'   => $theoHang->map(fn ($r) => (int) $r->so_luong)->values()->all(),
            'mau'    => $theoHang->pluck('ma_mau')->values()->all(),
        ];

        return view('admin.stats', compact(
            'tongVeDaBan',
            'tongDoanhThu',
            'tongVeDaSoat',
            'theoSuat',
            'theoHang',
            'chartSuat',
            'chartHang'
        ));
    }
}
