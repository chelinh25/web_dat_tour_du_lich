<template>
    <div class="row">
        <div class="col-lg-12">
            <!-- banner -->
            <div id="carouselExampleFade" class="carousel slide carousel-fade">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="https://designercomvn.s3.ap-southeast-1.amazonaws.com/wp-content/uploads/2017/10/26015647/dich-vu-thiet-ke-banner-du-lich-chuyen-nghiep-tai-ha-noi4.jpg"
                            class="d-block w-100" alt="Banner" style="height: 400px; object-fit: cover;">
                        <div
                            class="card-img-overlay d-flex flex-column justify-content-center align-items-center text-center">
                            <h1 class="text-dark fw-bold mb-3">THẾ GIỚI TRỌN NIỀM VUI</h1>
                            <h3>
                                <p class="text-white mb-4">Khám phá niềm vui của bạn mọi lúc, mọi nơi - từ chuyến du
                                    lịch
                                    ngẫu hứng tới những cuộc phiêu lưu khắp thế giới</p>
                            </h3>
                            <div class="input-group w-50">
                                <input type="text" class="form-control border-secondary"
                                    placeholder="Tìm kiếm điểm đến...">
                                <button class="btn btn-info text-white">Khám phá</button>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="https://designercomvn.s3.ap-southeast-1.amazonaws.com/wp-content/uploads/2017/10/26015645/dich-vu-thiet-ke-banner-du-lich-chuyen-nghiep-tai-ha-noi5.jpg"
                            style="height: 400px; width: 900px;" class="d-block w-100" alt="...">
                        <div
                            class="card-img-overlay d-flex flex-column justify-content-center align-items-center text-center">
                            <div class="input-group w-50">
                                <input type="text" class="form-control border-secondary"
                                    placeholder="Tìm kiếm điểm đến...">
                                <button class="btn btn-info text-white">Khám phá</button>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="https://vietwave.com.vn/dulichviethoan/upload/files/chung/banner_3.jpg"
                            style="height: 400px; width: 900px;" class="d-block w-100" alt="...">
                        <div
                            class="card-img-overlay d-flex flex-column justify-content-center align-items-center text-center">
                            <div class="input-group w-50">
                                <input type="text" class="form-control border-secondary"
                                    placeholder="Tìm kiếm điểm đến...">
                                <button class="btn btn-info text-white">Khám phá</button>
                            </div>
                        </div>
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleFade"
                    data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleFade"
                    data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
            <!-- thông báo chạy ngang -->
            <div class="row mt-3">
                <div class="col-lg-12">
                    <div class="alert alert-warning bg-warning alert-dismissible fade show py-2 rounded-4">
                        <marquee>
                            <div class="d-flex align-items-center mt-2">
                                <div class="font-35 "><i class="bx bx-bell"></i>
                                </div>
                                <div class="ms-3">
                                    <div class="fs-5">Bạn đã sẵn sàng để chạm đến những vùng đất mới,
                                        trải nghiệm những nền văn hóa độc đáo, và lưu giữ những khoảnh khắc đáng nhớ?
                                        Hãy để Laura Travel đồng hành cùng bạn trên mỗi hành trình!.</div>
                                </div>
                            </div>
                        </marquee>
                    </div>
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-lg-12 text-center">
                    <h2>CÁC TOUR DU LỊCH HẤP DẪN<i class="fa-brands fa-square-web-awesome-stroke text-warning"></i>
                    </h2>
                    <p>Các Tour du lịch <span class="text-warning">PRO</span> vừa được
                        LAURA TRAVLE ra mắt</p>
                </div>
                <div class="col-lg-12 mt-2">
                    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 row-cols-xxl-5 product-grid">
                        <template v-for="(value, index) in list_pro" :key="index">
                            <router-link :to="`/chi-tiet-tour/` + value.id + `-` + value.slug_tour">
                                <div class="col d-flex">
                                <div class="card rounded-4 flex-fill">
                                    <img v-bind:src="value.hinh_anh" class="card-img-top"
                                        style="border-top-left-radius: 20px; border-top-right-radius: 20px; height: 180px;"
                                        alt="...">
                                    <div class="">
                                        <div class="position-absolute top-0 end-0 m-3 product-discount"><i
                                                class="fa-brands fa-square-web-awesome-stroke text-warning fa-xl"></i>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <h6 class="card-title cursor-pointer"><a
                                                            v-bind:href="`/chi-tiet-tour  /` + value.id + `-` + value.slug_tour">
                                                            {{ value.ten_tour }}
                                                        </a></h6>
                                        <div class="d-flex align-items-center mb-3">
                                            <i class="bx bxs-star text-warning me-1 fs-5"></i>
                                            <span class="text-muted">4.5 (3K+ Đánh giá) &bull; 40K+ Đã đặt</span>
                                        </div>
                                        <div class="clearfix">
                                            <p class="mb-0 float-start"><span
                                                    class="me-2 text-decoration-line-through text-secondary">10.500.000đ</span><b
                                                    class="text-danger">{{ value.gia_tour }}</b>
                                            </p>
                                            <button class="btn btn-primary w-100 mt-3">Đặt Ngay</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </router-link>
                        </template>

                    </div>
                </div>
                <div class="col-lg-12 text-center">
                    <router-link to="/tour-pro"><button class="btn btn-lg btn-outline-secondary radius-30 px-5">Xem thêm</button></router-link>
                </div>
            </div>
            <div class="row mt-2 position-relative">
                <div class="col-lg-12">
                    <div class="card">
                        <img src="https://i.pinimg.com/736x/53/9a/83/539a83c2b8ef45dd3894d9295c49f4ba.jpg"
                            style="height: 500px;" class="card-img" alt="...">
                        <div class="card-img-overlay">
                            <div class="card-body d-flex align-items-center justify-content-between">
                                <div class="home-text">
                                    <h2 class="card-title">LAURA TRAVLE nơi cung cấp Tour xuyên lục địa</h2>
                                    <p class="card-text mb-2">Bạn đã sẵn sàng để chạm đến những vùng đất mới, trải
                                        nghiệm
                                        những nền văn hóa độc đáo,
                                        và lưu giữ những khoảnh khắc đáng nhớ? Hãy để Laura Travel đồng hành cùng bạn
                                        trên mỗi hành trình!.</p>
                                    <a href="/danh-muc-tour" class="btn btn-lg btn-danger px-5 radius-30 text-center">Xem thêm</a>
                                </div>
                            </div>
                        </div>   
                    </div>
                </div>
            </div>
            <div class="row mt-2">
                <div class="col-lg-12 text-center">
                    <h2>COMBO TOUR SIÊU CHẤT<i class="fa-solid fa-fire-flame-curved text-danger"></i>
                    </h2>
                    <p>Các COMBO Tour hấp dẫn <span class="text-danger">ƯU ĐÃI 50%</span> vừa được
                        LAURA TRAVLE ra mắt.</p>
                    <p>Nội dung chi tiết trong từng video cung cấp đầy đủ thông tin về chuyến đi , hình ảnh và các địa
                        điểm hấp dẫn đã có sẳn trong từng tour </p>
                </div>
                <div class="col-lg-12 mt-2">
                    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 row-cols-xxl-5 product-grid">
                        <template v-for="(value, index) in list_sieu_chat" :key="index">
                            <router-link :to="`/chi-tiet-tour/` + value.id + `-` + value.slug_tour">
                                <div class="col d-flex">
                                <div class="card rounded-4 flex-fill">
                                    <img v-bind:src="value.hinh_anh" class="card-img-top"
                                        style="border-top-left-radius: 20px; border-top-right-radius: 20px; height: 180px;"
                                        alt="...">
                                    <div class="">
                                        <div class="position-absolute top-0 end-0 m-3 product-discount"><i
                                                class="fa-brands fa-square-web-awesome-stroke text-warning fa-xl"></i>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <h6 class="card-title cursor-pointer"><a
                                                            v-bind:href="`/chi-tiet-tour  /` + value.id + `-` + value.slug_tour">
                                                            {{ value.ten_tour }}
                                                        </a></h6>
                                        <div class="d-flex align-items-center mb-3">
                                            <i class="bx bxs-star text-warning me-1 fs-5"></i>
                                            <span class="text-muted">4.5 (3K+ Đánh giá) &bull; 40K+ Đã đặt</span>
                                        </div>
                                        <div class="clearfix">
                                            <p class="mb-0 float-start"><span
                                                    class="me-2 text-decoration-line-through text-secondary">9.500.000đ</span><b
                                                    class="text-danger">{{ value.gia_tour }}</b>
                                            </p>
                                            <button class="btn btn-primary w-100 mt-3">Đặt Ngay</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </router-link>
                        </template>

                    </div>
                </div>
                <div class="col-lg-12 text-center">
                    <router-link to="/tour-sieu-chat"><button class="btn btn-lg btn-outline-secondary radius-30 px-5">Xem thêm</button></router-link>
                </div>
            </div>
            <div class="row mt-5">
                <div class="col-lg-12 text-center">
                    <h2>CẢM NHẬN CỦA CÁC KHÁCH HÀNG <i class="fa-regular fa-message text-primary"></i>
                    </h2>
                </div>
                <div class="col-lg-12 mt-2">
                    <div class="row row-cols-1 row-cols-lg-2 row-cols-xl-3">
                        <template  v-for="(value,index) in list_danh_gia" :key="index">
                            <router-link :to="`/chi-tiet-tour/` + value.id + `-` + value.slug_tour">
                                <div class="col d-flex">
                            <div class="card shadow flex-fill radius-30">
                                <div class="card-body text-center">
                                    <div class="p-4 radius-15">
                                        <img v-bind:src="value.hinh_anh" width="150" height="150"
                                            class="rounded-circle shadow" alt="">
                                        <h5 class="mb-0 mt-5">{{ value.ho_va_ten}}</h5>
                                        <p class="mb-3" v-bind:href="`/chi-tiet-tour  /` + value.id + `-` + value.slug_tour">
                                            {{ value.ten_tour }}</p>
                                        <span>{{ value.danh_gia }}</span>
                                        <div class="ms-auto">
                                            <div class="mt-3">
                                                <button class="btn btn-primary radius-30 me-2">Xem
                                                    Thêm</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                            </router-link>
                        </template>
                        
                    </div>
                </div>
                <div class="col-lg-12 text-center">
                    <button class="btn btn-lg btn-outline-secondary radius-30 px-5">Xem thêm</button>
                </div>
            </div>
            <div class="row mt-5">
                <div class="col-lg-12 text-center">
                    <h2>BÀI VIẾT CỦA CHÚNG TÔI <i class="fa-regular fa-newspaper"></i>
                    </h2>
                    <p>LAURA TRAVLE nơi cung cấp mọi thồng tin về các tour du lịch mà bạn đang tìm kiếm </p>
                </div>
                <div class="col-lg-12 mt-2">
                    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-3 row-cols-xxl-3 product-grid">
                        <template v-for="(value, index) in list_bai_viet" :key="index">
                            <router-link :to="`/chi-tiet-tour/` + value.id + `-` + value.slug_tour">
                                <div class="col d-flex">
                            <div class="card rounded-4 flex-fill">
                                <img v-bind:src="value.hinh_anh"
                                    class=" card-img-top"
                                    style="border-top-left-radius: 20px; border-top-right-radius: 20px; height: 300px;"
                                    alt="...">
                                <div class="">
                                    <div class="position-absolute top-0 end-0 m-3 product-discount">
                                    </div>
                                </div>
                                <div class="card-body">
                                    <h5 class="card-title cursor-pointer" v-bind:href="`/bai-viet /` + value.id + `-` + value.slug_bai_viet">
                                        {{ value.ten_bai_viet }}</h5>
                                    <div class="clearfix">
                                        <p class="mb-0 float-start">
                                            {{value.noi_dung}}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                            </router-link>
                        </template>
                        
                    </div>
                </div>
                <div class="col-lg-12 text-center">
                    <button class="btn btn-lg btn-outline-secondary radius-30 px-5">Xem thêm</button>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
