<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HuongDanVien extends Model
{
    protected $table ='huong_dan_viens';
    protected $fillable = [
        'ho_va_ten',
        'email',
        'password',
        'ngon_ngu',
        'so_dien_thoai',
        'tinh_trang',
    ];
}
