<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NhanVienSeeding extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('nhan_viens')->delete();

        DB::table('nhan_viens')->truncate();

        DB::table('nhan_viens')->insert([
            [
                'id_chuc_vu'=> 1,
                'ho_va_ten' => 'NGuyễn Hoàng Phương',
                'email' => 'kuem271003@gmail.com',
                'password' =>'123456',
                'so_dien_thoai' =>'0982078899',
            ],
            [
                'id_chuc_vu'=> 2,
                'ho_va_ten' => 'NGuyễn Hoàng Lan',
                'email' => 'lanlan@gmail.com',
                'password' =>'123456',
                'so_dien_thoai' =>'0982078899',
            ],
            [
                'id_chuc_vu'=> 2,
                'ho_va_ten' => 'Phạm Đạt',
                'email' => 'datngu@gmail.com',
                'password' =>'123456',
                'so_dien_thoai' =>'0982078899',
            ],
            [
                'id_chuc_vu'=> 2,
                'ho_va_ten' => 'Phú Quang',
                'email' => 'lephuquang@gmail.com',
                'password' =>'123456',
                'so_dien_thoai' =>'0982078899',
            ],
            [
                'id_chuc_vu'=> 2,
                'ho_va_ten' => 'Hữu Sỹ',
                'email' => '123syok@gmail.com',
                'password' =>'123456',
                'so_dien_thoai' =>'0982078899',
            ],

        ]);
    }
}
