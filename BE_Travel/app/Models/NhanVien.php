<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class NhanVien extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;
    protected $table = 'nhan_viens';
    protected $fillable = [
        'id_chuc_vu',
        'ho_va_ten',
        'email',
        'password',
        'so_dien_thoai',
        'is_block',
        'hash_reset',
    ];
}
