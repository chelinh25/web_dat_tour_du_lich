<template>
    <div class="row">
        <div class="col-lg-12 mb-4">
            <img src="https://benthanhtourist.com/uploads/images/banner/5bb17606ef67e.jpg" alt="">
        </div>
        <div class="row mb-5">
            <div class="col-lg-12 ">
                <h1 class="d-flex justify-content-center">LIÊN HỆ VỚI CHÚNG TÔI</h1>
            </div>
        </div>
        <div class="row ">
            <div class="col-sm-4 text-center mb-3">
                <button style="height: 300px;width: 300px;" type="button"
                    class="btn btn-outline-warning rounded-circle">
                    <h1><i class="fa-solid fa-phone"></i></h1>
                </button>
                <div>
                    <h3>0789109041</h3>
                    <h3>Hảy liên hệ với chúng tôi</h3> 
                    <br>
                    <h3>khi cần đặt tour</h3>
                </div>
            </div>
            <div class="col-sm-4 text-center mb-3">
                <button style="height: 300px;width: 300px;" type="button"
                    class="btn btn-outline-warning rounded-circle">
                    <h1><i class="fa-solid fa-envelope"></i></h1>
                </button>
                <div>
                    <h3>LAURATRAVLE@GMAIL.COM</h3>
                    <h3>Gửi mail khi bạn cần <br> đặt tour</h3>
                </div>
            </div>
            <div class="col-sm-4 text-center mb-3">
                <button style="height: 300px;width: 300px;" type="button"
                    class="btn btn-outline-warning rounded-circle">
                    <h1><i class="fa-solid fa-location-dot"></i></h1>
                </button>
                <div>
                    <h3><i class="fa-solid fa-location-dot"></i>21 Nguyễn Văn Linh </h3>
                    <h3>Đà Năng</h3>
                </div>
            </div>
            <div class="row">
                <div class="card">
                    <div class="card-body">
                        <div class="col-lg-12 mb-3">
                            <h3 class="text-center">Ý KIẾN ĐÓNG GÓP CỦA KHÁCH HÀNG</h3>
                        </div>
                        <div class="row">
                            <div class="col-lg-4">
                                <input v-model="create.ho_va_ten" type="email" class="form-control mb-3"
                                    id="floatingInput" placeholder="Họ Và Tên">
                                <input v-model="create.so_dien_thoai" type="email" class="form-control mb-3"
                                    id="floatingInput" placeholder="Số Điện Thoại">
                                <input v-model="create.email" type="email" class="form-control mb-3" id="floatingInput"
                                    placeholder="Email">
                            </div>
                            <div class="col-lg-8">
                                <textarea v-model="create.noi_dung" class="form-control" placeholder="Điền nội dung đánh giá "
                                    id="floatingTextarea2" style="height: 149px"></textarea>
                            </div>
                            <div class="col-lg-12 d-flex justify-content-end">
                                <button v-on:click="guiDanhGia()" class="btn btn-success">Gửi đánh giá </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
import axios from "axios";
import showToastSuccess from "../../../assets/help_toast.js";
export default {
    data() {
        return {
            create: {
                ho_va_ten: "",
                email: "",
                so_dien_thoai: "",
                noi_dung: "",
            },
            list: [],
        }
    },
    mounted() {
        this.loadData();
    },
    methods: {
        guiDanhGia() {
            axios
                .post("http://127.0.0.1:8000/api/lien-he/create", this.create)
                .then((res) => {
                    console.log(res);
                    this.loadData();
                    this.create = {
                        ho_va_ten: "",
                        email: "",
                        so_dien_thoai: "",
                        noi_dung: "",
                    };
                    showToastSuccess("Bạn đã gửi đánh giá thành công");
                });
        },
        loadData() {
            axios
                .get("http://127.0.0.1:8000/api/lien-he/data")
                .then((res) => {
                    console.log(res);
                    this.list = res.data.data;
                });
        },
    },
};
</script>
<style></style>