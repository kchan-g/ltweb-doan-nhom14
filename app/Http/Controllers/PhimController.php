<?php

namespace App\Http\Controllers;

use App\Models\Phim;
use App\Models\TheLoai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PhimController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $tl = $request->integer('tl');
        $doTuoi = (string) $request->query('do_tuoi', '');
        $trangThai = (string) $request->query('trang_thai', '');
        $sx = (string) $request->query('sx', 'moi');

        $query = Phim::with('theLoai');

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('ten', 'like', "%{$q}%")
                    ->orWhere('dao_dien', 'like', "%{$q}%");
            });
        }
        if ($tl > 0) {
            $query->where('the_loai_id', $tl);
        }
        if (in_array($doTuoi, ['P', 'K', 'T13', 'T16', 'T18'], true)) {
            $query->where('do_tuoi', $doTuoi);
        }
        if (in_array($trangThai, ['dang_chieu', 'sap_chieu', 'ngung_chieu'], true)) {
            $query->where('trang_thai', $trangThai);
        }

        match ($sx) {
            'ten' => $query->orderBy('ten')->orderByDesc('id'),
            'thoi-luong' => $query->orderByDesc('thoi_luong')->orderByDesc('id'),
            'cu' => $query->orderBy('ngay_khoi_chieu')->orderBy('id'),
            default => $query->orderByDesc('ngay_khoi_chieu')->orderByDesc('id'),
        };

        $dsPhim = $query->paginate(12)->withQueryString();
        $dsTheLoai = TheLoai::orderBy('ten')->get();

        return view('phim.index', compact('dsPhim', 'dsTheLoai', 'q', 'tl', 'doTuoi', 'trangThai', 'sx'));
    }

    public function show(int $id): View
    {
        $phim = Phim::with('theLoai')->findOrFail($id);

        $dsSuat = DB::table('suat_chieu as sc')
            ->join('phong_chieu as pc', 'pc.id', '=', 'sc.phong_chieu_id')
            ->where('sc.phim_id', $phim->id)
            ->where('sc.trang_thai', 'dang_mo')
            ->where('sc.bat_dau', '>=', now()->startOfDay())
            ->select(
                'sc.*',
                'pc.ten as ten_phong',
                DB::raw('(SELECT COUNT(*) FROM ghe g WHERE g.phong_chieu_id = pc.id) as tong_ghe'),
                DB::raw('(SELECT COUNT(*) FROM ve v WHERE v.suat_chieu_id = sc.id) as da_ban')
            )
            ->orderBy('sc.bat_dau')
            ->get();

        $giaTu = $dsSuat->isNotEmpty() ? $dsSuat->min('gia_co_ban') : null;

        return view('phim.show', compact('phim', 'dsSuat', 'giaTu'));
    }
}
