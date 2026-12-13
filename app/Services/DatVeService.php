<?php

namespace App\Services;

use App\Mail\VeDienTuMail;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class DatVeService
{
    public const TOI_DA_GHE_MOT_LAN = 6;
    public const SO_PHUT_GIU_GHE = 10;

    /**
     * Giữ ghế tạm thời 10 phút; bắt lỗi trùng khóa (MySQL 1062) để chống tranh chấp.
     *
     * @return array{thanh_cong: bool, thong_bao: string, code: int, giay_con_lai?: int}
     */
    public function giuGhe(int $suatId, int $gheId, int $userId): array
    {
        $this->giaiPhongDonQuaHan();
        DB::table('giu_ghe')->where('het_han', '<', now())->delete();

        $suat = DB::table('suat_chieu')
            ->where('id', $suatId)
            ->where('trang_thai', 'dang_mo')
            ->first();

        if (!$suat) {
            return ['thanh_cong' => false, 'thong_bao' => 'Suất chiếu không tồn tại hoặc đã ngừng bán.', 'code' => 404];
        }

        if (\Illuminate\Support\Carbon::parse($suat->bat_dau)->lte(now())) {
            return ['thanh_cong' => false, 'thong_bao' => 'Suất chiếu đã bắt đầu hoặc đã qua giờ chiếu, không thể giữ ghế.', 'code' => 422];
        }

        $ghe = DB::table('ghe')
            ->where('id', $gheId)
            ->where('phong_chieu_id', $suat->phong_chieu_id)
            ->first();

        if (!$ghe) {
            return ['thanh_cong' => false, 'thong_bao' => 'Ghế không thuộc phòng chiếu này.', 'code' => 404];
        }

        $daBan = DB::table('ve')
            ->where('suat_chieu_id', $suatId)
            ->where('ghe_id', $gheId)
            ->exists();

        if ($daBan) {
            return ['thanh_cong' => false, 'thong_bao' => 'Ghế này đã được bán.', 'code' => 409];
        }

        $dangGiu = DB::table('giu_ghe')
            ->where('suat_chieu_id', $suatId)
            ->where('user_id', $userId)
            ->where('het_han', '>=', now())
            ->count();

        if ($dangGiu >= self::TOI_DA_GHE_MOT_LAN) {
            return ['thanh_cong' => false, 'thong_bao' => 'Bạn chỉ được giữ tối đa ' . self::TOI_DA_GHE_MOT_LAN . ' ghế.', 'code' => 422];
        }

        try {
            DB::table('giu_ghe')->insert([
                'suat_chieu_id' => $suatId,
                'ghe_id'        => $gheId,
                'user_id'       => $userId,
                'het_han'       => now()->addMinutes(self::SO_PHUT_GIU_GHE),
            ]);
        } catch (QueryException $e) {
            $sqlState = $e->errorInfo[0] ?? '';
            $driverCode = (int) ($e->errorInfo[1] ?? 0);
            if ($sqlState === '23000' || $driverCode === 1062) {
                $giuBoiToi = DB::table('giu_ghe')
                    ->where('suat_chieu_id', $suatId)
                    ->where('ghe_id', $gheId)
                    ->where('user_id', $userId)
                    ->exists();

                if ($giuBoiToi) {
                    return [
                        'thanh_cong'   => true,
                        'thong_bao'    => 'Ghế đang được bạn giữ.',
                        'code'         => 200,
                        'giay_con_lai' => self::SO_PHUT_GIU_GHE * 60,
                    ];
                }

                return ['thanh_cong' => false, 'thong_bao' => 'Ghế vừa có người khác chọn trước!', 'code' => 409];
            }
            throw $e;
        }

        return [
            'thanh_cong'   => true,
            'thong_bao'    => 'Đã giữ ghế trong 10 phút.',
            'code'         => 200,
            'giay_con_lai' => self::SO_PHUT_GIU_GHE * 60,
        ];
    }

    /**
     * Bỏ giữ ghế của chính người dùng.
     */
    public function boGiuGhe(int $suatId, int $gheId, int $userId): array
    {
        DB::table('giu_ghe')
            ->where('suat_chieu_id', $suatId)
            ->where('ghe_id', $gheId)
            ->where('user_id', $userId)
            ->delete();

        return ['thanh_cong' => true, 'thong_bao' => 'Đã bỏ chọn ghế.', 'code' => 200];
    }

    /**
     * Xác nhận đặt vé nguyên tử bằng DB::transaction + lockForUpdate().
     *
     * @param array<int, int|string> $gheIds
     */
    public function xacNhanDatVe(int $suatId, int $userId, array $gheIds, string $phuongThuc = 'vietqr'): array
    {
        $dsId = array_values(array_unique(array_filter(array_map('intval', $gheIds), fn (int $v) => $v > 0)));
        if ($dsId === []) {
            return ['thanh_cong' => false, 'thong_bao' => 'Vui lòng chọn ít nhất 1 ghế.'];
        }
        if (count($dsId) > self::TOI_DA_GHE_MOT_LAN) {
            return ['thanh_cong' => false, 'thong_bao' => 'Mỗi lần chỉ được đặt tối đa ' . self::TOI_DA_GHE_MOT_LAN . ' ghế.'];
        }
        if (!in_array($phuongThuc, ['vietqr', 'tai_quay'], true)) {
            $phuongThuc = 'vietqr';
        }

        $ketQua = DB::transaction(function () use ($suatId, $userId, $dsId, $phuongThuc) {
            DB::table('giu_ghe')->where('het_han', '<', now())->delete();

            $suat = DB::table('suat_chieu')
                ->where('id', $suatId)
                ->where('trang_thai', 'dang_mo')
                ->lockForUpdate()
                ->first();

            if (!$suat) {
                return ['thanh_cong' => false, 'thong_bao' => 'Suất chiếu không khả dụng.'];
            }

            if (\Illuminate\Support\Carbon::parse($suat->bat_dau)->lte(now())) {
                return ['thanh_cong' => false, 'thong_bao' => 'Suất chiếu đã bắt đầu hoặc đã qua giờ chiếu, không thể đặt vé.'];
            }

            $rowsGhe = DB::table('ghe as g')
                ->join('hang_ve as hv', 'hv.id', '=', 'g.hang_ve_id')
                ->where('g.phong_chieu_id', $suat->phong_chieu_id)
                ->whereIn('g.id', $dsId)
                ->select(['g.id', 'g.ma_ghe', 'hv.gia_phu_thu'])
                ->get();

            if ($rowsGhe->count() !== count($dsId)) {
                return ['thanh_cong' => false, 'thong_bao' => 'Có ghế không hợp lệ trong yêu cầu.'];
            }

            $daBan = DB::table('ve')
                ->where('suat_chieu_id', $suatId)
                ->whereIn('ghe_id', $dsId)
                ->lockForUpdate()
                ->exists();

            if ($daBan) {
                return ['thanh_cong' => false, 'thong_bao' => 'Một số ghế bạn chọn đã có người mua trước!'];
            }

            $giuBoiKhac = DB::table('giu_ghe')
                ->where('suat_chieu_id', $suatId)
                ->whereIn('ghe_id', $dsId)
                ->where('user_id', '!=', $userId)
                ->where('het_han', '>=', now())
                ->lockForUpdate()
                ->exists();

            if ($giuBoiKhac) {
                return ['thanh_cong' => false, 'thong_bao' => 'Một số ghế đang được khách khác giữ.'];
            }

            $tongTien = 0;
            $giaTungGhe = [];
            foreach ($rowsGhe as $rg) {
                $gia = (int) $suat->gia_co_ban + (int) $rg->gia_phu_thu;
                $giaTungGhe[(int) $rg->id] = $gia;
                $tongTien += $gia;
            }

            $maDon = 'CM' . date('ymd') . strtoupper(Str::random(6));
            $trangThaiDon = 'cho_thanh_toan';

            $donId = DB::table('don_ve')->insertGetId([
                'user_id'       => $userId,
                'suat_chieu_id' => $suatId,
                'ma_don'        => $maDon,
                'tong_tien'     => $tongTien,
                'phuong_thuc'   => $phuongThuc,
                'trang_thai'    => $trangThaiDon,
                'ngay_dat'      => now(),
            ]);

            foreach ($dsId as $gid) {
                $maVe = 'VE-' . $maDon . '-' . $gid . '-' . strtoupper(Str::random(4));
                DB::table('ve')->insert([
                    'don_ve_id'     => $donId,
                    'suat_chieu_id' => $suatId,
                    'ghe_id'        => $gid,
                    'user_id'       => $userId,
                    'ma_ve'         => $maVe,
                    'gia_ve'        => $giaTungGhe[$gid],
                ]);
            }

            DB::table('giu_ghe')
                ->where('suat_chieu_id', $suatId)
                ->whereIn('ghe_id', $dsId)
                ->delete();

            $thongBao = match ($trangThaiDon) {
                'da_thanh_toan' => "Đặt vé thành công! Mã đơn #{$maDon}.",
                default => $phuongThuc === 'vietqr'
                    ? "Đã tạo đơn #{$maDon}. Vui lòng quét mã VietQR để hoàn tất thanh toán."
                    : "Đã giữ đơn #{$maDon} thanh toán tại quầy.",
            };

            return [
                'thanh_cong' => true,
                'thong_bao'  => $thongBao,
                'don_id'     => $donId,
                'ma_don'     => $maDon,
                'trang_thai' => $trangThaiDon,
            ];
        });

        if (!empty($ketQua['thanh_cong']) && ($ketQua['trang_thai'] ?? '') === 'da_thanh_toan' && !empty($ketQua['don_id'])) {
            $this->guiEmailVeDienTu((int) $ketQua['don_id']);
        }

        return $ketQua;
    }

    /**
     * Xác nhận thanh toán VietQR theo mã đơn (từ Webhook hoặc test giả lập).
     */
    public function xacNhanThanhToanVietQR(string $maDon, ?int $soTienThucNhan = null): array
    {
        $maDon = trim($maDon);
        if ($maDon === '') {
            return ['thanh_cong' => false, 'thong_bao' => 'Thiếu mã đơn hàng.'];
        }

        $ketQua = DB::transaction(function () use ($maDon, $soTienThucNhan) {
            $don = DB::table('don_ve')->where('ma_don', $maDon)->lockForUpdate()->first();
            if (!$don) {
                return ['thanh_cong' => false, 'thong_bao' => 'Không tìm thấy đơn vé.'];
            }
            if ($don->trang_thai === 'da_thanh_toan') {
                return ['thanh_cong' => true, 'thong_bao' => 'Đơn đã thanh toán trước đó.', 'trang_thai' => 'da_thanh_toan'];
            }
            if ($don->trang_thai === 'da_huy') {
                return ['thanh_cong' => false, 'thong_bao' => 'Đơn vé đã bị hủy.'];
            }
            if ($soTienThucNhan !== null && $soTienThucNhan > 0 && $soTienThucNhan < (int) $don->tong_tien) {
                return ['thanh_cong' => false, 'thong_bao' => 'Số tiền chuyển khoản chưa đủ theo tổng đơn.'];
            }

            DB::table('don_ve')->where('id', $don->id)->update(['trang_thai' => 'da_thanh_toan']);

            return ['thanh_cong' => true, 'thong_bao' => 'Đã xác nhận thanh toán VietQR thành công.', 'trang_thai' => 'da_thanh_toan', 'don_id' => $don->id];
        });

        if (!empty($ketQua['thanh_cong']) && !empty($ketQua['don_id'])) {
            $this->guiEmailVeDienTu((int) $ketQua['don_id']);
        }

        return $ketQua;
    }

    /**
     * Gửi email hóa đơn & vé QR về đúng email tài khoản đã đăng nhập mua vé.
     */
    private function guiEmailVeDienTu(int $donId): void
    {
        try {
            $don = DB::table('don_ve as d')
                ->join('users as u', 'u.id', '=', 'd.user_id')
                ->join('suat_chieu as sc', 'sc.id', '=', 'd.suat_chieu_id')
                ->join('phim as p', 'p.id', '=', 'sc.phim_id')
                ->join('phong_chieu as pc', 'pc.id', '=', 'sc.phong_chieu_id')
                ->where('d.id', $donId)
                ->select([
                    'd.ma_don',
                    'd.tong_tien',
                    'u.name as ten_khach',
                    'u.email',
                    'sc.bat_dau',
                    'p.ten as ten_phim',
                    'pc.ten as ten_phong',
                ])
                ->first();

            if (!$don || empty($don->email)) {
                return;
            }

            $dsVe = DB::table('ve as v')
                ->join('ghe as g', 'g.id', '=', 'v.ghe_id')
                ->where('v.don_ve_id', $donId)
                ->orderBy('g.hang_chu')
                ->orderBy('g.so_cot')
                ->select(['v.ma_ve', 'v.gia_ve', 'g.ma_ghe'])
                ->get();

            $gasUrl = trim((string) env('GOOGLE_SCRIPT_MAIL_URL', ''));
            if ($gasUrl !== '') {
                $html = view('emails.ve-dien-tu', compact('don', 'dsVe'))->render();
                $res = Http::timeout(8)->post($gasUrl, [
                    'to'      => $don->email,
                    'subject' => 'CI NÊ MA — Vé điện tử & Hóa đơn #' . $don->ma_don,
                    'html'    => $html,
                    'name'    => (string) env('MAIL_FROM_NAME', 'CI NE MA'),
                ]);
                if ($res->failed()) {
                    \Log::warning('Google Script email failed', ['status' => $res->status(), 'body' => $res->body()]);
                }
                return;
            }

            $resendKey = trim((string) env('RESEND_API_KEY', ''));
            if ($resendKey !== '') {
                $html = view('emails.ve-dien-tu', compact('don', 'dsVe'))->render();
                $fromEmail = trim((string) env('RESEND_FROM_EMAIL', 'onboarding@resend.dev'));
                $fromName = trim((string) env('MAIL_FROM_NAME', 'CI NE MA'));
                $from = $fromName !== '' ? "{$fromName} <{$fromEmail}>" : $fromEmail;

                $res = Http::timeout(5)
                    ->withToken($resendKey)
                    ->post('https://api.resend.com/emails', [
                        'from'    => $from,
                        'to'      => [$don->email],
                        'subject' => 'CI NÊ MA — Vé điện tử & Hóa đơn #' . $don->ma_don,
                        'html'    => $html,
                    ]);
                if ($res->failed()) {
                    \Log::warning('Resend email failed', ['status' => $res->status(), 'body' => $res->body()]);
                }
                return;
            }

            $brevoKey = trim((string) env('BREVO_API_KEY', ''));
            if ($brevoKey !== '') {
                $html = view('emails.ve-dien-tu', compact('don', 'dsVe'))->render();
                Http::timeout(5)
                    ->withHeaders([
                        'api-key'      => $brevoKey,
                        'Content-Type' => 'application/json',
                    ])
                    ->post('https://api.brevo.com/v3/smtp/email', [
                        'sender'      => [
                            'name'  => (string) env('MAIL_FROM_NAME', 'CI NE MA'),
                            'email' => (string) env('MAIL_FROM_ADDRESS', 'dhhelo01@gmail.com'),
                        ],
                        'to'          => [['email' => $don->email, 'name' => $don->ten_khach]],
                        'subject'     => 'CI NÊ MA — Vé điện tử & Hóa đơn #' . $don->ma_don,
                        'htmlContent' => $html,
                    ]);
                return;
            }

            Mail::to($don->email)->send(new VeDienTuMail($don, $dsVe));
        } catch (\Throwable $e) {
            report($e);
        }
    }

    /**
     * Tìm thông tin đơn vé kèm danh sách ghế để hiển thị trang VietQR.
     */
    public function timDonTheoMa(string $maDon, ?int $userId = null): ?object
    {
        $this->giaiPhongDonQuaHan();
        $query = DB::table('don_ve as d')
            ->join('suat_chieu as sc', 'sc.id', '=', 'd.suat_chieu_id')
            ->join('phim as p', 'p.id', '=', 'sc.phim_id')
            ->join('phong_chieu as pc', 'pc.id', '=', 'sc.phong_chieu_id')
            ->leftJoin('ve as v', 'v.don_ve_id', '=', 'd.id')
            ->leftJoin('ghe as g', 'g.id', '=', 'v.ghe_id')
            ->where('d.ma_don', $maDon);

        if ($userId !== null) {
            $query->where('d.user_id', $userId);
        }

        return $query
            ->groupBy('d.id', 'd.user_id', 'd.suat_chieu_id', 'd.ma_don', 'd.tong_tien', 'd.phuong_thuc', 'd.trang_thai', 'd.ngay_dat', 'sc.bat_dau', 'p.ten', 'pc.ten')
            ->select([
                'd.*',
                'sc.bat_dau',
                'p.ten as ten_phim',
                'pc.ten as ten_phong',
                DB::raw("GROUP_CONCAT(g.ma_ghe ORDER BY g.hang_chu, g.so_cot SEPARATOR ', ') as danh_sach_ghe"),
            ])
            ->first();
    }

    /**
     * Tự động hủy đơn VietQR chờ thanh toán quá 10 phút và trả lại ghế trống.
     */
    public function giaiPhongDonQuaHan(): void
    {
        $cutoff = now()->subMinutes(self::SO_PHUT_GIU_GHE);
        $expiredIds = DB::table('don_ve')
            ->where('phuong_thuc', 'vietqr')
            ->where('trang_thai', 'cho_thanh_toan')
            ->where('ngay_dat', '<', $cutoff)
            ->pluck('id')
            ->all();

        if ($expiredIds === []) {
            return;
        }

        DB::transaction(function () use ($expiredIds) {
            DB::table('ve')->whereIn('don_ve_id', $expiredIds)->delete();
            DB::table('don_ve')->whereIn('id', $expiredIds)->update(['trang_thai' => 'da_huy']);
        });
    }

    /**
     * Cho phép người dùng hủy đơn chờ thanh toán và trả lại ghế để chọn lại.
     *
     * @return array{thanh_cong: bool, thong_bao: string, suat_chieu_id?: int}
     */
    public function huyDonChoThanhToan(string $maDon, int $userId): array
    {
        return DB::transaction(function () use ($maDon, $userId) {
            $don = DB::table('don_ve')
                ->where('ma_don', $maDon)
                ->where('user_id', $userId)
                ->lockForUpdate()
                ->first();

            if (!$don) {
                return ['thanh_cong' => false, 'thong_bao' => 'Không tìm thấy đơn vé.'];
            }
            if ($don->trang_thai === 'da_thanh_toan') {
                return ['thanh_cong' => false, 'thong_bao' => 'Đơn đã thanh toán, không thể hủy.', 'suat_chieu_id' => (int) $don->suat_chieu_id];
            }
            if ($don->trang_thai === 'da_huy') {
                return ['thanh_cong' => true, 'thong_bao' => 'Đơn đã được hủy trước đó.', 'suat_chieu_id' => (int) $don->suat_chieu_id];
            }

            DB::table('ve')->where('don_ve_id', $don->id)->delete();
            DB::table('don_ve')->where('id', $don->id)->update(['trang_thai' => 'da_huy']);

            return [
                'thanh_cong'    => true,
                'thong_bao'     => "Đã hủy đơn #{$maDon} và trả lại ghế trống.",
                'suat_chieu_id' => (int) $don->suat_chieu_id,
            ];
        });
    }
}
