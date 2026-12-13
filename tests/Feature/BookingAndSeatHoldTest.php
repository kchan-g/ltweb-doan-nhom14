<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\DatVeService;
use App\Services\SeatMapService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class BookingAndSeatHoldTest extends TestCase
{
    use RefreshDatabase;

    private function seedCinemaFixture(string $batDau = '+2 hours'): array
    {
        $now = now();
        $theLoaiId = DB::table('the_loai')->insertGetId([
            'ten'   => 'Hành động',
            'slug'  => 'hanh-dong',
            'mo_ta' => 'Phim hành động',
        ]);

        $phimId = DB::table('phim')->insertGetId([
            'the_loai_id'     => $theLoaiId,
            'ten'             => 'Phim Test',
            'dao_dien'        => 'Đạo diễn Test',
            'thoi_luong'      => 120,
            'do_tuoi'         => 'T16',
            'ngay_khoi_chieu' => $now->toDateString(),
            'trang_thai'      => 'dang_chieu',
            'created_at'      => $now,
            'updated_at'      => $now,
        ]);

        $phongId = DB::table('phong_chieu')->insertGetId([
            'ten'     => 'Phòng Test 01',
            'so_hang' => 1,
            'so_cot'  => 8,
        ]);

        $hangVeId = DB::table('hang_ve')->insertGetId([
            'ten'         => 'Standard',
            'ma_mau'      => '#4b2390',
            'gia_phu_thu' => 0,
        ]);

        $gheIds = [];
        for ($c = 1; $c <= 8; $c++) {
            $gheIds[] = DB::table('ghe')->insertGetId([
                'phong_chieu_id' => $phongId,
                'hang_ve_id'     => $hangVeId,
                'hang_chu'       => 'A',
                'so_cot'         => $c,
                'ma_ghe'         => 'A' . $c,
            ]);
        }

        $start = now()->modify($batDau);
        $suatId = DB::table('suat_chieu')->insertGetId([
            'phim_id'        => $phimId,
            'phong_chieu_id' => $phongId,
            'bat_dau'        => $start->format('Y-m-d H:i:s'),
            'ket_thuc'       => $start->copy()->addMinutes(120)->format('Y-m-d H:i:s'),
            'gia_co_ban'     => 65000,
            'trang_thai'     => 'dang_mo',
        ]);

        $user1 = User::create([
            'name'     => 'Khach 1',
            'email'    => 'khach1@example.com',
            'password' => Hash::make('matkhau123'),
            'vai_tro'  => 'khach_hang',
        ]);
        $user2 = User::create([
            'name'     => 'Khach 2',
            'email'    => 'khach2@example.com',
            'password' => Hash::make('matkhau123'),
            'vai_tro'  => 'khach_hang',
        ]);

        return compact('phimId', 'phongId', 'suatId', 'gheIds', 'user1', 'user2');
    }

    public function test_giu_ghe_chong_trung_toi_da_6_ghe_va_dem_nguoc_dung_10_phut(): void
    {
        $fx = $this->seedCinemaFixture('+2 hours');
        $service = app(DatVeService::class);
        $seatMapService = app(SeatMapService::class);

        $kq1 = $service->giuGhe($fx['suatId'], $fx['gheIds'][0], $fx['user1']->id);
        $this->assertTrue($kq1['thanh_cong']);
        $this->assertSame(600, $kq1['giay_con_lai']);

        // User 2 không thể giữ cùng ghế đó
        $kqTrung = $service->giuGhe($fx['suatId'], $fx['gheIds'][0], $fx['user2']->id);
        $this->assertFalse($kqTrung['thanh_cong']);
        $this->assertSame(409, $kqTrung['code']);

        // Kiểm tra SeatMapService tính giây còn lại <= 600 (không bị lệch +7 tiếng)
        $map = $seatMapService->soDoGhe($fx['suatId'], $fx['user1']->id);
        $this->assertGreaterThan(590, $map['giay_con_lai']);
        $this->assertLessThanOrEqual(600, $map['giay_con_lai']);

        // Giữ thêm tới 6 ghế là tối đa; ghế thứ 7 bị chặn
        for ($i = 1; $i < 6; $i++) {
            $this->assertTrue($service->giuGhe($fx['suatId'], $fx['gheIds'][$i], $fx['user1']->id)['thanh_cong']);
        }
        $kqThu7 = $service->giuGhe($fx['suatId'], $fx['gheIds'][6], $fx['user1']->id);
        $this->assertFalse($kqThu7['thanh_cong']);
        $this->assertSame(422, $kqThu7['code']);
    }

    public function test_chan_dat_ve_va_giu_ghe_khi_suat_chieu_da_qua_gio(): void
    {
        $fx = $this->seedCinemaFixture('-30 minutes');
        $service = app(DatVeService::class);

        $kqGiu = $service->giuGhe($fx['suatId'], $fx['gheIds'][0], $fx['user1']->id);
        $this->assertFalse($kqGiu['thanh_cong']);
        $this->assertSame(422, $kqGiu['code']);

        $this->actingAs($fx['user1'])
            ->get('/chon-ghe/' . $fx['suatId'])
            ->assertRedirect('/phim/' . $fx['phimId']);
    }

    public function test_dat_ve_vietqr_webhook_thanh_cong_va_chong_goi_trung(): void
    {
        Mail::fake();
        $fx = $this->seedCinemaFixture('+2 hours');
        $service = app(DatVeService::class);

        $service->giuGhe($fx['suatId'], $fx['gheIds'][0], $fx['user1']->id);
        $service->giuGhe($fx['suatId'], $fx['gheIds'][1], $fx['user1']->id);

        $donKq = $service->xacNhanDatVe(
            $fx['suatId'],
            $fx['user1']->id,
            [$fx['gheIds'][0], $fx['gheIds'][1]],
            'vietqr'
        );

        $this->assertTrue($donKq['thanh_cong']);
        $maDon = $donKq['ma_don'];

        $this->assertDatabaseHas('don_ve', [
            'ma_don'     => $maDon,
            'tong_tien'  => 130000,
            'trang_thai' => 'cho_thanh_toan',
        ]);

        $secret = trim((string) env('VIETQR_WEBHOOK_SECRET', ''));
        $headers = $secret !== '' ? ['Authorization' => 'Apikey ' . $secret] : [];

        if ($secret !== '') {
            // Sai chữ ký webhook -> 401
            $this->postJson('/api/webhook-vietqr', [
                'content'        => 'SEVQR ' . $maDon,
                'transferAmount' => 130000,
            ])->assertStatus(401);
        }

        // Chuyển thiếu tiền -> từ chối (400)
        $this->withHeaders($headers)->postJson('/api/webhook-vietqr', [
            'content'        => 'SEVQR ' . $maDon,
            'transferAmount' => 50000,
            'transferType'   => 'in',
        ])->assertStatus(400);

        // Chuyển đủ tiền -> xác nhận thành công (200)
        $this->withHeaders($headers)->postJson('/api/webhook-vietqr', [
            'content'        => 'MBVCB ' . $maDon . ' chuyen khoan',
            'transferAmount' => 130000,
            'transferType'   => 'in',
        ])->assertStatus(200)->assertJson(['thanh_cong' => true]);

        $this->assertDatabaseHas('don_ve', [
            'ma_don'     => $maDon,
            'trang_thai' => 'da_thanh_toan',
        ]);

        // Webhook gọi lại lần 2 (idempotent) vẫn trả 200 nhưng không lỗi
        $this->withHeaders($headers)->postJson('/api/webhook-vietqr', [
            'content'        => $maDon,
            'transferAmount' => 130000,
            'transferType'   => 'in',
        ])->assertStatus(200)->assertJson(['thanh_cong' => true]);
    }

    public function test_don_vietqr_qua_10_phut_tu_dong_huy_va_tra_ghe(): void
    {
        $fx = $this->seedCinemaFixture('+3 hours');
        $service = app(DatVeService::class);

        $service->giuGhe($fx['suatId'], $fx['gheIds'][0], $fx['user1']->id);
        $donKq = $service->xacNhanDatVe($fx['suatId'], $fx['user1']->id, [$fx['gheIds'][0]], 'vietqr');
        $maDon = $donKq['ma_don'];

        $this->travel(11)->minutes();
        $service->giaiPhongDonQuaHan();

        $this->assertDatabaseHas('don_ve', [
            'ma_don'     => $maDon,
            'trang_thai' => 'da_huy',
        ]);
        $this->assertSame(0, DB::table('ve')->where('suat_chieu_id', $fx['suatId'])->count());

        // Người khác có thể giữ lại ghế đó
        $this->assertTrue($service->giuGhe($fx['suatId'], $fx['gheIds'][0], $fx['user2']->id)['thanh_cong']);
    }
}