import axios from 'axios';

export default {
    data() {
        return {
            
            list_pro: [],
            list_sieu_chat: [],
            list: [],
            list_danh_gia: [],
            list_bai_viet: [],
        }
    },
    mounted() {
        this.loadDanhMucTour();
        this.loadPro();
        this.loadSieuChat();
        this.loadBaiViet();
        this.loadDanhGia();
    },
    methods: {
        loadPro() {
            axios
                .post("http://127.0.0.1:8000/api/admin/danh-muc-tour/data-open-pro", {})
                .then((res) => {
                    console.log(res);
                    this.list_pro = res.data.data;
                });
        },
        loadSieuChat() {
            axios
                .post("http://127.0.0.1:8000/api/admin/danh-muc-tour/data-open-sieu-chat", {})
                .then((res) => {
                    console.log(res);
                    this.list_sieu_chat = res.data.data;
                });
        },
        loadDanhMucTour() {
            axios
                .post("http://127.0.0.1:8000/api/admin/danh-muc-tour/data-open")
                .then((res) => {
                    console.log(res);
                    this.list = res.data.data;
                });
        },
        loadDanhGia() {
            axios
                .post("http://127.0.0.1:8000/api/admin/danh-muc-tour/data-open")
                .then((res) => {
                    console.log(res);
                    this.list_danh_gia = res.data.data;
                });
        },
        loadDanhBaiViet() {
            axios
                .post("http://127.0.0.1:8000/api/admin/danh-muc-tour/data-open")
                .then((res) => {
                    console.log(res);
                    this.list_bai_viet = res.data.data;
                });
        },
    },
}
</script>
<style>
.carousel-item h1 {
    color: #ffd700;
    /* Vàng nhạt */
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.7);
    /* Bóng chữ */
}

.carousel-item p {
    color: #f0f0f0;
    /* Xám sáng */
    text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.7);
    /* Bóng chữ */
}

.carousel-item .btn-info {
    background-color: #ff5722;
    /* Màu cam nổi bật */
    border: none;
}

.carousel-item .btn-info:hover {
    background-color: #e64a19;
    /* Cam đậm hơn khi hover */
}
</style>