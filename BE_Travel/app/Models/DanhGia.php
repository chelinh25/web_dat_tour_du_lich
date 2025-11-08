<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
class DanhGia extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;
    protected $table = 'danh_gias';
    protected $fillable =[
        'id_tour',
        'ho_va_ten',
        'email',
        'so_dien_thoai',
        'noi_dung',
        'tinh_trang',
    ];
}
