<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KhachhangSeeding extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('khach_hangs')->delete();
        DB::table('khach_hangs')->insert([
            [
                'ho_va_ten' => 'Nguyễn Văn A',
                'email' => 'vana1@gmail.com',
                'so_dien_thoai' => '0905097771',
                'ngay_sinh' => '1998-05-12',
                'cccd' => '1234567111',
                'gioi_tinh' => '1',
                'quoc_tich' => 'Việt Nam',
                'ghi_chu' => 'khong có',
            ],
            [
                'ho_va_ten' => 'Trần Thị B',
                'email' => 'tranb@gmail.com',
                'so_dien_thoai' => '0905097772',
                'ngay_sinh' => '1995-07-20',
                'cccd' => '1234567112',
                'gioi_tinh' => '0',
                'quoc_tich' => 'Việt Nam',
                'ghi_chu' => 'khong có',

            ],
            [
                'ho_va_ten' => 'Lê Văn C',
                'email' => 'levanc@gmail.com',
                'so_dien_thoai' => '0905097773',
                'ngay_sinh' => '2000-03-27',
                'cccd' => '1234567113',
                'gioi_tinh' => '1',
                'quoc_tich' => 'Việt Nam',
                'ghi_chu' => 'khong có',

            ],
            [
                'ho_va_ten' => 'Phạm Văn D',
                'email' => 'phamvand@gmail.com',
                'so_dien_thoai' => '0905097774',
                'ngay_sinh' => '1999-12-15',
                'cccd' => '1234567114',
                'gioi_tinh' => '1',
                'quoc_tich' => 'Việt Nam',
                'ghi_chu' => 'khong có',

            ],
            [
                'ho_va_ten' => 'Hoàng Thị E',
                'email' => 'hoange@gmail.com',
                'so_dien_thoai' => '0905097775',
                'ngay_sinh' => '1997-01-10',
                'cccd' => '1234567115',
                'gioi_tinh' => '0',
                'quoc_tich' => 'Việt Nam',
                'ghi_chu' => 'khong có',

            ],
            [
                'ho_va_ten' => 'Vũ Văn F',
                'email' => 'vuf@gmail.com',
                'so_dien_thoai' => '0905097776',
                'ngay_sinh' => '2001-09-08',
                'cccd' => '1234567116',
                'gioi_tinh' => '1',
                'quoc_tich' => 'Việt Nam',
                'ghi_chu' => 'khong có',

            ],
            [
                'ho_va_ten' => 'Đặng Thị G',
                'email' => 'dangtg@gmail.com',
                'so_dien_thoai' => '0905097777',
                'ngay_sinh' => '2002-11-30',
                'cccd' => '1234567117',
                'gioi_tinh' => '0',
                'quoc_tich' => 'Việt Nam',
                'ghi_chu' => 'khong có',

            ],
            [
                'ho_va_ten' => 'Nguyễn Thị H',
                'email' => 'nguyenh@gmail.com',
                'so_dien_thoai' => '0905097778',
                'ngay_sinh' => '1996-06-06',
                'cccd' => '1234567118',
                'gioi_tinh' => '0',
                'quoc_tich' => 'Việt Nam',
                'ghi_chu' => 'khong có',

            ],
            [
                'ho_va_ten' => 'Lý Văn I',
                'email' => 'lyvi@gmail.com',
                'so_dien_thoai' => '0905097779',
                'ngay_sinh' => '1994-02-18',
                'cccd' => '1234567119',
                'gioi_tinh' => '1',
                'quoc_tich' => 'Việt Nam',
                'ghi_chu' => 'khong có',

            ],
            [
                'ho_va_ten' => 'Phan Văn J',
                'email' => 'phanvj@gmail.com',
                'so_dien_thoai' => '0905097780',
                'ngay_sinh' => '2003-03-15',
                'cccd' => '1234567120',
                'gioi_tinh' => '1',
                'quoc_tich' => 'Việt Nam',
                'ghi_chu' => 'khong có',

            ],
        ]);
    }
}
