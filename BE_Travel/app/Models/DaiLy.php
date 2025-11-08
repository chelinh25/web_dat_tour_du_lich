<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
class DaiLy extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;
    protected $table = 'dai_lies';
    protected $fillable= [
        'ten_doanh_nghiep',
        'email',
        'so_dien_thoai',
        'dia_chi',
        'ma_so_thue',
        'tinh_trang',
    ];
}
