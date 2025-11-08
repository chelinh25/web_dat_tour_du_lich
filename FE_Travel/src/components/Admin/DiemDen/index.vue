<template>
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h5>Danh Sách Điểm Đến</h5>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#themMoiDanhSachDiemDenModal"><i
                            class="fa-solid fa-user-plus"></i> Thêm mới Điểm Đến</button>
                </div>

                <div class="card-body">
                    <div class="input-group mt-3 w-100">
                        <input type="text" class="form-control search-control border border-1 border-secondary"
                            placeholder="Search...">
                        <span class="position-absolute top-50 search-show translate-middle-y" style="left: 15px;"><i
                                class="bx bx-search"></i></span>
                        <button v-on:keyup.enter="timKiem()" v-on:click="timKiem()" class="btn btn-outline-secondary" type="button" id="button-addon2">Tìm
                            Kiếm</button>
                    </div>
                    <table class="table table-bordered mb-0">
                        <thead>
                            <tr class="text-center">
                                <th>#</th>
                                <th>Tên Điểm Đến</th>
                                <th>Tên thành phố</th>
                                <th>Địa chỉ cụ thể</th>
                                <th>Hình ảnh</th>
                                <th>Mô tả</th>
                                <th>Tình trạng</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template v-for="(value , index) in list" :key="index"> 
                            <tr class="align-middle">
                                <th class="text-center">{{ index + 1 }}</th>
                                <td class="text-center">{{ value.ten_diem_den }}</td>
                                <td class="text-center">{{ value.ten_thanh_pho }}</td>
                                <td class="text-center">{{ value.dia_chi_cu_the }}</td>
                                <td class="text-center align-middle">
                                    <img :src="value.hinh_anh" class="img-fluid" style="width: 180px;" alt="">
                                </td>
                                <td class="text-center">
                                    <button v-on:click="Object.assign(noi_dung, value)" class="btn"  data-bs-toggle="modal" data-bs-target="#moTaModal"><i class="fa-solid fa-circle-info"></i></button>
                                </td>
                                <td class="align-middle text-center">
                                    <button v-on:click="doiTrangThai(value)" v-if="value.tinh_trang == 1" class="btn btn-success me-1">Hiển thị</button>
                                    <button v-on:click="doiTrangThai(value)" v-else class="btn btn-danger me-1">Tạm ngừng</button>

                                </td>
                                <td class="text-center">
                                    <button v-on:click="Object.assign(edit_danh_sach_diem_den , value )" class="btn btn-primary me-1" data-bs-toggle="modal"
                                        data-bs-target="#capNhatDanhSachDiemDenModal">Cập
                                        Nhật</button>
                                    <button v-on:click="Object.assign(del_danh_sach_diem_den , value )"  class="btn btn-danger" data-bs-toggle="modal"
                                        data-bs-target="#xoaDanhSachDiemDenModal">Xóa</button>
                                </td>
                            </tr>
                             </template>                           
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!-- modal thêm mới  -->
     <div class="modal fade" id="themMoiDanhSachDiemDenModal" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Tên địa chỉ bạn muốn đến</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12 mb-2">
                            <label class="form-label">Tên địa điểm bạn muốn đến</label>
                            <input v-model="create.ten_diem_den" type="text" class="form-control">
                        </div>
                        <div class="col-md-12 mb-2">
                            <label class="form-label">Tên thành phố</label>
                            <input v-model="create.ten_thanh_pho" type="text" class="form-control">
                        </div>
                        <div class="col-md-12 mb-2">
                            <label class="form-label">Địa chỉ cụ thể</label>
                            <input v-model="create.dia_chi_cu_the" type="text" class="form-control">
                        </div>
                        <div class="col-md-12 mb-2">
                            <label class="form-label">Hình ảnh về địa điểm</label>
                            <input v-model="create.hinh_anh" type="email" class="form-control">
                        </div>                   
                        <div class="col-md-12 mb-2">
                            <label class="form-label">Mô tả về địa điểm</label>
                            <input v-model="create.mo_ta" type="text" class="form-control">
                        </div>
                        <div class="col-md-12 mb-2">
                            <label> Tình Trạng</label>
                            <select v-model="create.tinh_trang" class="form-control mt-2">
                                <option value="1">Hiển thị</option>
                                <option value="0">Tạm ngừng </option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button v-on:click="themMoiDanhSachDiemDen()" type="button" class="btn btn-primary" data-bs-dismiss="modal">Thêm mới</button>
                </div>
            </div>
        </div>
    </div> 
    <!-- modal cập nhật -->
     <div class="modal fade" id="capNhatDanhSachDiemDenModal" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Cập Nhật Tour</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12 mb-2">
                            <label class="form-label">Tên địa điểm bạn muốn đến</label>
                            <input v-model="edit_danh_sach_diem_den.ten_diem_den" type="text" class="form-control">
                        </div>
                        <div class="col-md-12 mb-2">
                            <label class="form-label">Tên thành phố</label>
                            <input v-model="edit_danh_sach_diem_den.ten_thanh_pho" type="text" class="form-control">
                        </div>
                        <div class="col-md-12 mb-2">
                            <label class="form-label">Địa chỉ cụ thể</label>
                            <input v-model="edit_danh_sach_diem_den.dia_chi_cu_the" type="text" class="form-control">
                        </div>
                        <div class="col-md-12 mb-2">
                            <label class="form-label">Hình ảnh về địa điểm</label>
                            <input v-model="edit_danh_sach_diem_den.hinh_anh" type="email" class="form-control">
                        </div>                   
                        <div class="col-md-12 mb-2">
                            <label class="form-label">Mô tả về địa điểm</label>
                            <input v-model="edit_danh_sach_diem_den.mo_ta" type="text" class="form-control">
                        </div>
                        <div class="col-md-12 mb-2">
                            <label> Tình Trạng</label>
                            <select v-model="edit_danh_sach_diem_den.tinh_trang" class="form-control mt-2">
                                <option value="1">Hiển thị</option>
                                <option value="0">Tạm ngừng </option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng </button>
                    <button v-on:click="capNhatDanhSachDiemDen()" type="button" class="btn btn-primary" data-bs-dismiss="modal">Lưu thay đổi</button>
                </div>
            </div>
        </div>
    </div>
    <!-- modal xóa -->
   <div class="modal fade" id="xoaDanhSachDiemDenModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Xóa Tour</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger border-0 bg-danger alert-dismissible fade show py-2">
                        <div class="d-flex align-items-center">
                            <div class="font-35 text-white"><i class="bx bxs-message-square-x"></i>
                            </div>
                            <div class="ms-1">
                                <h6 class="mb-1 text-white">Bạn chắc chắc xóa Tour <b>{{del_danh_sach_diem_den.ten_diem_den }}</b> này chứ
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
                    <button v-on:click="xoaDanhSachDiemDen()" type="button" class="btn btn-danger" data-bs-dismiss="modal">Xóa</button>
                </div>
            </div>
        </div>
    </div> 
    <!-- modal thêm mới  -->
    <div class="modal fade" id="moTaModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">
                        
                    </h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                   {{ noi_dung.mo_ta }}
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
import axios from "axios";
import showToastSuccess from "../../../assets/help_toast.js";
export default {
    data() {
        return {
            edit_danh_sach_diem_den: {
                ten_diem_den:"",
                ten_thanh_pho:"",
                dia_chi_cu_the:"",
                hinh_anh:"",
                mo_ta:"",
                tinh_trang:"",
            },
            del_danh_sach_diem_den: {
                ten_diem_den:"",
            },
            create: {
                ten_diem_den:"",
                ten_thanh_pho:"",
                dia_chi_cu_the:"",
                hinh_anh:"",
                mo_ta:"",
                tinh_trang:"",
            },
            list: [],
            search:{},
            noi_dung:{
                mo_ta:"",
            }
        }
    },
    mounted() {
        this.loadData();
    },
    methods: {

        timKiem() {
            axios
                .post(
                    "http://127.0.0.1:8000/api/admin/diem-den/tim-kiem",
                    this.search,
                    {
                    headers: {
                        Authorization: 'Bearer ' + localStorage.getItem("key_admin")
                    }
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
                .post("http://127.0.0.1:8000/api/admin/diem-den/change-status", value,
                {
                    headers: {
                        Authorization: 'Bearer ' + localStorage.getItem("key_admin")
                    }
                }
                )
                .then((res) => {
                    if (res.data.status) {
                        this.loadData();
                        this.$toast.success(res.data.message);
                    }
                })
                .catch((res) => {
                    const list = Object.values(res.response.data.errors);
                    list.forEach((v, i) => {
                        this.$toast.error(v[0]);
                    });
                })
        },
        capNhatDanhSachDiemDen() {
            axios
                .post("http://127.0.0.1:8000/api/admin/diem-den/update", this.edit_danh_sach_diem_den,
                {
                    headers: {
                        Authorization: 'Bearer ' + localStorage.getItem("key_admin")
                    }
                }
                )
                .then((res) => {
                    if (res.data.status) {
                        this.loadData();
                        showToastSuccess(this.$toast, res.data.message);
                    }
                });
        },
        xoaDanhSachDiemDen() {
            axios
                .post("http://127.0.0.1:8000/api/admin/diem-den/delete", this.del_danh_sach_diem_den,
                {
                    headers: {
                        Authorization: 'Bearer ' + localStorage.getItem("key_admin")
                    }
                }
                )
                .then((res) => {
                    if (res.data.status) {
                        this.loadData();
                        showToastSuccess(this.$toast, res.data.message);
                    }
                });
        },
        themMoiDanhSachDiemDen() {
            axios
                .post("http://127.0.0.1:8000/api/admin/diem-den/create", this.create,
                {
                    headers: {
                        Authorization: 'Bearer ' + localStorage.getItem("key_admin")
                    }
                }
                )
                .then((res) => {
                    console.log(res);
                    this.loadData();
                    this.create = {
                        ten_diem_den:"",
                        ten_thanh_pho:"",
                        dia_chi_cu_the:"",
                        hinh_anh:"",
                        mo_ta:"",
                        tinh_trang:"",
                    };
                    showToastSuccess(this.$toast, res.data.message);
                });
        },
        loadData() {
            axios
                .get("http://127.0.0.1:8000/api/admin/diem-den/data",
                {
                    headers: {
                        Authorization: 'Bearer ' + localStorage.getItem("key_admin")
                    }
                }
                )
                .then((res) => {
                    console.log(res);
                    this.list = res.data.data;
                });
        },
    },
};
</script>
<style></style>
