<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TheLoai extends Model
{
    protected $table = 'the_loai';
    public $timestamps = false;
    protected $fillable = ['ten', 'slug', 'mo_ta'];

    public function phims(): HasMany
    {
        return $this->hasMany(Phim::class, 'the_loai_id');
    }
}
