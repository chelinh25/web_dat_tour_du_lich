<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
class DanhSachTour extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;
    protected $table = 'danh_sach_tours';
    protected $fillable =[
        'ten_tour',
        'slug_tour',
        'hinh_anh',
        'mo_ta',
        'khoi_hanh',
        'lich_trinh',
        'gia_tour',
        'tinh_trang',
        'is_pro',
        'is_sieu_chat',
        'is_bth'
    ];
}
