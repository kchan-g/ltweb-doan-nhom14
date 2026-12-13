<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_khach_hang_co_the_dang_ky_va_dang_nhap(): void
    {
        $res = $this->post('/dang-ky', [
            'name'                  => 'Nguyen Van Test',
            'email'                 => 'testuser@example.com',
            'so_dien_thoai'         => '0901234567',
            'password'              => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $res->assertRedirect('/');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email'   => 'testuser@example.com',
            'vai_tro' => 'khach_hang',
        ]);

        $this->post('/dang-xuat')->assertRedirect('/');
        $this->assertGuest();

        $this->post('/dang-nhap', [
            'email'    => 'testuser@example.com',
            'password' => 'wrongpass',
        ])->assertSessionHasErrors();
        $this->assertGuest();

        $this->post('/dang-nhap', [
            'email'    => 'testuser@example.com',
            'password' => 'secret123',
        ])->assertRedirect('/');
        $this->assertAuthenticated();
    }

    public function test_doi_mat_khau_kiem_tra_mat_khau_cu(): void
    {
        $user = User::create([
            'name'     => 'Khach Hang',
            'email'    => 'khach@example.com',
            'password' => Hash::make('matkhau123'),
            'vai_tro'  => 'khach_hang',
        ]);

        $this->actingAs($user)
            ->post('/doi-mat-khau', [
                'current_password'      => 'sai_mat_khau',
                'password'              => 'matkhaumoi123',
                'password_confirmation' => 'matkhaumoi123',
            ])
            ->assertSessionHasErrors('current_password');

        $this->actingAs($user)
            ->post('/doi-mat-khau', [
                'current_password'      => 'matkhau123',
                'password'              => 'matkhaumoi123',
                'password_confirmation' => 'matkhaumoi123',
            ])
            ->assertSessionHas('success');

        $this->assertTrue(Hash::check('matkhaumoi123', $user->fresh()->password));
    }

    public function test_phan_quyen_chan_khach_hang_va_cho_phep_nhan_vien_dung_vai_tro(): void
    {
        $khach = User::create([
            'name'     => 'Khach',
            'email'    => 'k@example.com',
            'password' => Hash::make('matkhau123'),
            'vai_tro'  => 'khach_hang',
        ]);
        $soatVe = User::create([
            'name'     => 'Soat Ve',
            'email'    => 'sv@example.com',
            'password' => Hash::make('matkhau123'),
        ]);
        $soatVe->vai_tro = 'nhan_vien_soat_ve';
        $soatVe->save();

        $admin = User::create([
            'name'     => 'Admin',
            'email'    => 'ad@example.com',
            'password' => Hash::make('matkhau123'),
        ]);
        $admin->vai_tro = 'quan_tri';
        $admin->save();

        $this->actingAs($khach)->get('/quan-tri')->assertStatus(403);
        $this->actingAs($khach)->get('/thong-ke')->assertStatus(403);
        $this->actingAs($khach)->get('/soat-ve')->assertStatus(403);

        $this->actingAs($soatVe)->get('/soat-ve')->assertStatus(200);
        $this->actingAs($soatVe)->get('/quan-tri')->assertStatus(403);

        $this->actingAs($admin)->get('/quan-tri')->assertStatus(200);
        $this->actingAs($admin)->get('/thong-ke')->assertStatus(200);
        $this->actingAs($admin)->get('/soat-ve')->assertStatus(200);
    }
}
