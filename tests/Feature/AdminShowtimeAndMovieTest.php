<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminShowtimeAndMovieTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_tao_sua_phim_va_chan_suat_chieu_trung_gio_phong(): void
    {
        $now = now();
        $admin = User::create([
            'name'     => 'Admin',
            'email'    => 'admin@ex.com',
            'password' => Hash::make('matkhau123'),
        ]);
        $admin->vai_tro = 'quan_tri';
        $admin->save();

        // Tạo thể loại
        $this->actingAs($admin)->post('/quan-tri/the-loai', [
            'ten'   => 'Khoa học viễn tưởng',
            'mo_ta' => 'Sci-fi',
        ])->assertSessionHas('success');

        $theLoaiId = (int) DB::table('the_loai')->value('id');

        // Tạo phim
        $this->actingAs($admin)->post('/quan-tri/phim', [
            'ten'             => 'Interstellar',
            'the_loai_id'     => $theLoaiId,
            'dao_dien'        => 'Christopher Nolan',
            'thoi_luong'      => 150,
            'do_tuoi'         => 'T13',
            'ngay_khoi_chieu' => $now->toDateString(),
            'trang_thai'      => 'dang_chieu',
        ])->assertSessionHas('success');

        $phimId = (int) DB::table('phim')->value('id');

        // Sửa phim
        $this->actingAs($admin)->put('/quan-tri/phim/' . $phimId, [
            'ten'             => 'Interstellar IMAX',
            'the_loai_id'     => $theLoaiId,
            'dao_dien'        => 'Christopher Nolan',
            'thoi_luong'      => 160,
            'do_tuoi'         => 'T13',
            'ngay_khoi_chieu' => $now->toDateString(),
            'trang_thai'      => 'dang_chieu',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('phim', ['id' => $phimId, 'ten' => 'Interstellar IMAX']);

        // Tạo phòng chiếu
        $phongId = DB::table('phong_chieu')->insertGetId([
            'ten'     => 'Phòng A',
            'so_hang' => 2,
            'so_cot'  => 2,
        ]);

        $ngayMai = now()->addDay()->format('Y-m-d');

        // Suất 18:00 - 20:40 (160 phút) -> hợp lệ
        $this->actingAs($admin)->post('/quan-tri/suat-chieu', [
            'phim_id'        => $phimId,
            'phong_chieu_id' => $phongId,
            'ngay_chieu'     => $ngayMai,
            'gio_chieu'      => '18:00',
            'gia_co_ban'     => 75000,
        ])->assertSessionHas('success');

        // Suất 19:00 cùng phòng -> bị chặn do trùng khung giờ
        $this->actingAs($admin)->post('/quan-tri/suat-chieu', [
            'phim_id'        => $phimId,
            'phong_chieu_id' => $phongId,
            'ngay_chieu'     => $ngayMai,
            'gio_chieu'      => '19:00',
            'gia_co_ban'     => 75000,
        ])->assertSessionHas('error');

        $this->assertSame(1, DB::table('suat_chieu')->count());

        // Suất 21:30 cùng phòng -> không trùng, tạo thành công
        $this->actingAs($admin)->post('/quan-tri/suat-chieu', [
            'phim_id'        => $phimId,
            'phong_chieu_id' => $phongId,
            'ngay_chieu'     => $ngayMai,
            'gio_chieu'      => '21:30',
            'gia_co_ban'     => 75000,
        ])->assertSessionHas('success');

        $this->assertSame(2, DB::table('suat_chieu')->count());

        // Trang thống kê lọc theo khoảng ngày (tự chuẩn hóa nếu từ ngày > đến ngày)
        $this->actingAs($admin)
            ->get('/thong-ke?tu_ngay=' . now()->format('Y-m-d') . '&den_ngay=' . now()->addDays(2)->format('Y-m-d'))
            ->assertStatus(200);

        $this->actingAs($admin)
            ->get('/thong-ke?tu_ngay=2026-12-13&den_ngay=2026-12-12')
            ->assertStatus(200)
            ->assertSee('value="2026-12-12"', false)
            ->assertSee('value="2026-12-13"', false);
    }
}
