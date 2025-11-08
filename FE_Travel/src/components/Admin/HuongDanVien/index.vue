<template>
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h5>Danh sách hướng dẫn viên</h5>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#themMoiHuongDanVien"><i
                            class="fa-solid fa-user-plus"></i> Thêm mới Hướng dẫn viên</button>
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
                                <th>Họ và tên</th>
                                <th>Email</th>
                                <th>Password</th>
                                <th>Ngôn ngữ</th>
                                <th>Số điện thoại</th>
                                <th>Trạng Thái</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template v-for="(value, index) in list" :key="index">
                                <tr class="align-middle">
                                    <th class="text-center">{{ index + 1 }}</th>
                                    <td class="text-center">{{ value.ho_va_ten }}</td>
                                    <td class="text-center">{{ value.email }}</td>
                                    <td class="text-center">{{ value.password }}</td>
                                    <td class="text-center">{{ value.ngon_ngu }}</td>
                                    <td class="text-center">{{ value.so_dien_thoai }}</td>
                                    <td class="align-middle text-center">
                                        <button v-on:click="doiTrangThai(value)" v-if="value.tinh_trang == 1"
                                            class="btn btn-success">Hoạt Động</button>
                                        <button v-on:click="doiTrangThai(value)" v-else class="btn btn-danger">Đã
                                            Khóa</button>
                                    </td>
                                    <td class="text-center">
                                        <button v-on:click="Object.assign(edit_huong_dan_vien, value)"
                                            class="btn btn-primary me-3" data-bs-toggle="modal"
                                            data-bs-target="#capNhatHuongDanVienModal">
                                            Cập Nhật
                                        </button>
                                        <button v-on:clicl="Object.assign(del_huong_dan_vien, value)"
                                            class="btn btn-danger" data-bs-toggle="modal"
                                            data-bs-target="#xoaHuongDanVien">Xóa</button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal thêm mới  -->
    <div class="modal fade" id="themMoiHuongDanVien" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Thêm mới Hướng dẫn viên</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="col-md-12 mb-2">
                        <label class="form-label">Tên hướng dẫn viên</label>
                        <input v-model="create.ho_va_ten" type="text" class="form-control">
                    </div>
                    <div class="col-md-12 mb-2">
                        <label class="form-label">Email</label>
                        <input v-model="create.email" type="email" class="form-control">
                    </div>
                    <div class="col-md-12 mb-2">
                        <label class="form-label">Password</label>
                        <input v-model="create.password" type="text" class="form-control">
                    </div>
                    <div class="col-md-12 mb-2">
                        <label class="form-label">Ngôn Ngữ</label>
                        <input v-model="create.ngon_ngu" type="text" class="form-control">
                    </div>
                    <div class="col-md-12 mb-2">
                        <label class="form-label">Số điện thoại</label>
                        <input v-model="create.so_dien_thoai" type="text" class="form-control">
                    </div>
                    <div class="col-md-12 mb-2">
                        <label> Tình Trạng</label>
                        <select v-model="create.tinh_trang" class="form-control mt-2">
                            <option value="1">Hoạt Động</option>
                            <option value="0">Đã khóa </option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                    <button v-on:click="themMoiHuongDanVien()" type="button" class="btn btn-primary">Thêm mới</button>
                </div>
            </div>
        </div>
    </div>
    <!-- modal cập nhật -->
    <div class="modal fade" id="capNhatHuongDanVienModal" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Cập Nhật Hướng Dẫn Viên</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="col-md-12 mb-2">
                        <label class="form-label">Tên hướng dẫn viên</label>
                        <input v-model="edit_huong_dan_vien.ho_va_ten" type="text" class="form-control">
                    </div>
                    <div class="col-md-12 mb-2">
                        <label class="form-label">Email</label>
                        <input v-model="edit_huong_dan_vien.email" type="email" class="form-control">
                    </div>
                    <div class="col-md-12 mb-2">
                        <label class="form-label">Password</label>
                        <input v-model="edit_huong_dan_vien.password" type="text" class="form-control">
                    </div>
                    <div class="col-md-12 mb-2">
                        <label class="form-label">Ngôn Ngữ</label>
                        <input v-model="edit_huong_dan_vien.ngon_ngu" type="text" class="form-control">
                    </div>
                    <div class="col-md-12 mb-2">
                        <label class="form-label">Số điện thoại</label>
                        <input v-model="edit_huong_dan_vien.so_dien_thoai" type="text" class="form-control">
                    </div>
                    <div class="col-md-12 mb-2">
                        <label> Tình Trạng</label>
                        <select v-model="edit_huong_dan_vien.tinh_trang" class="form-control mt-2">
                            <option value="1">Hoạt Động</option>
                            <option value="0">Đã khóa </option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button v-on:click="capNhatHuongDanVien()" type="button" class="btn btn-primary"
                        data-bs-dismiss="modal">Xác Nhận</button>
                </div>
            </div>
        </div>
    </div>
    <!-- modal xóa -->
    <div class="modal fade" id="xoaHuongDanVien" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Xóa Hướng dẫn viên</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger border-0 bg-danger alert-dismissible fade show py-2">
                        <div class="d-flex align-items-center">
                            <div class="font-35 text-white"><i class="bx bxs-message-square-x"></i>
                            </div>
                            <div class="ms-1">
                                <h6 class="mb-1 text-white">Bạn chắc chắc xóa tài khoản Hướng dẫn viên
                                    <b>{{ del_huong_dan_vien.ho_va_ten }}</b> này chứ
                                    !!!
                                </h6>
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
                    <button v-on:click="xoaHuongDanVien()" type="button" class="btn btn-danger"
                        data-bs-dismiss="modal">Xóa</button>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
