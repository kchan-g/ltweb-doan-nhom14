<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SuatChieu extends Model
{
    protected $table = 'suat_chieu';
    public $timestamps = false;

    protected $fillable = [
        'phim_id', 'phong_chieu_id', 'bat_dau', 'ket_thuc', 'gia_co_ban', 'trang_thai',
    ];

    public function phim(): BelongsTo
    {
        return $this->belongsTo(Phim::class, 'phim_id');
    }

    public function phongChieu(): BelongsTo
    {
        return $this->belongsTo(PhongChieu::class, 'phong_chieu_id');
    }
}
