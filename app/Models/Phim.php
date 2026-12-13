<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Phim extends Model
{
    protected $table = 'phim';

    protected $fillable = [
        'the_loai_id', 'ten', 'dao_dien', 'dien_vien',
        'thoi_luong', 'do_tuoi', 'ngay_khoi_chieu', 'poster', 'mo_ta', 'trang_thai',
    ];

    public function theLoai(): BelongsTo
    {
        return $this->belongsTo(TheLoai::class, 'the_loai_id');
    }

    public function suatChieus(): HasMany
    {
        return $this->hasMany(SuatChieu::class, 'phim_id');
    }
}
