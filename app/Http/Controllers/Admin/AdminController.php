<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    private function authorizeAdmin(): void
    {
        if (!Auth::check() || !in_array(Auth::user()->vai_tro, ['quan_tri', 'ban_to_chuc'], true)) {
            abort(403, 'Bạn không có quyền truy cập trang Quản trị.');
        }
    }

    public function index()
    {
        $this->authorizeAdmin();

        $dsPhim = DB::table('phim as p')
            ->join('the_loai as tl', 'tl.id', '=', 'p.the_loai_id')
            ->orderByDesc('p.id')
            ->select(['p.*', 'tl.ten as ten_the_loai'])
            ->get();

        $theLoai = DB::table('the_loai')->orderBy('ten')->get();
        $phongChieu = DB::table('phong_chieu as pc')
            ->orderBy('pc.id')
            ->select([
                'pc.*',
                DB::raw('(SELECT COUNT(*) FROM ghe g WHERE g.phong_chieu_id = pc.id) as tong_ghe'),
            ])
            ->get();
        $suatChieu = DB::table('suat_chieu as sc')
            ->join('phim as p', 'p.id', '=', 'sc.phim_id')
            ->join('phong_chieu as pc', 'pc.id', '=', 'sc.phong_chieu_id')
            ->where('sc.bat_dau', '>=', now()->startOfDay())
            ->orderBy('sc.bat_dau')
            ->select(['sc.*', 'p.ten as ten_phim', 'pc.ten as ten_phong'])
            ->get();

        $ngayOptions = [];
        for ($i = 0; $i < 7; $i++) {
            $d = now()->addDays($i);
            $ngayOptions[] = [
                'value' => $d->format('Y-m-d'),
                'label' => $i === 0 ? 'Hôm nay (' . $d->format('d/m/Y') . ')' : $d->format('d/m/Y'),
            ];
        }

        $khungGioOptions = ['09:00', '11:30', '14:00', '16:30', '19:00', '21:15', '22:45'];

        return view('admin.index', compact('dsPhim', 'theLoai', 'phongChieu', 'suatChieu', 'ngayOptions', 'khungGioOptions'));
    }

    public function storeMovie(Request $request)
    {
        $this->authorizeAdmin();

        $data = $request->validate([
            'ten'             => ['required', 'string', 'min:2', 'max:180'],
            'dao_dien'        => ['required', 'string', 'max:120'],
            'dien_vien'       => ['nullable', 'string', 'max:255'],
            'the_loai_id'     => ['required', 'integer', 'exists:the_loai,id'],
            'thoi_luong'      => ['required', 'integer', 'min:15', 'max:360'],
            'do_tuoi'         => ['required', 'in:P,K,T13,T16,T18'],
            'ngay_khoi_chieu' => ['required', 'date'],
            'mo_ta'           => ['nullable', 'string', 'max:3000'],
            'poster_file'     => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $posterPath = 'img/logo-cinema.jpg';
        if ($request->hasFile('poster_file')) {
            $file = $request->file('poster_file');
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $safeName = 'poster_' . date('Ymd_His') . '_' . Str::random(8) . '.' . $ext;
            $dest = public_path('img/uploads');
            if (!is_dir($dest)) {
                mkdir($dest, 0755, true);
            }
            $file->move($dest, $safeName);
            $posterPath = 'img/uploads/' . $safeName;
        }

        DB::table('phim')->insert([
            'the_loai_id'     => (int) $data['the_loai_id'],
            'ten'             => $data['ten'],
            'dao_dien'        => $data['dao_dien'],
            'dien_vien'       => $data['dien_vien'] ?? '',
            'thoi_luong'      => (int) $data['thoi_luong'],
            'do_tuoi'         => $data['do_tuoi'],
            'ngay_khoi_chieu' => $data['ngay_khoi_chieu'],
            'poster'          => $posterPath,
            'mo_ta'           => $data['mo_ta'] ?? '',
            'trang_thai'      => 'dang_chieu',
            'created_at'      => now(),
            'updated_at'      => now(),
        ]);

        return redirect('/quan-tri')->with('success', 'Đã thêm phim "' . $data['ten'] . '" thành công.');
    }

    public function destroyMovie(int $id)
    {
        $this->authorizeAdmin();

        try {
            DB::table('phim')->where('id', $id)->delete();
            return redirect('/quan-tri')->with('success', "Đã xóa phim #{$id}.");
        } catch (QueryException $e) {
            $driverCode = (int) ($e->errorInfo[1] ?? 0);
            $msg = $driverCode === 1451
                ? 'Không thể xóa phim này vì đã có suất chiếu hoặc vé bán liên quan (ràng buộc khóa ngoại 1451).'
                : 'Lỗi khi xóa phim.';
            return redirect('/quan-tri')->with('error', $msg);
        }
    }

    public function storeShowtime(Request $request)
    {
        $this->authorizeAdmin();

        $data = $request->validate([
            'phim_id'        => ['required', 'integer', 'exists:phim,id'],
            'phong_chieu_id' => ['required', 'integer', 'exists:phong_chieu,id'],
            'ngay_chieu'     => ['required', 'date'],
            'gio_chieu'      => ['required', 'date_format:H:i'],
            'gia_co_ban'     => ['required', 'integer', 'min:20000', 'max:500000'],
        ]);

        $phim = DB::table('phim')->where('id', (int) $data['phim_id'])->first();
        $batDau = Carbon::parse($data['ngay_chieu'] . ' ' . $data['gio_chieu'] . ':00');
        $ketThuc = (clone $batDau)->addMinutes((int) ($phim->thoi_luong ?? 120) + 15);

        $trung = DB::table('suat_chieu')
            ->where('phong_chieu_id', (int) $data['phong_chieu_id'])
            ->where('trang_thai', '!=', 'da_ket_thuc')
            ->where('bat_dau', '<', $ketThuc)
            ->where('ket_thuc', '>', $batDau)
            ->first();

        if ($trung) {
            return redirect('/quan-tri')->with(
                'error',
                'Phòng chiếu này đã có suất trùng hoặc giao thời gian (' . date('H:i', strtotime($trung->bat_dau)) . ' - ' . date('H:i d/m', strtotime($trung->ket_thuc)) . ').'
            );
        }

        DB::table('suat_chieu')->insert([
            'phim_id'        => (int) $data['phim_id'],
            'phong_chieu_id' => (int) $data['phong_chieu_id'],
            'bat_dau'        => $batDau,
            'ket_thuc'       => $ketThuc,
            'gia_co_ban'     => (int) $data['gia_co_ban'],
            'trang_thai'     => 'dang_mo',
        ]);

        return redirect('/quan-tri')->with('success', 'Đã thêm suất chiếu mới lúc ' . $batDau->format('H:i d/m/Y') . '.');
    }

    public function destroyShowtime(int $id)
    {
        $this->authorizeAdmin();

        try {
            DB::table('suat_chieu')->where('id', $id)->delete();
            return redirect('/quan-tri')->with('success', "Đã xóa suất chiếu #{$id}.");
        } catch (QueryException $e) {
            $driverCode = (int) ($e->errorInfo[1] ?? 0);
            $msg = $driverCode === 1451
                ? 'Không thể xóa suất chiếu này vì đã có vé hoặc đơn đặt liên quan (ràng buộc khóa ngoại 1451).'
                : 'Lỗi khi xóa suất chiếu.';
            return redirect('/quan-tri')->with('error', $msg);
        }
    }

    public function saveSeatLayout(Request $request)
    {
        $this->authorizeAdmin();

        $data = $request->validate([
            'phong_chieu_id' => ['required', 'integer', 'exists:phong_chieu,id'],
            'layout_json'    => ['required', 'string'],
        ]);

        $phongId = (int) $data['phong_chieu_id'];
        $items = json_decode($data['layout_json'], true);
        if (!is_array($items) || count($items) === 0) {
            return redirect('/quan-tri')->with('error', 'Bố cục ghế không hợp lệ hoặc chưa có ghế nào.');
        }

        $coVeDaBan = DB::table('ve as v')
            ->join('suat_chieu as sc', 'sc.id', '=', 'v.suat_chieu_id')
            ->where('sc.phong_chieu_id', $phongId)
            ->exists();

        if ($coVeDaBan) {
            return redirect('/quan-tri')->with('error', 'Không thể thay đổi bố cục ghế vì phòng chiếu này đã có vé bán.');
        }

        DB::transaction(function () use ($phongId, $items) {
            DB::table('ghe')->where('phong_chieu_id', $phongId)->delete();

            $insertRows = [];
            foreach ($items as $item) {
                $hangVeId = (int) ($item['hang_ve_id'] ?? 1);
                if (!in_array($hangVeId, [1, 2, 3], true)) {
                    continue;
                }
                $hangChu = strtoupper(substr(trim((string) ($item['hang_chu'] ?? 'A')), 0, 2));
                $soCot = (int) ($item['so_cot'] ?? 1);
                $maGhe = strtoupper(substr(trim((string) ($item['ma_ghe'] ?? ($hangChu . $soCot))), 0, 10));

                $insertRows[] = [
                    'phong_chieu_id' => $phongId,
                    'hang_ve_id'     => $hangVeId,
                    'hang_chu'       => $hangChu,
                    'so_cot'         => $soCot,
                    'ma_ghe'         => $maGhe,
                ];
            }

            if ($insertRows !== []) {
                DB::table('ghe')->insert($insertRows);
            }

            $soHang = count(array_unique(array_column($insertRows, 'hang_chu'))) ?: 8;
            $soCot = !empty($insertRows) ? max(array_column($insertRows, 'so_cot')) : 10;

            DB::table('phong_chieu')
                ->where('id', $phongId)
                ->update([
                    'so_hang' => $soHang,
                    'so_cot'  => $soCot,
                ]);
        });

        return redirect('/quan-tri')->with('success', 'Đã lưu nhanh bố cục ' . count($items) . ' ghế cho phòng chiếu #' . $phongId . '.');
    }

    public function storeRoom(Request $request)
    {
        $this->authorizeAdmin();

        $data = $request->validate([
            'ten'     => ['required', 'string', 'min:2', 'max:100'],
            'so_hang' => ['required', 'integer', 'min:4', 'max:12'],
            'so_cot'  => ['required', 'integer', 'min:6', 'max:14'],
            'mo_ta'   => ['nullable', 'string', 'max:255'],
        ]);

        $soHang = (int) $data['so_hang'];
        $soCot  = (int) $data['so_cot'];

        $tongGhe = DB::transaction(function () use ($data, $soHang, $soCot) {
            $phongId = DB::table('phong_chieu')->insertGetId([
                'ten'     => $data['ten'],
                'so_hang' => $soHang,
                'so_cot'  => $soCot,
                'mo_ta'   => $data['mo_ta'] ?? '',
            ]);

            $seats = [];
            for ($r = 0; $r < $soHang; $r++) {
                $hangChu = chr(65 + $r);
                for ($c = 1; $c <= $soCot; $c++) {
                    $hangVeId = 1;
                    if ($r === $soHang - 1) {
                        $hangVeId = 3;
                    } elseif ($r >= 2 && $r <= $soHang - 2 && $c >= 2 && $c <= $soCot - 1) {
                        $hangVeId = 2;
                    }

                    $seats[] = [
                        'phong_chieu_id' => $phongId,
                        'hang_ve_id'     => $hangVeId,
                        'hang_chu'       => $hangChu,
                        'so_cot'         => $c,
                        'ma_ghe'         => $hangChu . $c,
                    ];
                }
            }

            DB::table('ghe')->insert($seats);

            return count($seats);
        });

        return redirect('/quan-tri')->with('success', 'Đã tạo phòng "' . $data['ten'] . '" với ' . $tongGhe . ' ghế tự động.');
    }

    public function updateMovie(Request $request, int $id)
    {
        $this->authorizeAdmin();

        $data = $request->validate([
            'ten'             => ['required', 'string', 'min:2', 'max:180'],
            'dao_dien'        => ['required', 'string', 'max:120'],
            'dien_vien'       => ['nullable', 'string', 'max:255'],
            'the_loai_id'     => ['required', 'integer', 'exists:the_loai,id'],
            'thoi_luong'      => ['required', 'integer', 'min:15', 'max:360'],
            'do_tuoi'         => ['required', 'in:P,K,T13,T16,T18'],
            'ngay_khoi_chieu' => ['required', 'date'],
            'trang_thai'      => ['required', 'in:dang_chieu,sap_chieu,ngung_chieu'],
            'mo_ta'           => ['nullable', 'string', 'max:3000'],
            'poster_file'     => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $phim = DB::table('phim')->where('id', $id)->first();
        if (!$phim) {
            return redirect('/quan-tri')->with('error', 'Không tìm thấy phim cần sửa.');
        }

        $posterPath = $phim->poster;
        if ($request->hasFile('poster_file')) {
            $file = $request->file('poster_file');
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $safeName = 'poster_' . date('Ymd_His') . '_' . Str::random(8) . '.' . $ext;
            $dest = public_path('img/uploads');
            if (!is_dir($dest)) {
                mkdir($dest, 0755, true);
            }
            $file->move($dest, $safeName);
            $posterPath = 'img/uploads/' . $safeName;
        }

        DB::table('phim')->where('id', $id)->update([
            'the_loai_id'     => (int) $data['the_loai_id'],
            'ten'             => $data['ten'],
            'dao_dien'        => $data['dao_dien'],
            'dien_vien'       => $data['dien_vien'] ?? '',
            'thoi_luong'      => (int) $data['thoi_luong'],
            'do_tuoi'         => $data['do_tuoi'],
            'ngay_khoi_chieu' => $data['ngay_khoi_chieu'],
            'trang_thai'      => $data['trang_thai'],
            'poster'          => $posterPath,
            'mo_ta'           => $data['mo_ta'] ?? '',
            'updated_at'      => now(),
        ]);

        return redirect('/quan-tri')->with('success', 'Đã cập nhật phim "' . $data['ten'] . '".');
    }

    public function storeGenre(Request $request)
    {
        $this->authorizeAdmin();

        $data = $request->validate([
            'ten'   => ['required', 'string', 'min:2', 'max:100'],
            'mo_ta' => ['nullable', 'string', 'max:255'],
        ]);

        $baseSlug = Str::slug($data['ten']) ?: 'the-loai';
        $slug = $baseSlug;
        $i = 2;
        while (DB::table('the_loai')->where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $i++;
        }

        DB::table('the_loai')->insert([
            'ten'   => $data['ten'],
            'slug'  => $slug,
            'mo_ta' => $data['mo_ta'] ?? '',
        ]);

        return redirect('/quan-tri')->with('success', 'Đã thêm thể loại "' . $data['ten'] . '".');
    }

    public function updateGenre(Request $request, int $id)
    {
        $this->authorizeAdmin();

        $data = $request->validate([
            'ten'   => ['required', 'string', 'min:2', 'max:100'],
            'mo_ta' => ['nullable', 'string', 'max:255'],
        ]);

        $baseSlug = Str::slug($data['ten']) ?: 'the-loai';
        $slug = $baseSlug;
        $i = 2;
        while (DB::table('the_loai')->where('slug', $slug)->where('id', '!=', $id)->exists()) {
            $slug = $baseSlug . '-' . $i++;
        }

        DB::table('the_loai')->where('id', $id)->update([
            'ten'   => $data['ten'],
            'slug'  => $slug,
            'mo_ta' => $data['mo_ta'] ?? '',
        ]);

        return redirect('/quan-tri')->with('success', 'Đã cập nhật thể loại "' . $data['ten'] . '".');
    }

    public function destroyGenre(int $id)
    {
        $this->authorizeAdmin();

        try {
            DB::table('the_loai')->where('id', $id)->delete();
            return redirect('/quan-tri')->with('success', "Đã xóa thể loại #{$id}.");
        } catch (QueryException $e) {
            $driverCode = (int) ($e->errorInfo[1] ?? 0);
            $msg = $driverCode === 1451
                ? 'Không thể xóa thể loại này vì đang có phim thuộc thể loại đó (ràng buộc khóa ngoại 1451).'
                : 'Lỗi khi xóa thể loại.';
            return redirect('/quan-tri')->with('error', $msg);
        }
    }
}
