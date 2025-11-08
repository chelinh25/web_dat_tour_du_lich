<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
class PhanQuyen extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;
    protected $table ='phan_quyens';
    protected $fillable = [
        'id_chuc_vu',
        'id_chuc_nang',
    ];
}
