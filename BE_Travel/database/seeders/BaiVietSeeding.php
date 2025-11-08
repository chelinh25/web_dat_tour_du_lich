<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BaiVietSeeding extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('bai_viets')->delete();

        DB::table('bai_viets')->truncate();

        DB::table('bai_viets')->insert([
            [
                'ten_bai_viet' => 'Hội An Ngày Lũ',
                'slug_bai_viet' => 'hoi-an-ngay-lu',
                'hinh_anh' => 'https://nld.mediacdn.vn/291774122806476800/2023/11/15/z488178474862043864009dfde3e3b64d772e45ea2cfb3-17000173425021414298585.jpg',
                'mo_ta' => 'Nhiều bạn trẻ “chơi độc” - lựa chọn tìm tới du lịch, khám phá Hội An vào mùa mưa, khi nước thượng nguồn .',
                'noi_dung' => 'Trong tháng 10/2021, Hội An liên tiếp đón những cơn mưa kéo dài, xối xả, khiến nước sông dâng lên cao, những con đường tại phố cổ ngập trong biển nước. Đây vốn là thời điểm mà khách du lịch ít tìm tới Hội An, bởi khó lòng có thể chiêm ngưỡng cảnh sắc của phố Hội, tham gia các hoạt động trải nghiệm thường thấy tại đây. Thậm chí, nhìn hình ảnh Hội An chìm trong biển nước, những con đường đá “hóa” thành đường sông, nhiều người còn xót xa, lo lắng. Thế nhưng, một số bạn trẻ, du khách lại lựa chọn tới thăm Hội An vào thời điểm này để tìm kiếm những trải nghiệm mới lạ, sự khác biệt của cuộc sống phố Hội mùa nước lũ. Xuyên Vĩ (30 tuổi, thành phố Hồ Chí Minh) là một trong số những du khách lựa chọn chuyến đi độc đáo như vậy. Vĩ chia sẻ, anh đã có những ngày ở phố cổ Hội An mà tưởng như đang du lịch tới Venice, Ý. Vĩ cùng bạn bè được trải nghiệm việc dùng ghe, thuyền di chuyển qua những con phố nổi tiếng của Hội An, lội nước sông dâng cao đến đầu gối để mua đồ ăn, cà phê…“Tất nhiên, Hội An vẫn mang nét đặc trưng riêng có với những bức tường vàng, đèn lồng, hoa giấy, nón lá… Điều mà không nơi nào trên thế giới có được”, Vĩ chia sẻ.',
                'tinh_trang' => 1,
            ],
            [
                'ten_bai_viet' => 'Sapa Mùa Tuyết Trắng',
                'slug_bai_viet' => 'sapa-mua-tuyet-trang',
                'hinh_anh' => 'https://i.pinimg.com/236x/74/8b/f2/748bf256adc56661940730e09cedb911.jpg',
                'mo_ta' => 'Thời điểm cuối năm, Sapa biến thành một thiên đường tuyết trắng, thu hút hàng nghìn du khách đến trải nghiệm.',
                'noi_dung' => 'Sapa, vào những ngày đông giá rét, là điểm đến mơ ước của những tín đồ yêu thích cái lạnh. Tuyết trắng phủ kín trên các mái nhà, cây cỏ, tạo nên khung cảnh như cổ tích. Du khách có thể tham gia các hoạt động thú vị như săn tuyết trên đỉnh Fansipan, khám phá bản làng trong tuyết hoặc thưởng thức các món ăn nóng hổi như lẩu cá hồi, thịt nướng. Đây thực sự là một mùa đông không thể quên ở vùng Tây Bắc này.',
                'tinh_trang' => 1,
            ],
            [
                'ten_bai_viet' => 'Mùa Hoa Cải Trắng Mộc Châu',
                'slug_bai_viet' => 'mua-hoa-cai-trang-moc-chau',
                'hinh_anh' => 'https://i.pinimg.com/236x/38/80/b2/3880b20235c1d61838d50b9951765796.jpg',
                'mo_ta' => 'Cả cao nguyên Mộc Châu như khoác lên mình chiếc áo trắng tinh khôi khi hoa cải nở rộ vào cuối năm.',
                'noi_dung' => 'Tháng 11 đến tháng 12 hàng năm, Mộc Châu đón mùa hoa cải trắng nở rộ, phủ kín khắp thung lũng, sườn đồi. Du khách không chỉ được chiêm ngưỡng khung cảnh thơ mộng mà còn có cơ hội chụp ảnh kỷ niệm giữa "biển hoa" tuyệt đẹp này. Điểm đến lý tưởng là bản Áng, thác Dải Yếm hay đồi chè trái tim. Ngoài ra, bạn còn có thể thưởng thức các món đặc sản như bê chao, cá suối nướng, cải mèo. Mộc Châu mùa hoa cải là hành trình hòa mình vào thiên nhiên hoang sơ và bình yên.',
                'tinh_trang' => 1,
            ],
            [
                'ten_bai_viet' => 'Phú Quốc – Thiên Đường Biển Cả',
                'slug_bai_viet' => 'phu-quoc-thien-duong-bien-ca',
                'hinh_anh' => 'https://i.pinimg.com/736x/12/3d/44/123d44bf51f834f35cbeef48beaf3f4a.jpg',
                'mo_ta' => 'Phú Quốc nổi tiếng với những bãi biển xanh ngắt, cát trắng mịn và không khí trong lành, là điểm đến lý tưởng quanh năm.',
                'noi_dung' => 'Phú Quốc, hòn đảo ngọc của Việt Nam, chào đón du khách với những bãi biển đẹp như tranh vẽ. Bạn có thể dạo bước trên bãi Sao, ngắm hoàng hôn tại Dinh Cậu, hoặc tham gia lặn ngắm san hô tại quần đảo An Thới. Hành trình còn hấp dẫn hơn với những món đặc sản như gỏi cá trích, nhum nướng và nước mắm truyền thống nổi tiếng. Nếu bạn yêu thích sự thư giãn và vẻ đẹp hoang sơ, Phú Quốc chắc chắn sẽ là nơi không thể bỏ qua.',
                'tinh_trang' => 1,
            ],
            [
                'ten_bai_viet' => 'Cao Nguyên Đá Đồng Văn',
                'slug_bai_viet' => 'cao-nguyen-da-dong-van',
                'hinh_anh' => 'https://i.pinimg.com/736x/a3/ff/a0/a3ffa0eb89ba842f5749dc432b257f6a.jpg',
                'mo_ta' => 'Cao nguyên đá Đồng Văn - kỳ quan thiên nhiên tại Hà Giang, thu hút du khách bởi vẻ đẹp hùng vĩ và hoang sơ.',
                'noi_dung' => 'Cao nguyên đá Đồng Văn là địa danh đặc biệt với những ngọn núi đá chập chùng và các cung đường đèo uốn lượn. Tới đây, bạn sẽ được trải nghiệm không khí trong lành, ngắm nhìn dòng sông Nho Quế xanh biếc từ đỉnh đèo Mã Pí Lèng, hay ghé thăm phố cổ Đồng Văn. Ngoài ra, đừng quên khám phá chợ phiên vùng cao và thưởng thức các món ăn đặc sản như thắng cố, bánh tam giác mạch. Cao nguyên đá là nơi lý tưởng cho những ai yêu thích khám phá và phiêu lưu.',
                'tinh_trang' => 1,
            ],
            [
                'ten_bai_viet' => 'Khám Phá Vịnh Hạ Long',
                'slug_bai_viet' => 'kham-pha-vinh-ha-long',
                'hinh_anh' => 'https://i.pinimg.com/236x/ba/c8/78/bac878435e8fa1b6975d76d667c194cb.jpg',
                'mo_ta' => 'Vịnh Hạ Long - di sản thiên nhiên thế giới, nổi bật với hàng ngàn hòn đảo đá vôi kỳ vĩ giữa làn nước xanh ngọc.',
                'noi_dung' => 'Hành trình khám phá Vịnh Hạ Long là một trải nghiệm đáng nhớ. Du khách có thể tham gia du thuyền trên vịnh, thăm hang Sửng Sốt, động Thiên Cung, hoặc chèo kayak giữa các hòn đảo nhỏ. Buổi tối, ánh đèn từ các du thuyền tạo nên khung cảnh lung linh trên mặt nước. Đừng quên thưởng thức hải sản tươi sống tại đây, từ tôm, cua, mực đến các món hấp dẫn như chả mực Hạ Long. Vịnh Hạ Long là nơi bạn vừa tìm thấy sự thư giãn, vừa được đắm mình trong kỳ quan thiên nhiên tuyệt đẹp.',
                'tinh_trang' => 1,
            ],
            [
                'ten_bai_viet' => 'Cần Thơ – Miền Tây Sông Nước',
                'slug_bai_viet' => 'can-tho-mien-tay-song-nuoc',
                'hinh_anh' => 'https://i.pinimg.com/236x/e7/29/33/e72933c3d88029f1d37b75a47c2bc4f2.jpg',
                'mo_ta' => 'Cần Thơ hấp dẫn du khách với chợ nổi Cái Răng, miệt vườn trái cây và sự hiếu khách của người dân miền Tây.',
                'noi_dung' => 'Du lịch Cần Thơ, bạn không thể bỏ qua chợ nổi Cái Răng – nơi buôn bán nhộn nhịp trên sông với vô số đặc sản độc đáo. Sau đó, hãy ghé thăm các miệt vườn trái cây như Mỹ Khánh, Cồn Ấu để thưởng thức trái cây tươi ngon. Đi thuyền trên những con rạch nhỏ, bạn sẽ cảm nhận được cuộc sống bình dị và êm đềm của người miền Tây. Ngoài ra, các món ăn như lẩu mắm, bánh xèo hay cá lóc nướng trui chắc chắn sẽ làm hài lòng bất kỳ thực khách nào.',
                'tinh_trang' => 1,
            ],
            [
                'ten_bai_viet' => 'Huế – Thành Phố Cổ Kính',
                'slug_bai_viet' => 'hue-thanh-pho-co-kinh',
                'hinh_anh' => 'https://i.pinimg.com/236x/65/11/b6/6511b6fa1993efc421d9dfd108ca2a9c.jpg',
                'mo_ta' => 'Huế - vùng đất cố đô với những di tích lịch sử, lăng tẩm và ẩm thực cung đình đầy hấp dẫn.',
                'noi_dung' => 'Huế, cố đô của Việt Nam, là nơi lưu giữ nhiều di tích lịch sử như Đại Nội, lăng Khải Định, chùa Thiên Mụ. Dòng sông Hương thơ mộng chảy qua thành phố tạo nên khung cảnh trữ tình, yên bình. Du khách có thể khám phá văn hóa cung đình qua các món ăn đặc trưng như bánh bèo, bún bò Huế hay chè cung đình. Đặc biệt, không khí hoài cổ và con người thân thiện khiến Huế trở thành điểm đến lý tưởng cho những ai yêu thích sự yên bình và sâu lắng.',
                'tinh_trang' => 1,
            ],
            [
                'ten_bai_viet' => 'Đà Nẵng – Thành Phố Của Những Cây Cầu',
                'slug_bai_viet' => 'da-nang-thanh-pho-cua-nhung-cay-cau',
                'hinh_anh' => 'https://i.pinimg.com/236x/86/3a/13/863a1323234faabf06f697fe2139086d.jpg',
                'mo_ta' => 'Đà Nẵng, thành phố đáng sống, nổi bật với những cây cầu độc đáo, bãi biển quyến rũ và các điểm tham quan hiện đại.',
                'noi_dung' => 'Đà Nẵng chào đón du khách với những cây cầu nổi tiếng như cầu Rồng, cầu Vàng trên Bà Nà Hills, hay cầu Tình Yêu. Thành phố còn hấp dẫn bởi các bãi biển đẹp như Mỹ Khê, Non Nước. Buổi tối, bạn có thể khám phá ẩm thực đường phố với các món ăn như mì Quảng, bánh tráng cuốn thịt heo. Ngoài ra, công viên suối khoáng nóng Núi Thần Tài và chùa Linh Ứng cũng là những điểm đến không thể bỏ qua. Đà Nẵng là nơi kết hợp hoàn hảo giữa thiên nhiên và hiện đại.',
                'tinh_trang' => 1,
            ],

        ]);
    }
}
