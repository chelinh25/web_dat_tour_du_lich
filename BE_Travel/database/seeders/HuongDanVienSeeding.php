<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HuongDanVienSeeding extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('huong_dan_viens')->delete();

        DB::table('huong_dan_viens')->truncate();

        DB::table('huong_dan_viens')->insert([
            [
                'ho_va_ten'=> ' Phạm Công Đat',
                'email' => 'phamdat@gmail.com',
                'password' =>'123456',
                'ngon_ngu' => 'Tiếng Hàn',
                'so_dien_thoai' =>'098123456',
                'tinh_trang'=> 1,
            ],
             [
                'ho_va_ten'=> ' Bùi Thế Lực',
                'email' => 'BuiLuc@gmail.com',
                'password' =>'123456',
                'ngon_ngu' => 'Tiếng Trung',
                'so_dien_thoai' =>'098123654',
                'tinh_trang'=> 1,
            ],
             [
                'ho_va_ten'=> ' Nguyễn Hoàng Phương',
                'email' => 'kuem271003@gmail.com',
                'password' =>'123456',
                'ngon_ngu' => 'Tiếng Thái',
                'so_dien_thoai' =>'098123789',
                'tinh_trang'=> 1,
            ],
             [
                'ho_va_ten'=> 'Nguyên Văn Vỹ',
                'email' => 'Vy@gmail.com',
                'password' =>'123456',
                'ngon_ngu' => 'Tiếng Nhật',
                'so_dien_thoai' =>'098122222',
                'tinh_trang'=> 1,
            ],
        ]);
    }
}
