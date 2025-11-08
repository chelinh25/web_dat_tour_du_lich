<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
class ChucNang extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;
    protected $table ='chuc_nangs';
    protected $fillable = [
        'ten_chuc_nang',
    ];
}
