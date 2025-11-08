<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DanhGiaSeeding extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('danh_gias')->delete();

        DB::table('danh_gias')->truncate();

        DB::table('danh_gias')->insert([
            [
                'id_tour' => 1,
                'ho_va_ten' => 'Nguyễn Hoàng Phương',
                'email' => 'kuem271003@gmail.com',
                'so_dien_thoai' => '0982078899',
                'noi_dung' => 'Chuyến du lịch đến Đà Lạt thật tuyệt vời, mang lại những trải nghiệm khó quên. Khí hậu mát mẻ, trong lành cùng khung cảnh thơ mộng của hồ Xuân Hương và đồi thông lộng gió khiến tâm hồn thư thái. Dịch vụ khách sạn tốt, hướng dẫn viên nhiệt tình và am hiểu. Đặc biệt, ẩm thực phong phú với các món đặc sản như bánh tráng nướng, lẩu gà lá é rất đáng thử. Tuy nhiên, một số điểm du lịch hơi đông đúc vào cuối tuần. Tổng thể, đây là hành trình lý tưởng cho ai muốn tạm xa khói bụi thành phố!',
                'tinh_trang' => 1,
            ],
            [
                'id_tour' => 3,
                'ho_va_ten' => 'Nguyễn Hoàng Phương',
                'email' => 'kuem271003@gmail.com',
                'so_dien_thoai' => '0982078899',
                'noi_dung' => 'Chuyến du lịch đến Đà Lạt thật tuyệt vời, mang lại những trải nghiệm khó quên. Khí hậu mát mẻ, trong lành cùng khung cảnh thơ mộng của hồ Xuân Hương và đồi thông lộng gió khiến tâm hồn thư thái. Dịch vụ khách sạn tốt, hướng dẫn viên nhiệt tình và am hiểu. Đặc biệt, ẩm thực phong phú với các món đặc sản như bánh tráng nướng, lẩu gà lá é rất đáng thử. Tuy nhiên, một số điểm du lịch hơi đông đúc vào cuối tuần. Tổng thể, đây là hành trình lý tưởng cho ai muốn tạm xa khói bụi thành phố!',
                'tinh_trang' => 1,
            ],
            [
                'id_tour' => 4,
                'ho_va_ten' => 'Nguyễn Hoàng Phương',
                'email' => 'kuem271003@gmail.com',
                'so_dien_thoai' => '0982078899',
                'noi_dung' => 'Chuyến du lịch đến Đà Lạt thật tuyệt vời, mang lại những trải nghiệm khó quên. Khí hậu mát mẻ, trong lành cùng khung cảnh thơ mộng của hồ Xuân Hương và đồi thông lộng gió khiến tâm hồn thư thái. Dịch vụ khách sạn tốt, hướng dẫn viên nhiệt tình và am hiểu. Đặc biệt, ẩm thực phong phú với các món đặc sản như bánh tráng nướng, lẩu gà lá é rất đáng thử. Tuy nhiên, một số điểm du lịch hơi đông đúc vào cuối tuần. Tổng thể, đây là hành trình lý tưởng cho ai muốn tạm xa khói bụi thành phố!',
                'tinh_trang' => 1,
            ],
            [
                'id_tour' => 4,
                'ho_va_ten' => 'Nguyễn Hoàng Phương',
                'email' => 'kuem271003@gmail.com',
                'so_dien_thoai' => '0982078899',
                'noi_dung' => 'Chuyến du lịch đến Đà Lạt thật tuyệt vời, mang lại những trải nghiệm khó quên. Khí hậu mát mẻ, trong lành cùng khung cảnh thơ mộng của hồ Xuân Hương và đồi thông lộng gió khiến tâm hồn thư thái. Dịch vụ khách sạn tốt, hướng dẫn viên nhiệt tình và am hiểu. Đặc biệt, ẩm thực phong phú với các món đặc sản như bánh tráng nướng, lẩu gà lá é rất đáng thử. Tuy nhiên, một số điểm du lịch hơi đông đúc vào cuối tuần. Tổng thể, đây là hành trình lý tưởng cho ai muốn tạm xa khói bụi thành phố!',
                'tinh_trang' => 1,
            ],
            [
                'id_tour' => 4,
                'ho_va_ten' => 'Nguyễn Thu Hằng',
                'email' => 'nguyenthuhang23@gmail.com',
                'so_dien_thoai' => '0978765432',
                'noi_dung' => 'Chuyến đi đến Mộc Châu thật đáng nhớ! Cao nguyên bát ngát với những đồi chè xanh mướt và những vườn mận trĩu quả tạo nên khung cảnh thơ mộng. Không khí mát lành và yên bình, rất phù hợp để thư giãn. Tôi đặc biệt ấn tượng với hoa cải trắng nở rộ, trải dài như tấm thảm thiên nhiên tuyệt đẹp',
                'tinh_trang' => 1,
            ],
            [
                'id_tour' => 4,
                'ho_va_ten' => 'Nguyễn Hải Nam',
                'email' => 'nguyenhainam45@gmail.com',
                'so_dien_thoai' => '0933778899',
                'noi_dung' => 'Chuyến đi đến Phú Quốc thật tuyệt vời! Những bãi biển cát trắng mịn màng và làn nước biển trong xanh khiến tôi rất ấn tượng. Đặc biệt, hòn Thơm và chợ đêm Dương Đông mang lại những trải nghiệm thú vị.',
                'tinh_trang' => 1,
            ],
            [
                'id_tour' => 4,
                'ho_va_ten' => 'Lương Thành Đạt',
                'email' => 'luongthanhdat56@gmail.com',
                'so_dien_thoai' => '0986112233',
                'noi_dung' => 'Chuyến đi đến Cao nguyên đá Đồng Văn thật tuyệt vời! Cảnh quan núi đá hùng vĩ cùng những con đường quanh co mang đến cảm giác phiêu lưu độc đáo. Chợ phiên Đồng Văn rất thú vị với các sản phẩm đặc trưng của người dân bản địa.',
                'tinh_trang' => 1,
            ],
            [
                'id_tour' => 4,
                'ho_va_ten' => 'Bùi Thế Lực',
                'email' => 'theluc2003dn@gmail.com',
                'so_dien_thoai' => '0799511218',
                'noi_dung' => 'Chuyến đi vịnh Hạ Long thật sự tuyệt vời! Khung cảnh thiên nhiên kỳ vĩ với hàng ngàn hòn đảo lớn nhỏ giữa làn nước xanh biếc đã làm tôi không thể rời mắt. Tham quan hang Sửng Sốt và chèo thuyền kayak trên vịnh là những trải nghiệm rất đáng nhớ. Đây là một trong những di sản thiên nhiên tuyệt đẹp mà bất cứ ai cũng nên ghé thăm một lần trong đời!',
                'tinh_trang' => 1,
            ],
            [
                'id_tour' => 4,
                'ho_va_ten' => 'Vũ Hồng Nhung',
                'email' => 'vuhongnhung90@gmail.com',
                'so_dien_thoai' => '0966223344',
                'noi_dung' => 'Chuyến đi Cần Thơ là một trải nghiệm đáng nhớ! Tôi đặc biệt thích thú khi được tham quan chợ nổi Cái Răng, nơi mang đậm nét văn hóa miền Tây sông nước. Cảnh sắc thiên nhiên thanh bình, con người hiếu khách, cùng những món ăn đặc sản như bánh xèo, lẩu mắm thực sự hấp dẫn. Đây là một điểm đến không thể bỏ qua nếu bạn muốn cảm nhận hương vị miền Tây!',
                'tinh_trang' => 1,
            ],
            [
                'id_tour' => 10,
                'ho_va_ten' => 'Phạm Quốc Bảo',
                'email' => 'phamquocbao.hue@gmail.com',
                'so_dien_thoai' => '0909334455',
                'noi_dung' => 'Huế là một điểm đến tuyệt vời với những giá trị lịch sử và văn hóa độc đáo. Đại Nội và các lăng tẩm của các vị vua triều Nguyễn khiến tôi ấn tượng sâu sắc bởi kiến trúc cổ kính và tinh tế. Bên cạnh đó, dòng sông Hương thơ mộng và chùa Thiên Mụ mang lại cảm giác yên bình và thư thái. Ẩm thực Huế với bún bò, bánh bèo, và chè cung đình thực sự để lại dư vị khó quên. Đây là chuyến đi giàu trải nghiệm và đầy cảm xúc!',
                'tinh_trang' => 1,
            ],
            [
                'id_tour' => 11,
                'ho_va_ten' => 'Lê Thị Hương Giang',
                'email' => 'lethuonggiang.dn@gmail.com',
                'so_dien_thoai' => '0988776655',
                'noi_dung' => 'Chuyến đi Đà Nẵng thật tuyệt vời! Tôi đặc biệt ấn tượng với cầu Rồng vào ban đêm, khi nó thắp sáng rực rỡ và phun lửa. Bãi biển Mỹ Khê với làn nước trong xanh và cát trắng mịn cũng là một điểm đến lý tưởng để thư giãn. Ngoài ra, tham quan Bà Nà Hills và chinh phục cầu Vàng là một trải nghiệm không thể bỏ qua. Ẩm thực Đà Nẵng với các món như mì Quảng, bánh tráng cuốn thịt heo cũng rất ngon miệng. Một chuyến đi không thể quên!',
                'tinh_trang' => 1,
            ],
            [
                'id_tour' => 12,
                'ho_va_ten' => 'Nguyễn Thị Thu Hương',
                'email' => 'nguyenhthuong.sapa@gmail.com',
                'so_dien_thoai' => '0933224411',
                'noi_dung' => 'Chuyến đi Sapa thật sự tuyệt vời! Không khí trong lành và mát mẻ của vùng núi cao khiến tôi cảm thấy thư giãn tuyệt đối. Những thửa ruộng bậc thang xanh mướt và cảnh núi rừng hùng vĩ ở đây làm tôi ngỡ ngàng. Thăm bản Cát Cát, tìm hiểu văn hóa của đồng bào dân tộc Mông và thưởng thức các món ăn đặc sản như lẩu cá hồi, thắng cố là những trải nghiệm không thể bỏ qua. Đây là một hành trình đáng nhớ!',
                'tinh_trang' => 1,
            ],
            [
                'id_tour' => 13,
                'ho_va_ten' => 'Vũ Minh Tâm',
                'email' => 'vuminhtam.hoi.an@gmail.com',
                'so_dien_thoai' => '0912334455',
                'noi_dung' => 'Hội An là một điểm đến tuyệt vời với không khí cổ kính và yên bình. Tôi thích nhất là dạo bước trên những con phố cổ, ngắm những ngôi nhà cổ kính với đèn lồng rực rỡ. Chuyến tham quan chợ Hội An và thưởng thức đặc sản như cao lầu, hoành thánh là một trải nghiệm không thể quên. Ngoài ra, biển An Bàng với bãi cát trắng mịn và làn nước trong xanh là nơi lý tưởng để thư giãn. Hội An thực sự mang đến những khoảnh khắc đáng nhớ!',
                'tinh_trang' => 1,
            ],

        ]);
    }
}
