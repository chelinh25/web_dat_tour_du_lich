<template>
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h5>Danh Sách Khách Hàng</h5>
                    <button class="btn btn-primary"  data-bs-toggle="modal" data-bs-target="#themMoiKhachhangModal"><i class="fa-solid fa-user-plus"></i> Thêm khách hàng</button>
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
                    <table class="table table-bordered ">
                        <thead>
                            <tr class="text-center">
                                <th>#</th>
                                <th>Họ Và Tên</th>
                                <th>Email</th>
                                <th>CCCD</th>
                                <th>Số Điện Thoại</th>
                                <th>Ngày Sinh</th>
                                <th>Giới Tính</th>
                                <th>Quốc Tịch</th>
                                <th>Ghi Chú</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template v-for="(value, index) in list" :key="index">
                                <tr class="align-middle">
                                    <th class="text-center">{{ index + 1 }}</th>
                                    <td class="text-center">{{ value.ho_va_ten }}</td>
                                    <td class="text-center">{{ value.email }}</td>
                                    <td class="text-center">{{ value.so_dien_thoai }}</td>
                                    <td class="text-center">{{ value.cccd }}</td>
                                    <td class="text-center">{{ value.ngay_sinh }}</td>
                                    <td v-if="value.gioi_tinh == 1" class="text-center">Nam</td>
                                    <td v-else class="text-center">Nữ</td>
                                    <td class="text-center">{{ value.quoc_tich }}</td>
                                    <td class="text-center">{{ value.ghi_chu }}</td>
                                    <td class="text-center">
                                        <button v-on:click="Object.assign(edit_khach_hang , value)"  class="btn btn-primary me-1" data-bs-toggle="modal"
                                            data-bs-target="#capNhatKhachhangModal">Cập
                                            Nhật</button>
                                        <button v-on:click="Object.assign(del_khach_hang , value)" class="btn btn-danger" data-bs-toggle="modal"
                                            data-bs-target="#xoaKhachhangModal">Xóa</button>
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
    <div class="modal fade" id="themMoiKhachhangModal" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Cập Nhật Khách Hàng</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="col-md-12 mb-2">
                        <label class="form-label">Họ và Tên</label>
                        <input v-model="create.ho_va_ten" type="text" class="form-control">
                    </div>
                    <div class="col-md-12 mb-2">
                        <label class="form-label">Email</label>
                        <input v-model="create.email" type="email" class="form-control">
                    </div>                    
                    <div class="col-md-12 mb-2">
                        <label class="form-label">CCCD</label>
                        <input v-model="create.cccd" type="text" class="form-control">
                    </div>
                    <div class="col-md-12 mb-2">
                        <label class="form-label">Số Điện Thoại</label>
                        <input v-model="create.so_dien_thoai" type="text" class="form-control">
                    </div>
                    <div class="col-md-12 mb-2">
                        <label class="form-label">Ngày Sinh</label>
                        <input v-model="create.ngay_sinh" type="date" class="form-control">
                    </div>
                    <div class="col-md-12 mb-2">
                        <label class="form-label">Giới Tính</label>
                        <select v-model="create.gioi_tinh" class="form-control">
                            <option value="1">Nam</option>
                            <option value="0">Nữ</option>
                            <option value="2">Giới tính khác</option>
                        </select>
                    </div>
                    <div class="col-md-12 mb-2">
                        <label class="form-label">Quốc Tịch</label>
                        <input v-model="create.quoc_tich" type="text" class="form-control">
                    </div>
                    <div class="col-md-12 mb-2">
                        <label class="form-label">Ghi Chú</label>
                        <input v-model="edit_khach_hang.ghi_chu" type="text" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button v-on:click="themMoiKhachHang()" type="button" class="btn btn-primary" data-bs-dismiss="modal">Xác Nhận</button>
                </div>
            </div>
        </div>
    </div>
