<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckinController extends Controller
{
    private function authorizeStaff(): void
    {
        if (!Auth::check() || !in_array(Auth::user()->vai_tro, ['quan_tri', 'ban_to_chuc', 'nhan_vien_soat_ve'], true)) {
            abort(403, 'Chỉ nhân viên soát vé hoặc quản trị mới được truy cập.');
        }
    }

    public function index(Request $request)
    {
        $this->authorizeStaff();

        $dsSuat = DB::table('suat_chieu as sc')
            ->join('phim as p', 'p.id', '=', 'sc.phim_id')
            ->join('phong_chieu as pc', 'pc.id', '=', 'sc.phong_chieu_id')
            ->where('sc.trang_thai', 'dang_mo')
            ->orderBy('sc.bat_dau')
            ->select(['sc.id', 'sc.bat_dau', 'p.ten as ten_phim', 'pc.ten as ten_phong'])
            ->get();

        $suatId = (int) ($request->query('suat_id') ?: ($dsSuat->first()->id ?? 0));

        $lichSu = $suatId > 0
            ? DB::table('luot_soat_ve as l')
                ->leftJoin('ve as v', 'v.id', '=', 'l.ve_id')
                ->leftJoin('ghe as g', 'g.id', '=', 'v.ghe_id')
                ->leftJoin('users as u', 'u.id', '=', 'v.user_id')
                ->where('l.suat_chieu_id', $suatId)
                ->orderByDesc('l.thoi_gian')
                ->limit(15)
                ->select(['l.*', 'g.ma_ghe', 'u.name as ten_khach'])
                ->get()
            : collect();

        return view('checkin.index', compact('dsSuat', 'suatId', 'lichSu'));
    }

    public function scan(Request $request): JsonResponse
    {
        if (!Auth::check() || !in_array(Auth::user()->vai_tro, ['quan_tri', 'ban_to_chuc', 'nhan_vien_soat_ve'], true)) {
            return response()->json(['hop_le' => false, 'thong_bao' => 'Không có quyền soát vé.'], 403);
        }

        $suatId = (int) $request->input('suat_id', 0);
        $maVe   = trim((string) $request->input('ma_ve', ''));
        $staffId = (int) Auth::id();

        if ($suatId < 1 || $maVe === '') {
            return response()->json(['hop_le' => false, 'thong_bao' => 'Thiếu suất chiếu hoặc mã vé.'], 400);
        }

        $kq = DB::transaction(function () use ($suatId, $maVe, $staffId) {
            $ve = DB::table('ve as v')
                ->join('don_ve as d', 'd.id', '=', 'v.don_ve_id')
                ->join('ghe as g', 'g.id', '=', 'v.ghe_id')
                ->join('users as u', 'u.id', '=', 'v.user_id')
                ->where('v.ma_ve', $maVe)
                ->lockForUpdate()
                ->select(['v.*', 'd.trang_thai as trang_thai_don', 'g.ma_ghe', 'u.name as ten_khach'])
                ->first();

            if (!$ve) {
                DB::table('luot_soat_ve')->insert([
                    've_id'         => null,
                    'suat_chieu_id' => $suatId,
                    'ma_ve_nhap'    => $maVe,
                    'nhan_vien_id'  => $staffId,
                    'ket_qua'       => 'khong_ton_tai',
                    'ghi_chu'       => 'Không tìm thấy mã vé trong hệ thống.',
                    'thoi_gian'     => now(),
                ]);

                return ['hop_le' => false, 'trang_thai' => 'khong_ton_tai', 'thong_bao' => 'Mã vé không tồn tại.'];
            }

            if ($ve->trang_thai_don !== 'da_thanh_toan') {
                return [
                    'hop_le'     => false,
                    'trang_thai' => 'chua_thanh_toan',
                    'thong_bao'  => 'Vé này chưa thanh toán, không thể vào rạp.',
                    'chi_tiet'   => ['ma_ghe' => $ve->ma_ghe, 'ten_khach' => $ve->ten_khach],
                ];
            }

            if ((int) $ve->suat_chieu_id !== $suatId) {
                DB::table('luot_soat_ve')->insert([
                    've_id'         => $ve->id,
                    'suat_chieu_id' => $suatId,
                    'ma_ve_nhap'    => $maVe,
                    'nhan_vien_id'  => $staffId,
                    'ket_qua'       => 'sai_suat',
                    'ghi_chu'       => 'Vé thuộc suất chiếu khác.',
                    'thoi_gian'     => now(),
                ]);

                return [
                    'hop_le'     => false,
                    'trang_thai' => 'sai_suat',
                    'thong_bao'  => 'Vé thuộc suất chiếu khác!',
                    'chi_tiet'   => ['ma_ghe' => $ve->ma_ghe, 'ten_khach' => $ve->ten_khach],
                ];
            }

            if ($ve->da_soat_luc !== null) {
                DB::table('luot_soat_ve')->insert([
                    've_id'         => $ve->id,
                    'suat_chieu_id' => $suatId,
                    'ma_ve_nhap'    => $maVe,
                    'nhan_vien_id'  => $staffId,
                    'ket_qua'       => 'da_dung',
                    'ghi_chu'       => 'Vé đã được soát lúc ' . $ve->da_soat_luc,
                    'thoi_gian'     => now(),
                ]);

                return [
                    'hop_le'     => false,
                    'trang_thai' => 'da_dung',
                    'thong_bao'  => 'Cảnh báo: Vé đã được sử dụng lúc ' . date('H:i d/m', strtotime($ve->da_soat_luc)),
                    'chi_tiet'   => ['ma_ghe' => $ve->ma_ghe, 'ten_khach' => $ve->ten_khach],
                ];
            }

            DB::table('ve')->where('id', $ve->id)->update([
                'da_soat_luc'   => now(),
                'nguoi_soat_id' => $staffId,
            ]);

            DB::table('luot_soat_ve')->insert([
                've_id'         => $ve->id,
                'suat_chieu_id' => $suatId,
                'ma_ve_nhap'    => $maVe,
                'nhan_vien_id'  => $staffId,
                'ket_qua'       => 'hop_le',
                'ghi_chu'       => 'Ghế ' . $ve->ma_ghe . ' - ' . $ve->ten_khach,
                'thoi_gian'     => now(),
            ]);

            return [
                'hop_le'     => true,
                'trang_thai' => 'hop_le',
                'thong_bao'  => "Vé hợp lệ! Mời khách vào ghế {$ve->ma_ghe}.",
                'chi_tiet'   => ['ma_ghe' => $ve->ma_ghe, 'ten_khach' => $ve->ten_khach],
            ];
        });

        return response()->json($kq);
    }
}
