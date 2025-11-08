<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TkKhachHangSeeding extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('tai_khoan_khach_hangs')->delete();

        DB::table('tai_khoan_khach_hangs')->truncate();

        DB::table('tai_khoan_khach_hangs')->insert([
            [
                'ho_va_ten' => 'Nguyễn Hoàng Phương',
                'email' => 'kuem271003@gmail.com',
                'so_dien_thoai'=> '0982078899',
                'ngay_sinh' =>'2003/10/27',
                'password' =>'123456',
            ],
            [
                'ho_va_ten' => 'Nguyễn Hoàng Lân',
                'email' => 'hoanglan@gmail.com',
                'so_dien_thoai'=> '0982078899',
                'ngay_sinh' =>'2003-10-23',
                'password' =>'123456',
            ],
        ]);
    }
}