<!-- modal cập nhật -->
    <div class="modal fade" id="capNhatKhachhangModal" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Cập Nhật Khách Hàng</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="col-md-12 mb-2">
                        <label class="form-label">Họ và Tên</label>
                        <input v-model="edit_khach_hang.ho_va_ten" type="text" class="form-control">
                    </div>
                    <div class="col-md-12 mb-2">
                        <label class="form-label">Email</label>
                        <input v-model="edit_khach_hang.email" type="email" class="form-control">
                    </div>                    
                    <div class="col-md-12 mb-2">
                        <label class="form-label">CCCD</label>
                        <input v-model="edit_khach_hang.cccd" type="date" class="form-control">
                    </div>
                    <div class="col-md-12 mb-2">
                        <label class="form-label">Số Điện Thoại</label>
                        <input v-model="edit_khach_hang.so_dien_thoai" type="text" class="form-control">
                    </div>
                    <div class="col-md-12 mb-2">
                        <label class="form-label">Ngày Sinh</label>
                        <input v-model="edit_khach_hang.ngay_sinh" type="date" class="form-control">
                    </div>
                    <div class="col-md-12 mb-2">
                        <label class="form-label">Giới Tính</label>
                        <select v-model="edit_khach_hang.gioi_tinh" class="form-control">
                            <option value="1">Nam</option>
                            <option value="0">Nữ</option>
                            <option value="2">Giới tính khác</option>
                        </select>
                    </div>
                    <div class="col-md-12 mb-2">
                        <label class="form-label">Quốc Tịch</label>
                        <input v-model="edit_khach_hang.quoc_tich"  class="form-control">
                    </div>
                    <div class="col-md-12 mb-2">
                        <label class="form-label">Ghi Chú</label>
                        <input v-model="edit_khach_hang.ghi_chu" type="text" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button v-on:click="capNhatKhachHang()" type="button" class="btn btn-primary" data-bs-dismiss="modal">Xác Nhận</button>
                </div>
            </div>
        </div>
    </div>
    <!-- modal xóa -->
    <div class="modal fade" id="xoaKhachhangModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                                <h6 class="mb-1 text-white">Bạn chắc chắc xóa tài khoản khách hàng <b>{{ del_khach_hang.ho_va_ten }}</b> này chứ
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
                    <button v-on:click="xoaKhachHang()" type="button" class="btn btn-danger" data-bs-dismiss="modal">Xóa</button>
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
            edit_khach_hang: {
                ho_va_ten:"",
                email:"",
                ghi_chu:"",
                so_dien_thoai:"",
                ngay_sinh:"",
                gioi_tinh: "",
                quoc_tich: "",
                cccd:"",
            },
            del_khach_hang: {
                ho_va_ten:"",
            },
            create: {
                ho_va_ten:"",
                email:"",
                ghi_chu:"",
                cccd:"",
                so_dien_thoai:"",
                ngay_sinh:"",
                gioi_tinh: "",
                quoc_tich: "",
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
                    "http://127.0.0.1:8000/api/admin/khach-hang/tim-kiem",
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
        capNhatKhachHang() {
            axios
                .post("http://127.0.0.1:8000/api/admin/khach-hang/update", this.edit_khach_hang,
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
        xoaKhachHang() {
            axios
                .post("http://127.0.0.1:8000/api/admin/khach-hang/delete", this.del_khach_hang,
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
        themMoiKhachHang(){
            axios
                .post("http://127.0.0.1:8000/api/admin/khach-hang/create", this.create,
                {
                    headers: {
                        Authorization: 'Bearer ' + localStorage.getItem("key_admin")
                    }
                }
                )
                .then((res) => {                    
                    this.loadData();
                    this.create = {
                        ho_va_ten:"",
                        email:"",
                        ghi_chu:"",
                        so_dien_thoai:"",
                        ngay_sinh:"",
                        gioi_tinh: "",
                        quoc_tich: "",
                        cccd:"",
                    };
                    showToastSuccess(this.$toast, res.data.message);
                });
        },
        loadData() {
            axios
                .get("http://127.0.0.1:8000/api/admin/khach-hang/data",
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
};
</script>
<style></style>
