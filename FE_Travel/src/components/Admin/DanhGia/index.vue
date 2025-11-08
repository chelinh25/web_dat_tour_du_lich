<template>
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h5>Danh Sách Đánh Giá Của Khách Hàng</h5>
                </div>
                <div class="card-body">
                    <div class="input-group mt-3 w-100">
                        <input type="text" class="form-control search-control border border-1 border-secondary"
                            placeholder="Search...">
                        <span class="position-absolute top-50 search-show translate-middle-y" style="left: 15px;"><i
                                class="bx bx-search"></i></span>
                        <button class="btn btn-outline-secondary" type="button" id="button-addon2">Tìm
                            Kiếm</button>
                    </div>
                    <table class="table table-bordered mb-0">
                        <thead>
                            <tr class="text-center">
                                <th>#</th>
                                <th>Id Tour</th>
                                <th>Họ Và Tên</th>
                                <th>Email</th>
                                <th>Số Điện Thoại</th>
                                <th>Nội dung</th>
                                <th>Tình Trạng</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template v-for="(value, index) in list" :key="index">
                                <tr class="align-middle">
                                    <th class="text-center">{{ index + 1 }}</th>
                                    <th class="text-center">{{ value.id_tour }}</th>
                                    <th class="text-center">{{ value.ho_va_ten }}</th>
                                    <td class="text-center">{{ value.email }}</td>
                                    <td class="text-center">{{ value.so_dien_thoai }}</td>
                                    <td class="text-center">
                                        <button v-on:click="Object.assign(danh_gia, value)" class="btn"
                                            data-bs-toggle="modal" data-bs-target="#moTaModal">
                                            <i class="fa-solid fa-circle-info"></i>
                                        </button>
                                    </td>
                                    <td class="align-middle text-center">
                                        <button v-on:click="doiTrangThai(value)" v-if="value.tinh_trang == 1" class="btn btn-success">Đã xữ lý</button>
                                        <button v-on:click="doiTrangThai(value)" v-else class="btn btn-warning">Chưa xữ lý</button>
                                    </td>
                                    <td class="text-center">
                                        <button v-on:click="Object.assign(del_danh_gia, value)" class="btn btn-danger"
                                            data-bs-toggle="modal" data-bs-target="#xoaDanhGiaModal">Xóa</button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- Models xoá đánh giá -->
        <div class="modal fade" id="xoaDanhGiaModal" tabindex="-1" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Xóa Đánh Giá</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-danger border-0 bg-danger alert-dismissible fade show py-2">
                            <div class="d-flex align-items-center">
                                <div class="font-35 text-white"><i class="bx bxs-message-square-x"></i>
                                </div>
                                <div class="ms-1">
                                    <h6 class="mb-1 text-white">Bạn chắc chắc xóa Đánh Giá của<b>{{ del_danh_gia.ho_va_ten
                                    }}</b> này chứ      
                                        !!!</h6>
                                    <div class="text-white text-nowrap"><b>LƯU Ý !!!</b> Điều này không thể khôi
                                        phục
                                        khi ấn xác nhận
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button v-on:click="xoaDanhGia()" type="button" class="btn btn-danger"
                            data-bs-dismiss="modal">Xóa</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- modal mô tả -->
    <div class="modal fade" id="moTaModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel"></h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    {{ danh_gia.noi_dung }}
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Đóng
                    </button>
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
            list: [],   
            del_danh_gia: {
                ho_va_ten :"",
            },
            danh_gia:{
                noi_dung:"",
            },
            search: {},
        }
    },
    mounted() {
        this.loadDanhGia();
    },
    methods: {
        loadDanhGia() {
            axios
                .get("http://127.0.0.1:8000/api/admin/danh-gia/data",
                    {
                        headers: {
                            Authorization: 'Bearer ' + localStorage.getItem("key_admin")
                        }
                    }
                )
                .then((res) => {                                       
                    this.list = res.data.data;
                });
        },
        timKiem() {
            axios
                .post(
                    "http://127.0.0.1:8000/api/admin/danh-gia/tim-kiem",
                    this.search,
                    {
                        headers: {
                            Authorization: "Bearer " + localStorage.getItem("key_admin"),
                        },
                    }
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
        doiTrangThai(value) {
            axios
                .post(
                    "http://127.0.0.1:8000/api/admin/danh-gia/change-status",
                    value,
                    {
                        headers: {
                            Authorization: "Bearer " + localStorage.getItem("key_admin"),
                        },
                    }
                )
                .then((res) => {
                    if (res.data.status) {
                        this.loadDanhGia();
                        this.$toast.success(res.data.message);
                    }
                })
                .catch((res) => {
                    const list = Object.values(res.response.data.errors);
                    list.forEach((v, i) => {
                        this.$toast.error(v[0]);
                    });
                });
        },
        xoaDanhGia() {
            axios
                .post(
                    "http://127.0.0.1:8000/api/admin/danh-gia/delete",
                    this.del_danh_gia,
                    {
                        headers: {
                            Authorization: "Bearer " + localStorage.getItem("key_admin"),
                        },
                    }
                )
                .then((res) => {
                    if (res.data.status) {
                        this.$toast.success(res.data.message);
                        this.loadDanhGia();
                    }
                });
        },
    },
}

</script>
<style></style>