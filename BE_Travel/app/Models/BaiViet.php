<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BaiViet extends Model
{
    protected $table = 'bai_viets';
    protected $fillable =[
        'ten_bai_viet',
        'slug_bai_viet',
        'hinh_anh',
        'mo_ta',
        'noi_dung',
        'tinh_trang',

    ];
}
