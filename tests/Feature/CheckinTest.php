<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CheckinTest extends TestCase
{
    use RefreshDatabase;

    private function seedTicketData(): array
    {
        $now = now();
        $tl = DB::table('the_loai')->insertGetId(['ten' => 'Tâm lý', 'slug' => 'tam-ly']);
        $phim = DB::table('phim')->insertGetId([
            'the_loai_id'     => $tl,
            'ten'             => 'Phim Soát Vé',
            'dao_dien'        => 'Đạo diễn Test',
            'thoi_luong'      => 100,
            'do_tuoi'         => 'P',
            'ngay_khoi_chieu' => $now->toDateString(),
            'trang_thai'      => 'dang_chieu',
            'created_at'      => $now,
            'updated_at'      => $now,
        ]);
        $phong = DB::table('phong_chieu')->insertGetId(['ten' => 'Phòng 1', 'so_hang' => 1, 'so_cot' => 2]);
        $hangVe = DB::table('hang_ve')->insertGetId(['ten' => 'Standard', 'ma_mau' => '#4b2390', 'gia_phu_thu' => 0]);
        $ghe1 = DB::table('ghe')->insertGetId(['phong_chieu_id' => $phong, 'hang_ve_id' => $hangVe, 'hang_chu' => 'A', 'so_cot' => 1, 'ma_ghe' => 'A1']);
        $ghe2 = DB::table('ghe')->insertGetId(['phong_chieu_id' => $phong, 'hang_ve_id' => $hangVe, 'hang_chu' => 'A', 'so_cot' => 2, 'ma_ghe' => 'A2']);

        $suat1 = DB::table('suat_chieu')->insertGetId([
            'phim_id'        => $phim,
            'phong_chieu_id' => $phong,
            'bat_dau'        => $now->copy()->addHours(2),
            'ket_thuc'       => $now->copy()->addHours(4),
            'gia_co_ban'     => 60000,
            'trang_thai'     => 'dang_mo',
        ]);
        $suat2 = DB::table('suat_chieu')->insertGetId([
            'phim_id'        => $phim,
            'phong_chieu_id' => $phong,
            'bat_dau'        => $now->copy()->addHours(5),
            'ket_thuc'       => $now->copy()->addHours(7),
            'gia_co_ban'     => 60000,
            'trang_thai'     => 'dang_mo',
        ]);

        $khach = User::create(['name' => 'Khach', 'email' => 'k@ex.com', 'password' => Hash::make('123456')]);
        $staff = User::create(['name' => 'Staff', 'email' => 's@ex.com', 'password' => Hash::make('123456')]);
        $staff->vai_tro = 'nhan_vien_soat_ve';
        $staff->save();

        $donDaTT = DB::table('don_ve')->insertGetId([
            'user_id'       => $khach->id,
            'suat_chieu_id' => $suat1,
            'ma_don'        => 'CM261214TEST01',
            'tong_tien'     => 60000,
            'phuong_thuc'   => 'vietqr',
            'trang_thai'    => 'da_thanh_toan',
            'ngay_dat'      => $now,
        ]);
        $donChuaTT = DB::table('don_ve')->insertGetId([
            'user_id'       => $khach->id,
            'suat_chieu_id' => $suat1,
            'ma_don'        => 'CM261214TEST02',
            'tong_tien'     => 60000,
            'phuong_thuc'   => 'vietqr',
            'trang_thai'    => 'cho_thanh_toan',
            'ngay_dat'      => $now,
        ]);

        DB::table('ve')->insert([
            'don_ve_id'     => $donDaTT,
            'suat_chieu_id' => $suat1,
            'ghe_id'        => $ghe1,
            'user_id'       => $khach->id,
            'ma_ve'         => 'VE-VALID-001',
            'gia_ve'        => 60000,
        ]);
        DB::table('ve')->insert([
            'don_ve_id'     => $donChuaTT,
            'suat_chieu_id' => $suat1,
            'ghe_id'        => $ghe2,
            'user_id'       => $khach->id,
            'ma_ve'         => 'VE-UNPAID-002',
            'gia_ve'        => 60000,
        ]);

        return compact('staff', 'suat1', 'suat2');
    }

    public function test_soat_ve_duyet_hop_le_va_chan_quet_trung_sai_suat_chua_thanh_toan(): void
    {
        $fx = $this->seedTicketData();

        // Quét sai mã
        $this->actingAs($fx['staff'])
            ->postJson('/api/soat-ve', ['suat_id' => $fx['suat1'], 'ma_ve' => 'VE-KHONG-CO'])
            ->assertStatus(200)
            ->assertJson(['hop_le' => false, 'trang_thai' => 'khong_ton_tai']);

        // Quét vé chưa thanh toán
        $this->actingAs($fx['staff'])
            ->postJson('/api/soat-ve', ['suat_id' => $fx['suat1'], 'ma_ve' => 'VE-UNPAID-002'])
            ->assertStatus(200)
            ->assertJson(['hop_le' => false, 'trang_thai' => 'chua_thanh_toan']);

        // Quét vé đúng nhưng chọn nhầm suất chiếu
        $this->actingAs($fx['staff'])
            ->postJson('/api/soat-ve', ['suat_id' => $fx['suat2'], 'ma_ve' => 'VE-VALID-001'])
            ->assertStatus(200)
            ->assertJson(['hop_le' => false, 'trang_thai' => 'sai_suat']);

        // Quét vé hợp lệ lần 1 -> duyệt
        $this->actingAs($fx['staff'])
            ->postJson('/api/soat-ve', ['suat_id' => $fx['suat1'], 'ma_ve' => 'VE-VALID-001'])
            ->assertStatus(200)
            ->assertJson(['hop_le' => true, 'trang_thai' => 'hop_le']);

        // Quét lại lần 2 -> cảnh báo đã dùng
        $this->actingAs($fx['staff'])
            ->postJson('/api/soat-ve', ['suat_id' => $fx['suat1'], 'ma_ve' => 'VE-VALID-001'])
            ->assertStatus(200)
            ->assertJson(['hop_le' => false, 'trang_thai' => 'da_dung']);
    }
}
