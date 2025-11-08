<template>
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h5>Danh Sách Đại Lý</h5>
                    <button  class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#themMoiDaiLyModal"><i
                            class="fa-solid fa-user-plus"></i> Thêm mới Đại lý</button>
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
                                <th>Tên doanh nghiệp</th>
                                <th>Email</th>
                                <th>Số Điện Thoại</th>
                                <th>Địa chỉ kinh doanh</th>
                                <th>Mã số thuế</th>
                                <th>Trạng Thái</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template v-for="(value,index) in list" :key="index">
                                <tr class="align-middle">
                                    <th class="text-center">{{ index+1 }}</th>
                                    <td class="text-center">{{ value.ten_doanh_nghiep }}</td>
                                    <td class="text-center">{{ value.email }}</td>
                                    <td class="text-center">{{ value.so_dien_thoai }}</td>
                                    <td class="text-center">{{ value.dia_chi }}</td>
                                    <td class="text-center">{{ value.ma_so_thue }}</td>
                                    <td class="align-middle text-center">
                                        <button v-on:click="doiTrangThai(value)" v-if="value.tinh_trang ==1" class="btn btn-success">Hoạt Động</button>
                                        <button v-on:click="doiTrangThai(value)" v-else class="btn btn-danger">Đã Khóa</button>
                                    </td>
                                    <td class="text-center">
                                        <button v-on:click="Object.assign(edit_doanh_nghiep, value)" class="btn btn-primary me-1" data-bs-toggle="modal"
                                            data-bs-target="#capNhatMoiDaiLyModal">Cập
                                            Nhật</button>
                                        <button v-on:click="Object.assign(del_doanh_nghiep, value)" class="btn btn-danger" data-bs-toggle="modal"
                                            data-bs-target="#xoaMoiDaiLyModal">Xóa</button>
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
    <div class="modal fade" id="themMoiDaiLyModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Thêm mới đại lý</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="col-md-12 mb-2">
                        <label class="form-label">Tên doanh nghiệp</label>
                        <input v-model="create.ten_doanh_nghiep" type="text" class="form-control">
                    </div>
                    <div class="col-md-12 mb-2">
                        <label class="form-label">Email</label>
                        <input v-model="create.email" type="email" class="form-control">
                    </div>
                    <div class="col-md-12 mb-2">
                        <label class="form-label">Số Điện Thoại</label>
                        <input v-model="create.so_dien_thoai" type="text" class="form-control">
                    </div>
                    <div class="col-md-12 mb-2">
                        <label class="form-label">Địa chỉ kinh doanh</label>
                        <input v-model="create.dia_chi" type="text" class="form-control">
                    </div>

                    <div class="col-md-12 mb-2">
                        <label class="form-label">Mã số thuế</label>
                        <input v-model="create.ma_so_thue" type="text" class="form-control">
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
                    <button v-on:click="themMoiDaiLy()" type="button" class="btn btn-primary">Thêm mới</button>
                </div>
            </div>
        </div>
    </div>
    <!-- modal cập nhật -->
    <div class="modal fade" id="capNhatMoiDaiLyModal" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Cập Nhật Đại Lý</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="col-md-12 mb-2">
                        <label class="form-label">Tên doanh nghiệp</label>
                        <input v-model="edit_doanh_nghiep.ten_doanh_nghiep" type="text" class="form-control">
                    </div>
                    <div class="col-md-12 mb-2">
                        <label class="form-label">Email</label>
                        <input v-model="edit_doanh_nghiep.email" type="email" class="form-control">
                    </div>
                    <div class="col-md-12 mb-2">
                        <label class="form-label">Số Điện Thoại</label>
                        <input v-model="edit_doanh_nghiep.so_dien_thoai" type="text" class="form-control">
                    </div>
                    <div class="col-md-12 mb-2">
                        <label class="form-label">Địa chỉ kinh doanh</label>
                        <input v-model="edit_doanh_nghiep.dia_chi" type="text" class="form-control">
                    </div>

                    <div class="col-md-12 mb-2">
                        <label class="form-label">Mã số thuế</label>
                        <input v-model="edit_doanh_nghiep.ma_so_thue" type="text" class="form-control">
                    </div>
                    <div class="col-md-12 mb-2">
                        <label> Tình Trạng</label>
                        <select v-model="edit_doanh_nghiep.tinh_trang" class="form-control mt-2">
                            <option value="1">Hoạt Động</option>
                            <option value="0">Đã khóa </option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button v-on:click="capNhatDaiLy()" type="button" class="btn btn-primary" data-bs-dismiss="modal">Xác Nhận</button>
                </div>
            </div>
        </div>
    </div>
    <!-- modal xóa -->
    <div class="modal fade" id="xoaMoiDaiLyModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Xóa Khách Hàng</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger border-0 bg-danger alert-dismissible fade show py-2">
                        <div class="d-flex align-items-center">
                            <div class="font-35 text-white"><i class="bx bxs-message-square-x"></i>
                            </div>
                            <div class="ms-1">
                                <h6 class="mb-1 text-white">Bạn chắc chắc xóa Đại Lý <b>{{ del_doanh_nghiep.ten_doanh_nghiep }}</b> này chứ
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
                    <button v-on:click="xoaDaiLy()" type="button" class="btn btn-danger" data-bs-dismiss="modal">Xóa</button>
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
            create: {
                ten_doanh_nghiep: "",
                email: "",
                so_dien_thoai: "",
                dia_chi: "",
                ma_so_thue: "",
                tinh_trang: "",
            },
            edit_doanh_nghiep: {
                ten_doanh_nghiep: "",
                email: "",
                so_dien_thoai: "",
                dia_chi: "",
                ma_so_thue: "",
                tinh_trang: "",
            },
            del_doanh_nghiep:{
                ten_doanh_nghiep: "",
            },
            list: [],
            search: {},
        }
    },
    mounted() {
        this.loadData();
    },
    methods: {
        timKiem() {
            axios
                .post(
                    "http://127.0.0.1:8000/api/admin/dai-ly/tim-kiem",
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
                .post("http://127.0.0.1:8000/api/admin/dai-ly/change-status", value,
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
        capNhatDaiLy() {
            axios
                .post("http://127.0.0.1:8000/api/admin/dai-ly/update", this.edit_doanh_nghiep,
                {
                    headers: {
                        Authorization: 'Bearer ' + localStorage.getItem("key_admin")
                    }
                }
                )
                .then((res) => {
                    if (res.data.status) {
                        this.loadData();                        
                    }
                });
        },
        xoaDaiLy() {
            axios
                .post("http://127.0.0.1:8000/api/admin/dai-ly/delete", this.del_doanh_nghiep,
                {
                    headers: {
                        Authorization: 'Bearer ' + localStorage.getItem("key_admin")
                    }
                }
                )
                .then((res) => {
                    if (res.data.status) {
                        this.loadData();                        
                    }
                });
        },
        themMoiDaiLy() {
            axios
                .post("http://127.0.0.1:8000/api/admin/dai-ly/create", this.create,
                {
                    headers: {
                        Authorization: 'Bearer ' + localStorage.getItem("key_admin")
                    }
                }
                )
                .then((res) => {
                    this.loadData();
                    this.create = {
                        ten_doanh_nghiep: "",
                        email: "",
                        so_dien_thoai: "",
                        dia_chi: "",
                        ma_so_thue: "",
                        tinh_trang: "",
                    }
                });

        },
        loadData() {
            axios
                .get("http://127.0.0.1:8000/api/admin/dai-ly/data",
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
    },
}
</script>
<style></style>
