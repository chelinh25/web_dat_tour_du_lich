<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DaiLySeeding extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('dai_lies')->delete();

        DB::table('dai_lies')->truncate();

        DB::table('dai_lies')->insert([
            [
                'ten_doanh_nghiep'=> 'Viễn Đông Hotel',
                'email' => 'viendong@gmail.com',
                'so_dien_thoai' =>'098123456',
                'dia_chi' => '37 Hải Phòng, Thạc Gián, Hải Châu, Đà Nẵng',
                'ma_so_thue' => '001',
                'tinh_trang'=> 1,
            ],
            [
                'ten_doanh_nghiep' => 'Công Ty Du Lịch Việt Travel',
                'email' => 'info@viettravel.com',
                'so_dien_thoai' => '0909123456',
                'dia_chi' => '120 Nguyễn Huệ, Quận 1, TP. Hồ Chí Minh',
                'ma_so_thue' => '123456789',
                'tinh_trang' => 1,
            ],
            [
                'ten_doanh_nghiep' => 'Nhà Hàng Gió Biển',
                'email' => 'contact@gio-bien.com',
                'so_dien_thoai' => '0912123456',
                'dia_chi' => '25 Bãi Sau, Thành phố Vũng Tàu, Bà Rịa - Vũng Tàu',
                'ma_so_thue' => '987654321',
                'tinh_trang' => 1,
            ],
            [
                'ten_doanh_nghiep' => 'Công Ty Lữ Hành Saigontourist',
                'email' => 'support@saigontourist.net',
                'so_dien_thoai' => '02812345678',
                'dia_chi' => '45 Lê Thánh Tôn, Quận 1, TP. Hồ Chí Minh',
                'ma_so_thue' => '456789123',
                'tinh_trang' => 1,
            ],
            [
                'ten_doanh_nghiep' => 'Nhà Hàng Phố Cổ',
                'email' => 'info@pho-co.com',
                'so_dien_thoai' => '0249876543',
                'dia_chi' => '85 Hàng Gai, Hoàn Kiếm, Hà Nội',
                'ma_so_thue' => '321654987',
                'tinh_trang' => 1,
            ],
            [
                'ten_doanh_nghiep' => 'Công Ty TNHH Hạ Long Cruise',
                'email' => 'booking@halongcruise.com',
                'so_dien_thoai' => '0335678901',
                'dia_chi' => 'Số 12, Cảng Tuần Châu, Hạ Long, Quảng Ninh',
                'ma_so_thue' => '654987321',
                'tinh_trang' => 1,
            ],
            [
                'ten_doanh_nghiep' => 'Nhà Hàng Làng Chài',
                'email' => 'sales@lang-chai.com',
                'so_dien_thoai' => '0356789012',
                'dia_chi' => 'Số 8, Đường Võ Nguyên Giáp, Phan Thiết, Bình Thuận',
                'ma_so_thue' => '789654123',
                'tinh_trang' => 1,
            ],
            [
                'ten_doanh_nghiep' => 'Công Ty Du Lịch Biển Xanh',
                'email' => 'info@bienxanhtravel.vn',
                'so_dien_thoai' => '0934567890',
                'dia_chi' => '56 Nguyễn Trãi, Quận Thanh Xuân, Hà Nội',
                'ma_so_thue' => '147258369',
                'tinh_trang' => 1,
            ],
            [
                'ten_doanh_nghiep' => 'Nhà Hàng Lá Cọ',
                'email' => 'contact@lacorestaurant.com',
                'so_dien_thoai' => '0371234567',
                'dia_chi' => '92 Trần Phú, Thành phố Nha Trang, Khánh Hòa',
                'ma_so_thue' => '369852147',
                'tinh_trang' => 1,
            ],
            [
                'ten_doanh_nghiep' => 'Công Ty Du Lịch Đà Lạt Hoa',
                'email' => 'info@dalathoa.com',
                'so_dien_thoai' => '0913456789',
                'dia_chi' => 'Số 3, Đường 3/2, Phường 1, Đà Lạt, Lâm Đồng',
                'ma_so_thue' => '258963147',
                'tinh_trang' => 1,
            ],
            [
                'ten_doanh_nghiep' => 'Nhà Hàng Sông Hồng',
                'email' => 'booking@songhong.vn',
                'so_dien_thoai' => '0389876543',
                'dia_chi' => 'Số 18, Đường Lê Duẩn, Thành phố Hà Nội',
                'ma_so_thue' => '147369258',
                'tinh_trang' => 1,
            ],

        ]);
    }
}
