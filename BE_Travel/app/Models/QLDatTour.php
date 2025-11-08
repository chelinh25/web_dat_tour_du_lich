<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
class QLDatTour extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;
    protected $table='q_l_dat_tours';
    protected $fillable=[
        'id_tour',
        'id_khach_hang',
        'so_nguoi_lon',
        'so_tre_em',
        'tong_tien',
        
        'khoi_hanh',
        'ngay_dat',
        'ngay_bat_dau',
        'ngay_ket_thuc',
        'tinh_trang',
        'id_huong_dan_vien',
    ];
}
