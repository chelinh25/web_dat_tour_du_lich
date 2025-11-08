<template>
    <!-- Banner giới thiệu -->
    <div class="row justify-content-center align-items-center">
        <div class="row mt-5 position-relative">
            <div class="col-lg-12">
                <div class="card">
                    <img src="https://benthanhtourist.com/uploads/images/banner/5c0e91abbecd0.jpg"
                        style="height: 200px; object-fit: cover;" class="card-img" alt="Tour banner">
                    <div class="card-img-overlay d-flex justify-content-center align-items-center">
                        <div class="text-center text-overlay">
                            <h2 class="card-title text-white font-weight-bold">
                                <b>Những lý do khiến bạn muốn đặt tour du lịch của chúng tôi</b>
                            </h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <!-- Phần thông tin liên hệ -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header text-center">
                    <h2><i class="fa-solid fa-magnifying-glass"></i> <b>Thông tin liên hệ </b></h2>
                </div>
                <div class="card-body">
                    <h3 class="company-name">CÔNG TY CỔ PHẦN DỊCH VỤ DU LỊCH LAURA_TRAVLE</h3>
                    <p><strong>Trụ sở:</strong> 11 Thăng Long , Hải Châu , Đà Nẵng</p>
                    <p><strong>Điện thoại:</strong> 1111111111</p>
                    <p><strong>Fax:</strong> 9999999999</p>
                    <p><strong>Email:</strong> <a href="mailto:LauraTravle.11@gmail.com">LauraTravle.11@gmail.com</a>
                    </p>
                    <p><strong>Tổng đài:</strong> <span class="highlight">1900 0000</span></p>
                    <p class="social">KẾT NỐI CHÚNG TÔI <span class="facebook">f</span></p>
                </div>
            </div>
        </div>
        <!-- Phần thông tin bài viêt -->
        <div class="col-lg-8">
            <!-- vì sao chọn chúng tôi -->
            <div class="card">
                <nav class="navbar warning-subtle text-white rounded-top">
                    <div class="container-fluid d-flex justify-content-between align-items-center">
                        <h3 class="m-0"><b>Vì sao bạn nên chọn chúng tôi</b></h3>
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                            data-bs-target="#visaochonchungtoi" aria-controls="visaochonchungtoi" aria-expanded="false"
                            aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                    </div>
                </nav>
                <div class="collapse" id="visaochonchungtoi">
                    <div class="bg-white rounded-bottom">
                        <div class="card-body scrollable-content">
                            <div class="text-center">
                                <h2><b>Những lý do bạn nên chọn LAURA_TRAVLE</b></h2>
                            </div>
                            <div>
                                <h4>
                                    <p>Tại Lauratravel, chúng tôi tự hào là người pạn đồng hành đáng tin cậy của hàng
                                        ngàn du khách trên hành trình khám phá thế giới. Dưới đây là những lý do khiến
                                        Lauratravel trở thành sự lựa chọn hàng đầu:</p>
                                </h4>
                            </div>
                            <div>
                                <ul class="list-unstyled">
                                    <li class="mb-2">
                                        <i class="fa-solid fa-check text-success me-2"></i>
                                        <b>Tour du lịch đa dạng và hấp dẫn: Chúng tôi cung cấp những gói tour độc đáo,
                                            được thiết kế tỉ mỉ để mang đến trải nghiệm du lịch trọn vẹn và thú vị
                                            nhất.</b>
                                    </li>
                                    <li class="mb-2">
                                        <i class="fa-solid fa-check text-success me-2"></i>
                                        <b>Chất lượng dịch vụ hàng đầu: Đội ngũ chuyên nghiệp của chúng tôi luôn sẵn
                                            sàng hỗ trợ bạn từ lúc lên kế hoạch cho đến khi hoàn thành chuyến đi.</b>
                                    </li>
                                    <li class="mb-2">
                                        <i class="fa-solid fa-check text-success me-2"></i>
                                        <b>Giá cả cạnh tranh: Lauratravel cam kết mang đến những chuyến đi tuyệt vời với
                                            mức giá hợp lý, giúp bạn tận hưởng kỳ nghỉ mà không lo lắng về ngân
                                            sách.</b>
                                    </li>
                                    <li class="mb-2">
                                        <i class="fa-solid fa-check text-success me-2"></i>
                                        <b>Đội ngũ giàu kinh nghiệm: Với nhiều năm hoạt động trong lĩnh vực du lịch,
                                            chúng tôi am hiểu nhu cầu khách hàng và luôn nỗ lực vượt mong đợi.</b>
                                    </li>
                                    <li class="mb-2">
                                        <i class="fa-solid fa-check text-success me-2"></i>
                                        <b>An toàn và tin cậy: Lauratravel đặt an toàn và sự hài lòng của bạn lên hàng
                                            đầu trong mọi hành trình.</b>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- hình ảnh về chung tôi -->
            <div class="card">
                <div>
                    <div class="mb-3">
                        <h4> <b class="text-center mb-2">{{ bai_viet.ten_bai_viet }}</b></h4>
                        <img :src="bai_viet.hinh_anh" alt=""
                            style="height: 500px; width: 1000px;">
                    </div>
                    <div class="mb-3">
                        <h3>
                            <p>Mô tả về tour</p>
                        </h3>
                        <p>{{ bai_viet.mo_ta }}</p>
                    </div>
                    <div class="mb-3">
                        <h3>
                            <p>Nội dung bài viết</p>

                        </h3>
                        <div>
                            <p>{{ bai_viet.noi_dung }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
import axios from 'axios';

export default {
    props: ['id_bai_viet', 'slug_bai_viet'],

    data() {
        return {
            id: this.$route.params.id_bai_viet,
            bai_viet: {},
        }
    },
    mounted() {
        this.layThongTinBaiViet();
    },
    methods: {
        layThongTinBaiViet() {
            axios
                .get('http://127.0.0.1:8000/api/chi-tiet-bai-viet/' + this.id)
                .then((res) => {
                    if (res.data.status) {
                        this.bai_viet = res.data.data;

                    } else {
                        var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + res.data.message + '<span>';
                        this.$toast.error(thong_bao);
                        this.$router.push('/');
                    }
                })
        },
    },
}
</script>
<style>
.card {
    border: none;
    position: relative;
    overflow: hidden;
}

.text-overlay h2 {
    font-size: 1.8rem;
    font-family: Arial, sans-serif;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.6);
}

.card-img {
    filter: brightness(0.8);
    /* Tăng độ tương phản giữa chữ và nền */
}
</style>