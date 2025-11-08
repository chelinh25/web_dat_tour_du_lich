<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChucVuSeeding extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('chuc_vus')->delete();

        DB::table('chuc_vus')->truncate();

        DB::table('chuc_vus')->insert([
            [
                'id'             =>  1,
                'ten_chuc_vu'      =>  'Admin',
                'tinh_trang'      =>  1,
            ],
            [
                'id'             =>  2,
                'ten_chuc_vu'      =>  'Nhân Viên',
                'tinh_trang'      =>  1,

            ],
        ]);
    }
}
