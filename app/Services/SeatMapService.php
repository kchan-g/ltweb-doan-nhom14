<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class SeatMapService
{
    /**
     * Lấy thông tin chi tiết một suất chiếu kèm tên phim, thể loại và phòng chiếu.
     */
    public function timSuatChieu(int $suatId): ?object
    {
        return DB::table('suat_chieu as sc')
            ->join('phim as p', 'p.id', '=', 'sc.phim_id')
            ->join('the_loai as tl', 'tl.id', '=', 'p.the_loai_id')
            ->join('phong_chieu as pc', 'pc.id', '=', 'sc.phong_chieu_id')
            ->where('sc.id', $suatId)
            ->select([
                'sc.id',
                'sc.phim_id',
                'sc.phong_chieu_id',
                'sc.bat_dau',
                'sc.ket_thuc',
                'sc.gia_co_ban',
                'sc.trang_thai',
                'p.ten as ten_phim',
                'p.poster',
                'p.thoi_luong',
                'p.do_tuoi',
                'tl.ten as ten_the_loai',
                'pc.ten as ten_phong',
            ])
            ->first();
    }

    /**
     * Lấy danh sách các suất chiếu đang mở của cùng một phim.
     */
    public function suatCungPhim(int $phimId): array
    {
        return DB::table('suat_chieu as sc')
            ->join('phong_chieu as pc', 'pc.id', '=', 'sc.phong_chieu_id')
            ->where('sc.phim_id', $phimId)
            ->where('sc.trang_thai', 'dang_mo')
            ->where('sc.bat_dau', '>', now())
            ->orderBy('sc.bat_dau')
            ->select([
                'sc.id',
                'sc.bat_dau',
                'sc.ket_thuc',
                'sc.gia_co_ban',
                'pc.ten as ten_phong',
            ])
            ->get()
            ->all();
    }

    /**
     * Trả về sơ đồ ghế và thời gian giữ ghế còn lại của người dùng hiện tại.
     *
     * @return array{suat: ?object, ghe: array<int, array<string, mixed>>, giay_con_lai: int}
     */
    public function soDoGhe(int $suatId, ?int $userId = null): array
    {
        $expiredIds = DB::table('don_ve')
            ->where('suat_chieu_id', $suatId)
            ->where('phuong_thuc', 'vietqr')
            ->where('trang_thai', 'cho_thanh_toan')
            ->where('ngay_dat', '<', now()->subMinutes(10))
            ->pluck('id')
            ->all();

        if ($expiredIds !== []) {
            DB::transaction(function () use ($expiredIds) {
                DB::table('ve')->whereIn('don_ve_id', $expiredIds)->delete();
                DB::table('don_ve')->whereIn('id', $expiredIds)->update(['trang_thai' => 'da_huy']);
            });
        }

        $suat = $this->timSuatChieu($suatId);
        if ($suat === null) {
            return ['suat' => null, 'ghe' => [], 'giay_con_lai' => 0];
        }

        $now = now();
        $nowStr = $now->format('Y-m-d H:i:s');

        $rows = DB::table('ghe as g')
            ->join('hang_ve as hv', 'hv.id', '=', 'g.hang_ve_id')
            ->leftJoin('ve as v', function ($join) use ($suatId) {
                $join->on('v.ghe_id', '=', 'g.id')
                    ->where('v.suat_chieu_id', '=', $suatId);
            })
            ->leftJoin('giu_ghe as gg', function ($join) use ($suatId, $nowStr) {
                $join->on('gg.ghe_id', '=', 'g.id')
                    ->where('gg.suat_chieu_id', '=', $suatId)
                    ->where('gg.het_han', '>=', $nowStr);
            })
            ->where('g.phong_chieu_id', $suat->phong_chieu_id)
            ->orderBy('g.hang_chu')
            ->orderBy('g.so_cot')
            ->select([
                'g.id',
                'g.hang_chu',
                'g.so_cot',
                'g.ma_ghe',
                'g.hang_ve_id',
                'hv.ten as ten_hang',
                'hv.ma_mau',
                'hv.gia_phu_thu',
                DB::raw('(' . (int) $suat->gia_co_ban . ' + hv.gia_phu_thu) as gia_ve'),
                'v.id as ve_id',
                'gg.user_id as giu_boi_id',
                'gg.het_han',
            ])
            ->get();

        $dsGhe = [];
        $maxConLai = 0;

        foreach ($rows as $r) {
            $trangThai = 'trong';
            $giayConLai = $r->het_han
                ? max(0, (int) $now->diffInSeconds(\Carbon\Carbon::parse($r->het_han), false))
                : 0;

            if ($r->ve_id !== null) {
                $trangThai = 'da_ban';
            } elseif ($r->giu_boi_id !== null) {
                if ($userId !== null && (int) $r->giu_boi_id === $userId) {
                    $trangThai = 'dang_giu_boi_toi';
                    $maxConLai = max($maxConLai, $giayConLai);
                } else {
                    $trangThai = 'dang_giu';
                }
            }

            $dsGhe[] = [
                'id'           => (int) $r->id,
                'hang_chu'     => $r->hang_chu,
                'so_cot'       => (int) $r->so_cot,
                'ma_ghe'       => $r->ma_ghe,
                'hang_ve_id'   => (int) $r->hang_ve_id,
                'ten_hang'     => $r->ten_hang,
                'ma_mau'       => $r->ma_mau,
                'gia_ve'       => (int) $r->gia_ve,
                'trang_thai'   => $trangThai,
                'giay_con_lai' => $trangThai === 'dang_giu_boi_toi' ? $giayConLai : 0,
            ];
        }

        return [
            'suat'         => $suat,
            'ghe'          => $dsGhe,
            'giay_con_lai' => $maxConLai,
        ];
    }
}
