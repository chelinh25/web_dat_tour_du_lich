<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class QLDatTourSeeding extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('q_l_dat_tours')->delete();

        DB::table('q_l_dat_tours')->truncate();

        DB::table('q_l_dat_tours')->insert([
            [
                'id_tour' => 001,
                'id_khach_hang' =>003,
                'so_nguoi_lon' => 10,
                'so_tre_em' => 5,
                'don_gia' =>1000000,
                'tong_tien' =>12500000,
                'ngay_dat' => '2022-01-01',
                'ngay_bat_dau' => '2022-02-01',
                'ngay_ket_thuc' => '2022-02-06',
                'tinh_trang' => 0,
                'id_huong_dan_vien'=>1,
                'khoi_hanh'=>1,
            ],
            [
                'id_tour' => 007,
                'id_khach_hang' =>001,
                'so_nguoi_lon' => 10,
                'so_tre_em' => 5,
                'don_gia' =>10000000,
                'tong_tien' =>75000000,
                'ngay_dat' => '2024-12-01',
                'ngay_bat_dau' => '2024-12-12',
                'ngay_ket_thuc' => '2024-12-19',
                'tinh_trang' => 0,
                'id_huong_dan_vien'=>4,
                'khoi_hanh'=>3,
            ],
            [
                'id_tour' => 004,
                'id_khach_hang' =>002,
                'so_nguoi_lon' => 5,
                'so_tre_em' => 0,
                'don_gia' =>2000000,
                'tong_tien' =>10000000,
                'ngay_dat' => '2022-9-27',
                'ngay_bat_dau' => '2022-10-7',
                'ngay_ket_thuc' => '2022-10-10',
                'tinh_trang' => 0,
                'id_huong_dan_vien'=>2,
                'khoi_hanh'=>2,
            ],

        ]);
    }

}
