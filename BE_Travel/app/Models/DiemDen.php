<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
class DiemDen extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;
    protected $table = 'diem_dens';
    protected $fillable =[
        'ten_diem_den',
        'ten_thanh_pho',
        'dia_chi_cu_the',
        'hinh_anh',
        'mo_ta',
        'tinh_trang',
    ];
}
