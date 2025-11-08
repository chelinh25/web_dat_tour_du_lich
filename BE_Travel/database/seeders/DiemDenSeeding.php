<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DiemDenSeeding extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('diem_dens')->delete();

        DB::table('diem_dens')->truncate();

        DB::table('diem_dens')->insert([
            [
                'ten_diem_den'=> 'Chùa Ve Chai',
                'ten_thanh_pho' => 'Đà Lạt',
                'dia_chi_cu_the' => '32 Bình Minh, Lâm Đồng, Đà Lạt',
                'hinh_anh' => 'https://mia.vn/media/uploads/blog-du-lich/chua-linh-phuoc-chua-ve-chai-kham-pha-ngoi-chua-co-11-cai-nhat-va-kien-truc-dac-sac-o-da-lat-1634571321.jpg',
                'mo_ta' =>'Chùa Linh Phước - Chùa Ve Chai nằm ở ngoại ô, cách trung tâm thành phố Đà Lạt khoảng độ 20km, ngay trên Quốc lộ 1A thuộc địa bàn Trại Mát. Địa chỉ chính xác để du khách dễ dàng tới nơi là số 120, đường Tự Phước, Trại Mát, phường 11, Đà Lạt, Lâm Đồng. Địa điểm này không ít lần gây “bão”, “làm mưa làm gió” trên các trang mạng xã hội như Facebook và Instagram với những tấm hình check-in nghệ thuật của các tín đồ sống ảo. Kể từ đó, Chùa Linh Phước - Chùa Ve Chai bắt đầu hấp dẫn nhiều khách thập phương từ xa ghé thăm, bất kể có phải là người theo đạo hay không.',
                'tinh_trang' =>1,
            ],
            [
                'ten_diem_den' => 'Thung Lũng Tình Yêu',
                'ten_thanh_pho' => 'Đà Lạt',
                'dia_chi_cu_the' => '7 Mai Anh Đào, Phường 8, Đà Lạt',
                'hinh_anh' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRxjp71j1pIqllT19qiGElOT9_Sa3dbYc84nA&s',
                'mo_ta' => 'Thung Lũng Tình Yêu là điểm du lịch nổi tiếng với cảnh sắc thơ mộng, nhiều cặp đôi chọn nơi đây để check-in.',
                'tinh_trang' => 1,
            ],
            [
                'ten_diem_den' => 'Dinh Bảo Đại',
                'ten_thanh_pho' => 'Đà Lạt',
                'dia_chi_cu_the' => '1 Trần Quang Diệu, Phường 10, Đà Lạt',
                'hinh_anh' => 'https://ik.imagekit.io/tvlk/blog/2023/07/dinh-bao-dai-9.jpg?tr=c-at_max',
                'mo_ta' => 'Dinh Bảo Đại là nơi ở của vua Bảo Đại khi làm việc tại Đà Lạt. Nơi đây lưu giữ nhiều kỷ vật lịch sử.',
                'tinh_trang' => 1,
            ],
            [
                'ten_diem_den' => 'Hồ Xuân Hương',
                'ten_thanh_pho' => 'Đà Lạt',
                'dia_chi_cu_the' => 'Trung tâm thành phố Đà Lạt',
                'hinh_anh' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQmygK-wk4_QEFhdxGlP8HJ4fjuADDHqSt1-w&s',
                'mo_ta' => 'Hồ Xuân Hương là trái tim của Đà Lạt, thu hút hàng triệu du khách bởi vẻ đẹp nên thơ và yên bình.',
                'tinh_trang' => 1,
            ],
            [
                'ten_diem_den' => 'Cáp Treo Đà Lạt',
                'ten_thanh_pho' => 'Đà Lạt',
                'dia_chi_cu_the' => '3 Đống Đa, Phường 3, Đà Lạt',
                'hinh_anh' => 'https://example.com/cap-treo.jpg',
                'mo_ta' => 'Cáp Treo Đà Lạt đưa du khách ngắm nhìn toàn cảnh núi đồi hùng vĩ từ trên cao.',
                'tinh_trang' => 1,
            ],
            [
                'ten_diem_den' => 'Làng Cù Lần',
                'ten_thanh_pho' => 'Đà Lạt',
                'dia_chi_cu_the' => '19 Lạc Dương, Đà Lạt',
                'hinh_anh' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRNgpGD3EMUidCiNiZoACKeD-oNrsRhh_wO7A&s',
                'mo_ta' => 'Làng Cù Lần mang đến trải nghiệm văn hóa dân tộc đặc sắc, cùng thiên nhiên hoang sơ.',
                'tinh_trang' => 1,
            ],
            [
                'ten_diem_den' => 'Hồ Tuyền Lâm',
                'ten_thanh_pho' => 'Đà Lạt',
                'dia_chi_cu_the' => 'Khu vực Tuyền Lâm, Đà Lạt',
                'hinh_anh' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ7oIbfvtmLqSK1TmhAOOUmOr-NFITJ93YBcQ&s',
                'mo_ta' => 'Hồ Tuyền Lâm là điểm đến yên bình, thích hợp cho những ai muốn hòa mình vào thiên nhiên.',
                'tinh_trang' => 1,
            ],
            [
                'ten_diem_den' => 'Đồi Mộng Mơ',
                'ten_thanh_pho' => 'Đà Lạt',
                'dia_chi_cu_the' => '5 Mai Anh Đào, Đà Lạt',
                'hinh_anh' => 'https://static.vinwonders.com/production/doi-mong-mo-da-lat-banner.jpg',
                'mo_ta' => 'Đồi Mộng Mơ với không gian xanh mát là điểm đến lý tưởng cho các gia đình và cặp đôi.',
                'tinh_trang' => 1,
            ],
            [
                'ten_diem_den' => 'Nhà Thờ Con Gà',
                'ten_thanh_pho' => 'Đà Lạt',
                'dia_chi_cu_the' => '15 Trần Phú, Đà Lạt',
                'hinh_anh' => 'https://motogo.vn/wp-content/uploads/2020/02/Nha-tho-Con-Ga-18.jpg',
                'mo_ta' => 'Nhà Thờ Con Gà nổi bật với kiến trúc Gothic, là biểu tượng không thể bỏ qua khi đến Đà Lạt.',
                'tinh_trang' => 1,
            ],
            [
                'ten_diem_den' => 'Vườn Hoa Thành Phố',
                'ten_thanh_pho' => 'Đà Lạt',
                'dia_chi_cu_the' => 'Trung tâm Đà Lạt',
                'hinh_anh' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQL0eYYvXUiC0wnQ-GPLZVP22E3CgPVfQuD8Q&s',
                'mo_ta' => 'Vườn Hoa Thành Phố tràn ngập sắc hoa, là nơi lý tưởng để thư giãn và chụp ảnh.',
                'tinh_trang' => 1,
            ],
            [
                'ten_diem_den' => 'Phố cổ Hội An',
                'ten_thanh_pho' => 'Quảng Nam',
                'dia_chi_cu_the' => 'Hội An, Quảng Nam',
                'hinh_anh' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSRhE3VfSazqB5pC82wsHGWuiJjNAfv0qtaug&s',
                'mo_ta' => 'Phố cổ Hội An là di sản thế giới với kiến trúc cổ kính, đèn lồng rực rỡ và văn hóa đặc sắc.',
                'tinh_trang' => 1,
            ],
            [
                'ten_diem_den' => 'Thác Bản Giốc',
                'ten_thanh_pho' => 'Cao Bằng',
                'dia_chi_cu_the' => 'Đàm Thủy, Trùng Khánh, Cao Bằng',
                'hinh_anh' => 'https://storage-vnportal.vnpt.vn/cbg-ubnd/5077/Tin%20t%E1%BB%A9c%20s%E1%BB%B1%20ki%E1%BB%87n/th%C3%A1c%20nh%C3%ACn%20t%E1%BB%AB%20tr%C3%AAn%20cao.JPG',
                'mo_ta' => 'Thác Bản Giốc là một trong những thác nước đẹp nhất Việt Nam, nằm giữa biên giới Việt - Trung.',
                'tinh_trang' => 1,
            ],
            [
                'ten_diem_den' => 'Sa Pa',
                'ten_thanh_pho' => 'Lào Cai',
                'dia_chi_cu_the' => 'Thị xã Sa Pa, Lào Cai',
                'hinh_anh' => 'https://booking.muongthanh.com/upload_images/images/H%60/sa-pa-thi-tran-trong-suong.jpg',
                'mo_ta' => 'Sa Pa là điểm đến lý tưởng với ruộng bậc thang, đỉnh Fansipan và nền văn hóa đặc sắc của các dân tộc thiểu số.',
                'tinh_trang' => 1,
            ],
            [
                'ten_diem_den' => 'Đảo Phú Quốc',
                'ten_thanh_pho' => 'Kiên Giang',
                'dia_chi_cu_the' => 'Phú Quốc, Kiên Giang',
                'hinh_anh' => 'https://tuyengiao.hagiang.gov.vn/upload/64711/20240401/grab76937cac_dao_o_phu_quoc_1_1632974771.jpg',
                'mo_ta' => 'Đảo Phú Quốc nổi tiếng với những bãi biển tuyệt đẹp, nước trong vắt và các khu nghỉ dưỡng cao cấp.',
                'tinh_trang' => 1,
            ],
            [
                'ten_diem_den' => 'Động Thiên Đường',
                'ten_thanh_pho' => 'Quảng Bình',
                'dia_chi_cu_the' => 'Bố Trạch, Quảng Bình',
                'hinh_anh' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRzjy1A8rZ9F4uiVQmDcNRGROEJIrDFw0tfdQ&s',
                'mo_ta' => 'Động Thiên Đường được mệnh danh là hoàng cung dưới lòng đất với vẻ đẹp tráng lệ và huyền bí.',
                'tinh_trang' => 1,
            ],
            [
                'ten_diem_den' => 'Chợ Nổi Cái Răng',
                'ten_thanh_pho' => 'Cần Thơ',
                'dia_chi_cu_the' => 'Ninh Kiều, Cần Thơ',
                'hinh_anh' => 'https://media.gody.vn/images/can-tho/cho-noi-cai-rang/10-2016/20161031072908-cho-noi-cao-rang%20(10).jpg',
                'mo_ta' => 'Chợ Nổi Cái Răng là nét đặc trưng của miền Tây sông nước, thu hút du khách với hoạt động buôn bán trên thuyền.',
                'tinh_trang' => 1,
            ],
            [
                'ten_diem_den' => 'Cố đô Huế',
                'ten_thanh_pho' => 'Huế',
                'dia_chi_cu_the' => 'Thành phố Huế, Thừa Thiên Huế',
                'hinh_anh' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT4-Z58WRYGZ06TFeGB2uKEk3bE5uEcJOiV9g&s',
                'mo_ta' => 'Cố đô Huế là trung tâm văn hóa lịch sử với nhiều di sản thế giới, bao gồm Đại Nội và các lăng tẩm vua Nguyễn.',
                'tinh_trang' => 1,
            ],
            [
                'ten_diem_den' => 'Bà Nà Hills',
                'ten_thanh_pho' => 'Đà Nẵng',
                'dia_chi_cu_the' => 'Hòa Ninh, Hòa Vang, Đà Nẵng',
                'hinh_anh' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRGq5X3IOptVSvDSHAjpBo9fMS_n8vMO50Idg&s',
                'mo_ta' => 'Bà Nà Hills là khu du lịch nổi tiếng với cây cầu Vàng, cáp treo dài kỷ lục, và khu làng Pháp.',
                'tinh_trang' => 1,
            ],
            [
                'ten_diem_den' => 'Vịnh Hạ Long',
                'ten_thanh_pho' => 'Quảng Ninh',
                'dia_chi_cu_the' => 'Bãi Cháy, Thành phố Hạ Long, Quảng Ninh',
                'hinh_anh' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRYIE7RBO7yTGRdghvOdfv0OPpMcs4vfyTDAQ&s',
                'mo_ta' => 'Vịnh Hạ Long là kỳ quan thiên nhiên thế giới, nổi tiếng với hàng nghìn đảo đá vôi kỳ vĩ trên mặt nước xanh biếc.',
                'tinh_trang' => 1,
            ],
            [
                'ten_diem_den' => 'Phong Nha - Kẻ Bàng',
                'ten_thanh_pho' => 'Quảng Bình',
                'dia_chi_cu_the' => 'Huyện Bố Trạch, Quảng Bình',
                'hinh_anh' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR_2hxrjQi7bLeyTJWiPzmZ5JmN2p3dNr0v0w&s',
                'mo_ta' => 'Phong Nha - Kẻ Bàng là di sản thiên nhiên thế giới, nổi tiếng với hệ thống hang động kỳ vĩ.',
                'tinh_trang' => 1,
            ],

        ]);
    }
}
