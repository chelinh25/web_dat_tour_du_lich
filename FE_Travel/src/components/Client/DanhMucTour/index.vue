<template>
    <div class="row">
        <div class="row mt-5 position-relative">
            <div class="col-lg-12">
                <div class="card">
                    <img src="https://res.klook.com/image/upload/q_65/v1698045198/UED_new/TnA/TnA_Vertical%20homepage_2305/img_tna_activity_list_hero_desktop_2x.jpg"
                        style="height: 200px;" class="card-img" alt="...">
                    <div class="card-img-overlay">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div class="home-text">
                                <h2 class="card-title text-white">LAURA TRAVLE nơi cung cấp Tour xuyên Việt</h2>
                                <input v-on:keyup.enter="timKiem()" v-model="search.noi_dung" type="text"
                                    class="form-control search-control border border-1 border-secondary"
                                    placeholder="Search...">
                                <span class="position-absolute top-50 search-show translate-middle-y"
                                    style="left: 15px;"><i class="bx bx-search"></i></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-12 text-center">
            <h2>TOUR CỦA CHÚNG TÔI <i class="fa-regular fa-newspaper"></i>
            </h2>
            <h5>Laura Travel - Chạm đến mọi chân trời, trải nghiệm mọi hành trình!</h5>
        </div>
        <hr>

        <div class="row g-2">
            <template v-for="(tour, index) in tourBth" :key="index">
                    <div class="col-lg-3 mb-3 ">
                <router-link :to="`/chi-tiet-tour/` + tour.id + `-` + tour.slug_tour">

                        <div class="card mt-4 ms-3 shadow-lg rounded border-0"
                            style="width: 100%; transition: transform 0.3s, box-shadow 0.3s; ">
                            <img :src="tour.hinh_anh" alt="" style="width: 100%; height: 300px; object-fit: cover">
                            <div class="position-absolute top-0 end-0 m-3">
                                <span class="badge bg-success mt-2">New</span>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title fw-bold">{{ tour.ten_tour }}</h5>
                                <p class="card-text text-muted"><b>Khởi Hành Từ {{ tour.khoi_hanh }}</b></p>
                                <div class="d-flex align-items-center mb-3">
                                    <i class="bx bxs-star text-warning me-1 fs-5"></i>
                                    <span class="text-muted">4.5 (3K+ Đánh giá) &bull; 40K+ Đã đặt</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">

                                    <span class="fw-bold fs-5 ">{{ tour.gia_tour }} VNĐ</span>
                                </div>
                                <button class="btn btn-primary w-100 mt-3">Đặt Ngay</button>
                            </div>
                        </div>
                </router-link>

                    </div>
            </template>

        </div>
    </div>

</template>

<script>
import axios from "axios";

export default {
    data() {
        return {
            list: [],
            tourBth: [],
            search: {},

        };
    },
    mounted() {
        this.loadTourBth()
        // this.loadDanhMucTour();
    },
    methods: {
        timKiem() {
            axios
                .post(
                    "http://127.0.0.1:8000/api/admin/danh-sach-tour/tim-kiem",
                    this.search
                )
                .then((res) => {
                    this.list = res.data.data;
                })
                .catch((res) => {
                    const list = Object.values(res.response.data.errors);
                    list.forEach((v, i) => {
                        this.$toast.error(v[0]);
                    });
                });
        },
        loadTourBth() {
            axios
                .post("http://127.0.0.1:8000/api/admin/danh-muc-tour/data-open-bth")
                .then((res) => {
                    console.log(res); 
                    
                        this.tourBth = res.data.data;

                });
        },
        // loadDanhMucTour() {
        //     axios
        //         .post("http://127.0.0.1:8000/api/admin/danh-muc-tour/data-open")
        //         .then((res) => {
        //             console.log(res);
                    
        //                 this.list = res.data.data;
                    
                    
        //         });
        // },
    },
};
</script>
<style scoped>
.card:hover {
    transform: scale(1.05);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
}

.product-discount {
    background: linear-gradient(45deg, #28a745, #34ce57);
    color: white;
    padding: 5px 10px;
    border-radius: 5px;
    font-size: 0.9rem;
}

.btn-primary {
    background: linear-gradient(90deg, #007bff, #0056b3);
    border: none;
    transition: background 0.3s;
}

.btn-primary:hover {
    background: linear-gradient(90deg, #0056b3, #007bff);
}
</style>