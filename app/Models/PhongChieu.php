<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhongChieu extends Model
{
    protected $table = 'phong_chieu';
    public $timestamps = false;
    protected $fillable = ['ten', 'so_hang', 'so_cot', 'mo_ta'];
}