import axios from "axios";

export default {
    data() {
        return {
            edit_huong_dan_vien: {
                ho_va_ten: "",
                email: "",
                password: "",
                ngon_ngu: "",
                so_dien_thoai: "",
                tinh_trang: "",
            },
            del_huong_dan_vien: {
                ho_va_ten: "",
            },
            create: {
                ho_va_ten: "",
                email: "",
                password: "",
                ngon_ngu: "",
                so_dien_thoai: "",
                tinh_trang: "",
            },
            list: [],
            search: {},
        }
    },
    mounted() {
        this.loadData();
    },
    methods: {
        doiTrangThai(value) {
            axios
                .post(
                    "http://127.0.0.1:8000/api/admin/huong-dan-vien/change-status",
                    value,
                    {
                        headers: {
                            Authorization: "Bearer " + localStorage.getItem("key_admin"),
                        },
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
                });
        },
        timKiem() {
            axios
                .post(
                    "http://127.0.0.1:8000/api/admin/huong-dan-vien/tim-kiem",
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
        capNhatHuongDanVien() {
            axios
                .post(
                    "http://127.0.0.1:8000/api/admin/huong-dan-vien/update",
                    this.edit_huong_dan_vien,
                    {
                        headers: {
                            Authorization: "Bearer " + localStorage.getItem("key_admin"),
                        },
                    }
                )
                .then((res) => {
                    if (res.data.status) {
                        this.$toast.success(res.data.message);
                        this.loadData();
                    }
                });
        },
        xoaHuongDanVien() {
            axios
                .post("http://127.0.0.1:8000/api/admin/huong-dan-vien/delete", this.del_huong_dan_vien,
                    {
                        headers: {
                            Authorization: "Bearer " + localStorage.getItem("key_admin"),
                        },
                    }
                )
                .then((res) => {
                    if (res.data.status) {
                        console.log(res);
                        this.loadData();
                        this.$toast.success(res.data.message);

                    }
                });
        },
        themMoiHuongDanVien() {
            axios
                .post("http://127.0.0.1:8000/api/admin/huong-dan-vien/create", this.create,
                    {
                        headers: {
                            Authorization: "Bearer " + localStorage.getItem("key_admin"),
                        },
                    }
                )
                .then((res) => {
                    console.log(res);
                    this.loadData();
                    this.create = {
                        ho_va_ten: "",
                        email: "",
                        password: "",
                        ngon_ngu: "",
                        so_dien_thoai: "",
                        tinh_trang: "",
                    };
                    showToastSuccess(this.$toast, res.data.message);
                });
        },
        loadData() {
            axios
                .get("http://127.0.0.1:8000/api/admin/huong-dan-vien/data",
                    {
                        headers: {
                            Authorization: "Bearer " + localStorage.getItem("key_admin"),
                        },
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
