<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('the_loai', function (Blueprint $table) {
            $table->id();
            $table->string('ten', 100);
            $table->string('slug', 100)->unique();
            $table->text('mo_ta')->nullable();
        });

        Schema::create('phim', function (Blueprint $table) {
            $table->id();
            $table->foreignId('the_loai_id')->constrained('the_loai')->restrictOnDelete();
            $table->string('ten', 200);
            $table->string('dao_dien', 120);
            $table->string('dien_vien', 255)->nullable();
            $table->unsignedSmallInteger('thoi_luong');
            $table->enum('do_tuoi', ['P', 'K', 'T13', 'T16', 'T18'])->default('P');
            $table->date('ngay_khoi_chieu');
            $table->string('poster', 500)->nullable();
            $table->text('mo_ta')->nullable();
            $table->enum('trang_thai', ['dang_chieu', 'sap_chieu', 'ngung_chieu'])->default('dang_chieu');
            $table->timestamps();
            $table->index(['the_loai_id', 'trang_thai'], 'idx_phim_tl_tt');
        });

        Schema::create('phim_the_loai', function (Blueprint $table) {
            $table->foreignId('phim_id')->constrained('phim')->cascadeOnDelete();
            $table->foreignId('the_loai_id')->constrained('the_loai')->cascadeOnDelete();
            $table->primary(['phim_id', 'the_loai_id']);
        });

        Schema::create('phong_chieu', function (Blueprint $table) {
            $table->id();
            $table->string('ten', 100);
            $table->unsignedTinyInteger('so_hang')->default(8);
            $table->unsignedTinyInteger('so_cot')->default(10);
            $table->string('mo_ta', 255)->nullable();
        });

        Schema::create('hang_ve', function (Blueprint $table) {
            $table->id();
            $table->string('ten', 60);
            $table->string('ma_mau', 20)->default('#0284c7');
            $table->unsignedInteger('gia_phu_thu')->default(0);
            $table->string('mo_ta', 255)->nullable();
        });

        Schema::create('ghe', function (Blueprint $table) {
            $table->id();
            $table->foreignId('phong_chieu_id')->constrained('phong_chieu')->cascadeOnDelete();
            $table->foreignId('hang_ve_id')->constrained('hang_ve')->restrictOnDelete();
            $table->char('hang_chu', 2);
            $table->unsignedTinyInteger('so_cot');
            $table->string('ma_ghe', 10);
            $table->unique(['phong_chieu_id', 'hang_chu', 'so_cot'], 'uq_phong_hang_cot');
        });

        Schema::create('suat_chieu', function (Blueprint $table) {
            $table->id();
            $table->foreignId('phim_id')->constrained('phim')->restrictOnDelete();
            $table->foreignId('phong_chieu_id')->constrained('phong_chieu')->restrictOnDelete();
            $table->dateTime('bat_dau')->index('idx_suat_bat_dau');
            $table->dateTime('ket_thuc');
            $table->unsignedInteger('gia_co_ban')->default(45000);
            $table->enum('trang_thai', ['dang_mo', 'tam_dung', 'da_ket_thuc'])->default('dang_mo');
        });

        Schema::create('giu_ghe', function (Blueprint $table) {
            $table->id();
            $table->foreignId('suat_chieu_id')->constrained('suat_chieu')->cascadeOnDelete();
            $table->foreignId('ghe_id')->constrained('ghe')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->dateTime('het_han')->index('idx_giu_ghe_het_han');
            $table->unique(['suat_chieu_id', 'ghe_id'], 'uq_giu_ghe_suat_ghe');
        });

        Schema::create('don_ve', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('suat_chieu_id')->constrained('suat_chieu')->restrictOnDelete();
            $table->string('ma_don', 30)->unique();
            $table->unsignedInteger('tong_tien')->default(0);
            $table->enum('phuong_thuc', ['vietqr', 'gia_lap_online', 'tai_quay'])->default('vietqr');
            $table->enum('trang_thai', ['cho_thanh_toan', 'da_thanh_toan', 'da_huy'])->default('da_thanh_toan');
            $table->dateTime('ngay_dat')->useCurrent();
            $table->index(['user_id', 'ngay_dat'], 'idx_don_ve_nd');
        });

        Schema::create('ve', function (Blueprint $table) {
            $table->id();
            $table->foreignId('don_ve_id')->constrained('don_ve')->cascadeOnDelete();
            $table->foreignId('suat_chieu_id')->constrained('suat_chieu')->restrictOnDelete();
            $table->foreignId('ghe_id')->constrained('ghe')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->char('ma_ve', 32)->unique();
            $table->unsignedInteger('gia_ve')->default(0);
            $table->dateTime('da_soat_luc')->nullable();
            $table->foreignId('nguoi_soat_id')->nullable()->constrained('users')->nullOnDelete();
            $table->unique(['suat_chieu_id', 'ghe_id'], 'uq_ve_suat_ghe');
        });

        Schema::create('luot_soat_ve', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ve_id')->nullable()->constrained('ve')->nullOnDelete();
            $table->foreignId('suat_chieu_id')->constrained('suat_chieu')->cascadeOnDelete();
            $table->string('ma_ve_nhap', 64);
            $table->foreignId('nhan_vien_id')->constrained('users')->restrictOnDelete();
            $table->enum('ket_qua', ['hop_le', 'da_dung', 'sai_suat', 'khong_ton_tai']);
            $table->string('ghi_chu', 255)->nullable();
            $table->dateTime('thoi_gian')->useCurrent()->index('idx_soat_thoi_gian');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('luot_soat_ve');
        Schema::dropIfExists('ve');
        Schema::dropIfExists('don_ve');
        Schema::dropIfExists('giu_ghe');
        Schema::dropIfExists('suat_chieu');
        Schema::dropIfExists('ghe');
        Schema::dropIfExists('hang_ve');
        Schema::dropIfExists('phong_chieu');
        Schema::dropIfExists('phim_the_loai');
        Schema::dropIfExists('phim');
        Schema::dropIfExists('the_loai');
    }
};
