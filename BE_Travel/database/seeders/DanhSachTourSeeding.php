<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DanhSachTourSeeding extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('danh_sach_tours')->delete();
        DB::table('danh_sach_tours')->insert([
             [
                 'ten_tour'=>'2N1D Đà Lạt',
                 'slug_tour'=>'2N1D_da_lat',
                 'hinh_anh'=>'https://www.tuannguyentravel.com/data/sl/da-lat-2022.jpg',
                 'mo_ta'=>'Tour Đà Lạt 2N1D ngày "Siêu KM" - Trọn gói chỉ 250K- Đã bao gồm ăn trưa - Tặng thêm Voucher 1 Triệu đồng- Đăng ký ngay LAURA TRAVLE',
                 'lich_trinh'=>'2 ngày 1 đêm',
                 'khoi_hanh'=>'Đà Nẵng',
                 'gia_tour'=> 2500000,
                 'tinh_trang'=>1,
             ],
             [
                 'ten_tour'=>'3N2D SaPa',
                 'slug_tour'=>'2N1D_sapa',
                 'hinh_anh'=>'https://www.arttravel.com.vn/upload/sanpham/sapa-cat-cat-ham-rong-fansipan-2n3d-oto-6327.jpg',
                 'mo_ta'=>'Nghe nói ở miền Trung có Sapa đã nổi danh là thành phố mộng mơ và còn là thiên đường của ngàn hoa đua nở. Thì hóa ra ở miền Bắc cũng lại có Sapa được mệnh danh là thành phố sương mù. Không biết thực hư ra sao nên phải tự mình tìm hiểu xem rốt cuộc du lịch Sapa sẽ có những gì?',
                 'lich_trinh'=>'3 ngày 2 đêm',
                 'khoi_hanh'=>'Đà Nẵng',
                 'gia_tour'=> 2500000,
                 'tinh_trang'=>1,
             ],
             [
                 'ten_tour'=>'2N1D Hạ Long',
                 'slug_tour'=>'2N1D_ha_long',
                 'hinh_anh'=>'https://statics.vinpearl.com/things-to-do-in-ha-long-bay-thumb_1653729139.jpg',
                 'mo_ta'=>'Tour Hạ Long 2N1D ngày "Siêu KM" - Trọn gói chỉ 250K- Đã bao gồm ăn trưa - Tặng thêm Voucher 1 Triệu đồng- Đăng ký ngay LAURA TRAVLE',
                 'lich_trinh'=>'2 ngày 1 đêm',
                 'khoi_hanh'=>'Đà Nẵng',
                 'gia_tour'=> 2500000,
                 'tinh_trang'=>1,
             ],
             [
                 'ten_tour'=>'2N1D Nha Trang',
                 'slug_tour'=>'2N1D_nha_trang',
                 'hinh_anh'=>'https://i.pinimg.com/236x/54/15/89/5415890289eb3accbfe0469620a0dacc.jpg',
                 'mo_ta'=>'Tour Nha Trang 2N1D ngày "Siêu KM" - Trọn gói chỉ 250K- Đã bao gồm ăn trưa - Tặng thêm Voucher 1 Triệu đồng- Đăng ký ngay LAURA TRAVLE',
                 'lich_trinh'=>'2 ngày 1 đêm',
                 'khoi_hanh'=>'Đà Nẵng',
                 'gia_tour'=> 2500000,
                 'tinh_trang'=>1,
             ],
             [
                 'ten_tour'=>'2N1D Đà Nẵng',
                 'slug_tour'=>'2N1D_da_nang',
                 'hinh_anh'=>'https://vietsensetravel.com/view/at_tong-hop-cac-tour-du-lich-da-nang-hap-dan_58e99afe10c4c5479a1c5d1ba68b9b97.jpg',
                 'mo_ta'=>'Tour Đà Nẵng 2N1D ngày "Siêu KM" - Trọn gói chỉ 250K- Đã bao gồm ăn trưa - Tặng thêm Voucher 1 Triệu đồng- Đăng ký ngay LAURA TRAVLE',
                 'lich_trinh'=>'2 ngày 1 đêm',
                 'khoi_hanh'=>'Đà Nẵng',
                 'gia_tour'=> 2500000,
                 'tinh_trang'=>1,
             ],
             [
                 'ten_tour'=>'2N1D Măng Đen',
                 'slug_tour'=>'2N1D_mang_den',
                 'hinh_anh'=>'https://huesmiletravel.com.vn/wp-content/uploads/203/10/kinh-nghiem-du-lich-Mang-Den-2024-1024x576.png',
                 'mo_ta'=>'Tour Măng Đen 2N1D ngày "Siêu KM" - Trọn gói chỉ 250K- Đã bao gồm ăn trưa - Tặng thêm Voucher 1 Triệu đồng- Đăng ký ngay LAURA TRAVLE',
                 'lich_trinh'=>'2 ngày 1 đêm',
                 'khoi_hanh'=>'Đà Nẵng',
                 'gia_tour'=> 2500000,
                 'tinh_trang'=>1,
             ],
             [
                 'ten_tour'=>'2N1D Huế ',
                 'slug_tour'=>'2N1D_hue',
                 'hinh_anh'=>'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSA1SS05byUhawEnpq9XrQJi_fjLntZ6EhqbA&s',
                 'mo_ta'=>'Tour Huế  2N1D ngày "Siêu KM" - Trọn gói chỉ 250K- Đã bao gồm ăn trưa - Tặng thêm Voucher 1 Triệu đồng- Đăng ký ngay LAURA TRAVLE',
                 'lich_trinh'=>'2 ngày 1 đêm',
                 'khoi_hanh'=>'Đà Nẵng',
                 'gia_tour'=> 2500000,
                 'tinh_trang'=>1,
             ],
             [
                 'ten_tour'=>'2N1D Thái Lan',
                 'slug_tour'=>'2N1D_thai_lan',
                 'hinh_anh'=>'https://i.pinimg.com/736x/94/14/44/9414444b0320a904f560698753e9540.jpg',
                 'mo_ta'=>'Tour Thái Lan 2N1D ngày "Siêu KM" - Trọn gói chỉ 250K- Đã bao gồm ăn trưa - Tặng thêm Voucher 1 Triệu đồng- Đăng ký ngay Chùm tour Thái Lan',
                 'lich_trinh'=>'2 ngày 1 đêm',
                 'khoi_hanh'=>'Đà Nẵng',
                 'gia_tour'=> 2500000,
                 'tinh_trang'=>1,
             ],
             [
                 'ten_tour'=>'2N1D Khám phá hang động Sơn Doong',
                 'slug_tour'=>'2N1D_kham_pha_hang_dong_son_doong',
                 'hinh_anh'=>'https://i.pinimg.com/36x/62/b0/4a/62b04a8199678246db33eed9e1de6f91.jpg',
                 'mo_ta'=>'Tour Đà Lạt 2N1D ngày "Siêu KM" - Trọn gói chỉ 250K- Đã bao gồm ăn trưa - Tặng thêm Voucher 1 Triệu đồng- Đăng ký ngay LAURA TRAVLE',
                 'lich_trinh'=>'2 ngày 1 đêm',
                 'khoi_hanh'=>'Đà Nẵng',
                 'gia_tour'=> 2500000,
                 'tinh_trang'=>1,
             ],
             [
                 'ten_tour'=>'2N1D Hội An',
                 'slug_tour'=>'2N1D_hoi_an',
                 'hinh_anh'=>'https://i.pinimg.com/36x/ba/d8/cd/bad8cd0580dcefd43b0e247009938335.jpg',
                 'mo_ta'=>'Tour Hội An 2N1D ngày "Siêu KM" - Trọn gói chỉ 250K- Đã bao gồm ăn trưa - Tặng thêm Voucher 1 Triệu đồng- Đăng ký ngay LAURA TRAVLE',
                 'lich_trinh'=>'2 ngày 1 đêm',
                 'khoi_hanh'=>'Đà Nẵng',
                 'gia_tour'=> 2500000,
                 'tinh_trang'=>1,
             ],
             ['ten_tour' => '3N2D SaPa', 'slug_tour' => '3N2D_sapa', 'hinh_anh' => 'https://www.arttravel.com.vn/upload/sanpham/sapa-cat-cat-ham-rong-fansipan-2n3d-oto-6327.jpg', 'mo_ta' => 'Sapa được mệnh danh là thành phố sương mù với nhiều cảnh đẹp và món ngon.', 'lich_trinh' => '3 ngày 2 đêm', 'khoi_hanh' => 'Hà Nội', 'gia_tour' =>  2500000, 'tinh_trang' => 1],
             ['ten_tour' => '2N1D Hạ Long', 'slug_tour' => '2N1D_ha_long', 'hinh_anh' => 'https://i.pinimg.com/236x/e8/93/97/e893974052a16303906b1d64d07920c8.jpg', 'mo_ta' => 'Khám phá vịnh Hạ Long - kỳ quan thiên nhiên thế giới.', 'lich_trinh' => '2 ngày 1 đêm', 'khoi_hanh' => 'Hà Nội', 'gia_tour' =>  2500000, 'tinh_trang' => 1],
             ['ten_tour' => '4N3D Đà Lạt', 'slug_tour' => '4N3D_da_lat', 'hinh_anh' => 'https://i.pinimg.com/736x/b3/ba/e4/b3bae4f18bd01e9d80df049017791854.jpg', 'mo_ta' => 'Đà Lạt mộng mơ, thiên đường của ngàn hoa đua nở.', 'lich_trinh' => '4 ngày 3 đêm', 'khoi_hanh' => 'TP.HCM', 'gia_tour' =>  2500000, 'tinh_trang' => 1],
             ['ten_tour' => '5N4D Phú Quốc', 'slug_tour' => '5N4D_phu_quoc', 'hinh_anh' => 'https://i.pinimg.com/736x/68/77/c3/6877c3a4ea33582e2ad31e184015c87d.jpg', 'mo_ta' => 'Khám phá biển xanh Phú Quốc - đảo ngọc Việt Nam.', 'lich_trinh' => '5 ngày 4 đêm', 'khoi_hanh' => 'Cần Thơ', 'gia_tour' =>  2500000, 'tinh_trang' => 1],
             ['ten_tour' => '3N2D Hội An', 'slug_tour' => '3N2D_hoi_an', 'hinh_anh' => 'https://i.pinimg.com/236x/ba/d8/cd/bad8cd0580dcefd43b0e247009938335.jpg', 'mo_ta' => 'Thành phố cổ Hội An với những con phố đèn lồng tuyệt đẹp.', 'lich_trinh' => '3 ngày 2 đêm', 'khoi_hanh' => 'Đà Nẵng', 'gia_tour' =>  2500000, 'tinh_trang' => 1],
             ['ten_tour' => '4N3D Nha Trang', 'slug_tour' => '4N3D_nha_trang', 'hinh_anh' => 'https://i.pinimg.com/236x/96/86/34/968634d58d2edb2805177df9a685014f.jpg', 'mo_ta' => 'Khám phá bãi biển đẹp và các điểm lặn ngắm san hô ở Nha Trang.', 'lich_trinh' => '4 ngày 3 đêm', 'khoi_hanh' => 'TP.HCM', 'gia_tour' =>  2500000, 'tinh_trang' => 1],
             ['ten_tour' => '2N1D Vũng Tàu', 'slug_tour' => '2N1D_vung_tau', 'hinh_anh' => 'https://i.pinimg.com/236x/44/5e/30/445e306f9477c2ee8a123aa0d11ae8b3.jpg', 'mo_ta' => 'Vũng Tàu với những bãi biển đẹp và ẩm thực phong phú.', 'lich_trinh' => '2 ngày 1 đêm', 'khoi_hanh' => 'TP.HCM', 'gia_tour' =>  2500000, 'tinh_trang' => 1],
             ['ten_tour' => '3N2D Huế', 'slug_tour' => '3N2D_hue', 'hinh_anh' => 'https://i.pinimg.com/236x/5b/97/25/5b9725fdb4e447ea04e138ba96f65cab.jpg', 'mo_ta' => 'Thành phố Huế với nét đẹp cổ kính và di sản văn hóa.', 'lich_trinh' => '3 ngày 2 đêm', 'khoi_hanh' => 'Đà Nẵng', 'gia_tour' =>  2500000, 'tinh_trang' => 1],
             ['ten_tour' => '5N4D Quy Nhơn', 'slug_tour' => '5N4D_quy_nhon', 'hinh_anh' => 'https://i.pinimg.com/236x/69/bd/38/69bd38b66dd40344b283d19f0263767a.jpg', 'mo_ta' => 'Quy Nhơn - nơi biển xanh cát trắng hòa quyện.', 'lich_trinh' => '5 ngày 4 đêm', 'khoi_hanh' => 'Hà Nội', 'gia_tour' =>  2500000, 'tinh_trang' => 1],
             ['ten_tour' => '4N3D Mũi Né', 'slug_tour' => '4N3D_mui_ne', 'hinh_anh' => 'https://i.pinimg.com/236x/28/03/24/280324070393fe676d121d9ade7a7f65.jpg', 'mo_ta' => 'Mũi Né - nơi có những cồn cát vàng và biển trong xanh.', 'lich_trinh' => '4 ngày 3 đêm', 'khoi_hanh' => 'TP.HCM', 'gia_tour' =>  2500000, 'tinh_trang' => 1],
             ['ten_tour' => '3N2D Tam Đảo', 'slug_tour' => '3N2D_tam_dao', 'hinh_anh' => 'https://i.pinimg.com/236x/61/9f/65/619f65d4700c390f1e47ab42237ce450.jpg', 'mo_ta' => 'Tam Đảo với không khí mát mẻ và cảnh quan tuyệt đẹp.', 'lich_trinh' => '3 ngày 2 đêm', 'khoi_hanh' => 'Hà Nội', 'gia_tour' =>  2500000, 'tinh_trang' => 1],
             ['ten_tour' => '2N1D Bắc Kạn', 'slug_tour' => '2N1D_bac_kan', 'hinh_anh' => 'https://i.pinimg.com/236x/f8/6a/9e/f86a9e103bce232c845a5fe37261197d.jpg', 'mo_ta' => 'Bắc Kạn với những hồ nước trong xanh và thiên nhiên hoang sơ.', 'lich_trinh' => '2 ngày 1 đêm', 'khoi_hanh' => 'Hà Nội', 'gia_tour' =>  2500000, 'tinh_trang' => 1],
             ['ten_tour' => '4N3D Hà Giang', 'slug_tour' => '4N3D_ha_giang', 'hinh_anh' => 'https://i.pinimg.com/474x/e1/24/b1/e124b1393750f24c6356e560e59ca83c.jpg', 'mo_ta' => 'Hà Giang - điểm đến cho những ai yêu thích khám phá vùng cao.', 'lich_trinh' => '4 ngày 3 đêm', 'khoi_hanh' => 'Hà Nội', 'gia_tour' =>  2500000, 'tinh_trang' => 1],
             ['ten_tour' => '3N2D Đồng Tháp', 'slug_tour' => '3N2D_dong_thap', 'hinh_anh' => 'https://i.pinimg.com/236x/a7/96/8d/a7968d0ff73395b8e35d932cf2b33b20.jpg', 'mo_ta' => 'Đồng Tháp với những cánh đồng sen bạt ngàn.', 'lich_trinh' => '3 ngày 2 đêm', 'khoi_hanh' => 'Cần Thơ', 'gia_tour' =>  2500000, 'tinh_trang' => 1],
             ['ten_tour' => '5N4D Đà Nẵng', 'slug_tour' => '5N4D_da_nang', 'hinh_anh' => 'https://i.pinimg.com/236x/9b/c7/00/9bc700dba85a8eff85b77056867ff2fd.jpg', 'mo_ta' => 'Đà Nẵng - thành phố của những cây cầu.', 'lich_trinh' => '5 ngày 4 đêm', 'khoi_hanh' => 'Hà Nội', 'gia_tour' =>  2500000, 'tinh_trang' => 1],
             ['ten_tour' => '2N1D Hải Phòng', 'slug_tour' => '2N1D_hai_phong', 'hinh_anh' => 'https://i.pinimg.com/236x/94/a4/7b/94a47b709919194f65afc772f898030e.jpg', 'mo_ta' => 'Hải Phòng - thành phố hoa phượng đỏ.', 'lich_trinh' => '2 ngày 1 đêm', 'khoi_hanh' => 'Hà Nội', 'gia_tour' =>  2500000, 'tinh_trang' => 1],
             ['ten_tour' => '4N3D Hà Nội', 'slug_tour' => '4N3D_ha_noi', 'hinh_anh' => 'https://i.pinimg.com/236x/71/a4/94/71a494f320541f38f332e3cf98796fcc.jpg', 'mo_ta' => 'Khám phá thủ đô Hà Nội với những di tích lịch sử và ẩm thực phong phú.', 'lich_trinh' => '4 ngày 3 đêm', 'khoi_hanh' => 'TP.HCM', 'gia_tour' =>  2500000, 'tinh_trang' => 1],
             ['ten_tour' => '3N2D Cần Thơ', 'slug_tour' => '3N2D_can_tho', 'hinh_anh' => 'https://i.pinimg.com/236x/4d/a2/8f/4da28f462a980325db0b2031cc7ff64b.jpg', 'mo_ta' => 'Cần Thơ - thủ phủ miền Tây với những chợ nổi nổi tiếng.', 'lich_trinh' => '3 ngày 2 đêm', 'khoi_hanh' => 'TP.HCM', 'gia_tour' =>  2500000, 'tinh_trang' => 1],
             // Châu Á
             ['ten_tour' => '4N3D Tokyo', 'slug_tour' => '4N3D_tokyo', 'hinh_anh' => 'https://i.pinimg.com/236x/2b/41/45/2b4145328a4b15d08d263a256d410783.jpg', 'mo_ta' => 'Khám phá Tokyo - thủ đô hiện đại và truyền thống của Nhật Bản.', 'lich_trinh' => '4 ngày 3 đêm', 'khoi_hanh' => 'Hà Nội', 'gia_tour' =>  2500000, 'tinh_trang' => 1],
             ['ten_tour' => '5N4D Seoul', 'slug_tour' => '5N4D_seoul', 'hinh_anh' => 'https://i.pinimg.com/474x/9f/83/13/9f8313e2a6c9abc2f32399553ce73abc.jpg', 'mo_ta' => 'Seoul - thành phố hiện đại với văn hóa K-pop độc đáo.', 'lich_trinh' => '5 ngày 4 đêm', 'khoi_hanh' => 'TP.HCM', 'gia_tour' =>  2500000, 'tinh_trang' => 1],
             ['ten_tour' => '3N2D Bangkok', 'slug_tour' => '3N2D_bangkok', 'hinh_anh' => 'https://i.pinimg.com/236x/15/25/02/152502b64f520bdca0f57deaa9273f98.jpg', 'mo_ta' => 'Bangkok - thành phố sôi động với ẩm thực phong phú.', 'lich_trinh' => '3 ngày 2 đêm', 'khoi_hanh' => 'Hà Nội', 'gia_tour' =>  2500000, 'tinh_trang' => 1],
             ['ten_tour' => '4N3D Bali', 'slug_tour' => '4N3D_bali', 'hinh_anh' => 'https://i.pinimg.com/474x/1a/01/dd/1a01dd698c41dc6a882fdaf6fb292ace.jpg', 'mo_ta' => 'Bali - thiên đường nhiệt đới với biển xanh và đền cổ.', 'lich_trinh' => '4 ngày 3 đêm', 'khoi_hanh' => 'TP.HCM', 'gia_tour' =>  2500000, 'tinh_trang' => 1],
             ['ten_tour' => '3N2D Singapore', 'slug_tour' => '3N2D_singapore', 'hinh_anh' => 'https://i.pinimg.com/236x/8e/08/42/8e0842284dd4fc3888591ebb3d1bdb5d.jpg', 'mo_ta' => 'Singapore - thành phố xanh sạch và văn minh.', 'lich_trinh' => '3 ngày 2 đêm', 'khoi_hanh' => 'Hà Nội', 'gia_tour' =>  2500000, 'tinh_trang' => 1],
             ['ten_tour' => '4N3D Hong Kong', 'slug_tour' => '4N3D_hong_kong', 'hinh_anh' => 'https://i.pinimg.com/236x/12/36/51/123651178582dfe91bcbeb6a4ff922b5.jpg', 'mo_ta' => 'Khám phá thành phố không ngủ Hong Kong.', 'lich_trinh' => '4 ngày 3 đêm', 'khoi_hanh' => 'TP.HCM', 'gia_tour' =>  2500000, 'tinh_trang' => 1],
             ['ten_tour' => '3N2D Kuala Lumpur', 'slug_tour' => '3N2D_kuala_lumpur', 'hinh_anh' => 'https://i.pinimg.com/236x/2e/1a/93/2e1a93a0250c4a768b82e708b53e7364.jpg', 'mo_ta' => 'Thành phố hiện đại Kuala Lumpur, nơi giao thoa văn hóa.', 'lich_trinh' => '3 ngày 2 đêm', 'khoi_hanh' => 'Hà Nội', 'gia_tour' =>  2500000, 'tinh_trang' => 1],
             ['ten_tour' => '5N4D Maldives', 'slug_tour' => '5N4D_maldives', 'hinh_anh' => 'https://i.pinimg.com/474x/b1/7f/cc/b17fccab5a3de90f7a5bcc9a22c33aed.jpg', 'mo_ta' => 'Thiên đường nghỉ dưỡng Maldives với biển xanh cát trắng.', 'lich_trinh' => '5 ngày 4 đêm', 'khoi_hanh' => 'TP.HCM', 'gia_tour' =>  2500000, 'tinh_trang' => 1],
             ['ten_tour' => '4N3D Đài Bắc', 'slug_tour' => '4N3D_taipei', 'hinh_anh' => 'https://i.pinimg.com/236x/3f/c1/94/3fc194146056ed66eefac16b3755c73e.jpg', 'mo_ta' => 'Thành phố hiện đại và truyền thống Đài Bắc.', 'lich_trinh' => '4 ngày 3 đêm', 'khoi_hanh' => 'Hà Nội', 'gia_tour' =>  2500000, 'tinh_trang' => 1],
             ['ten_tour' => '3N2D Phnom Penh', 'slug_tour' => '3N2D_phnom_penh', 'hinh_anh' => 'https://i.pinimg.com/236x/f7/e5/f7/f7e5f790913aaad233891739740df030.jpg', 'mo_ta' => 'Khám phá thủ đô Phnom Penh với nhiều di tích lịch sử.', 'lich_trinh' => '3 ngày 2 đêm', 'khoi_hanh' => 'TP.HCM', 'gia_tour' =>  2500000, 'tinh_trang' => 1],
             // Châu Âu
             ['ten_tour' => '5N4D Paris', 'slug_tour' => '5N4D_paris', 'hinh_anh' => 'https://i.pinimg.com/236x/fa/95/98/fa95986f2c408098531ca7cc78aee3a4.jpg', 'mo_ta' => 'Paris - thành phố của tình yêu và nghệ thuật.', 'lich_trinh' => '5 ngày 4 đêm', 'khoi_hanh' => 'TP.HCM', 'gia_tour' =>  2500000, 'tinh_trang' => 1],
             ['ten_tour' => '4N3D Rome', 'slug_tour' => '4N3D_rome', 'hinh_anh' => 'https://i.pinimg.com/236x/13/55/f2/1355f247821d4e77168ed6bd829a6dce.jpg', 'mo_ta' => 'Rome - nơi hội tụ của lịch sử và văn hóa.', 'lich_trinh' => '4 ngày 3 đêm', 'khoi_hanh' => 'Hà Nội', 'gia_tour' =>  2500000, 'tinh_trang' => 1],
             ['ten_tour' => '5N4D London', 'slug_tour' => '5N4D_london', 'hinh_anh' => 'https://i.pinimg.com/236x/fe/b7/3a/feb73a33d7b684d892a0d3f55822a9e3.jpg', 'mo_ta' => 'London - thủ đô của Vương quốc Anh với kiến trúc độc đáo.', 'lich_trinh' => '5 ngày 4 đêm', 'khoi_hanh' => 'Hà Nội', 'gia_tour' =>  2500000, 'tinh_trang' => 1],
             ['ten_tour' => '4N3D Barcelona', 'slug_tour' => '4N3D_barcelona', 'hinh_anh' => 'https://i.pinimg.com/236x/78/8e/c0/788ec0907b68dfe29cda89d019684b72.jpg', 'mo_ta' => 'Barcelona - thành phố biển và nghệ thuật Gaudi.', 'lich_trinh' => '4 ngày 3 đêm', 'khoi_hanh' => 'TP.HCM', 'gia_tour' =>  2500000, 'tinh_trang' => 1],
             ['ten_tour' => '3N2D Venice', 'slug_tour' => '3N2D_venice', 'hinh_anh' => 'https://i.pinimg.com/236x/4c/cc/b9/4cccb9cb2dbca2e62d8b5c025a202d41.jpg', 'mo_ta' => 'Venice - thành phố nổi lãng mạn nhất thế giới.', 'lich_trinh' => '3 ngày 2 đêm', 'khoi_hanh' => 'Hà Nội', 'gia_tour' =>  2500000, 'tinh_trang' => 1],
             ['ten_tour' => '4N3D Athens', 'slug_tour' => '4N3D_athens', 'hinh_anh' => 'https://i.pinimg.com/236x/3d/98/b2/3d98b2849a44eadb2c31d1b2654b1c00.jpg', 'mo_ta' => 'Athens - nơi khai sinh nền văn minh Hy Lạp cổ đại.', 'lich_trinh' => '4 ngày 3 đêm', 'khoi_hanh' => 'TP.HCM', 'gia_tour' =>  2500000, 'tinh_trang' => 1],
             ['ten_tour' => '3N2D Prague', 'slug_tour' => '3N2D_prague', 'hinh_anh' => 'https://i.pinimg.com/236x/c6/63/6d/c6636dbfb0d5c13a3d978b19db83bc2f.jpg', 'mo_ta' => 'Prague - thành phố cổ kính và thơ mộng của Cộng hòa Séc.', 'lich_trinh' => '3 ngày 2 đêm', 'khoi_hanh' => 'Hà Nội', 'gia_tour' =>  2500000, 'tinh_trang' => 1],
             ['ten_tour' => '5N4D Amsterdam', 'slug_tour' => '5N4D_amsterdam', 'hinh_anh' => 'https://i.pinimg.com/236x/de/0b/b4/de0bb4e0448983ce548ad97b33438234.jpg', 'mo_ta' => 'Amsterdam - thành phố của kênh đào và hoa tulip.', 'lich_trinh' => '5 ngày 4 đêm', 'khoi_hanh' => 'TP.HCM', 'gia_tour' =>  2500000, 'tinh_trang' => 1],

             
        ]);

     }
}
