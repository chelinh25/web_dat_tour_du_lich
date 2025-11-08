<template>
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h5>Danh Sách Nhân Viên</h5>
                    <button class="btn btn-primary"  data-bs-toggle="modal" data-bs-target="#themMoiNhanVienModal"><i class="fa-solid fa-user-plus"></i> Thêm nhân viên</button>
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
                                <th>id chức vụ</th>
                                <th>Họ Và Tên</th>
                                <th>Email</th>
                                <th>Số Điện Thoại</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                             <template v-for="(value, index) in list" :key="index"> 
                                <tr class="align-middle">
                                    <th class="text-center">{{ index + 1 }}</th>
                                    <th class="text-center">{{ value.id_chuc_vu }}</th>
                                    <td class="text-center">{{ value.ho_va_ten }}</td>
                                    <td class="text-center">{{ value.email }}</td>
                                    <td class="text-center">{{ value.so_dien_thoai }}</td>
                                    <td class="text-center">
                                        <button v-on:click="Object.assign(edit_nhan_vien , value)" class="btn btn-primary me-1" data-bs-toggle="modal"
                                            data-bs-target="#capNhatNhanVienModal">Cập
                                            Nhật</button>
                                        <button v-on:click="Object.assign(del_nhan_vien , value)"  class="btn btn-danger" data-bs-toggle="modal"
                                            data-bs-target="#xoaNhanVienModal">Xóa</button>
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
    <div class="modal fade" id="themMoiNhanVienModal" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Thêm Mới Nhân Viên</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="col-md-12 mb-2">
                        <label class="form-label">ID chức vụ</label>
                        <input v-model="create.id_chuc_vu" type="text" class="form-control">
                    </div>
                    <div class="col-md-12 mb-2">
                        <label class="form-label">Họ và tên</label>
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
                        <label class="form-label">Số Điện Thoại</label>
                        <input v-model="create.so_dien_thoai" type="text" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button v-on:click="themMoiNhanVien()" type="button" class="btn btn-primary" data-bs-dismiss="modal">Xác Nhận</button>
                </div>
            </div>
        </div>
    </div> 
<!-- modal cập nhật -->
     <div class="modal fade" id="capNhatNhanVienModal" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Cập Nhật Khách Hàng</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="col-md-12 mb-2">
                        <label class="form-label">ID chức vụ</label>
                        <input v-model="edit_nhan_vien.id_chuc_vu" type="text" class="form-control">
                    </div>
                    <div class="col-md-12 mb-2">
                        <label class="form-label">Họ và tên</label>
                        <input v-model="edit_nhan_vien.ho_va_ten" type="text" class="form-control">
                    </div>
                    <div class="col-md-12 mb-2">
                        <label class="form-label">Email</label>
                        <input v-model="edit_nhan_vien.email" type="email" class="form-control">
                    </div>
                    
                    <div class="col-md-12 mb-2">
                        <label class="form-label">Số Điện Thoại</label>
                        <input v-model="edit_nhan_vien.so_dien_thoai" type="text" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button v-on:click="capNhatNhanVien()" type="button" class="btn btn-primary" data-bs-dismiss="modal">Xác Nhận</button>
                </div>
            </div>
        </div>
    </div> 
    <!-- modal xóa -->
    <div class="modal fade" id="xoaNhanVienModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                                <h6 class="mb-1 text-white">Bạn chắc chắc xóa tài khoản khách hàng <b>{{ del_nhan_vien.ho_va_ten }}</b> này chứ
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
                    <button v-on:click="xoaNhanVien()" type="button" class="btn btn-danger" data-bs-dismiss="modal">Xóa</button>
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
            edit_nhan_vien: {
                id_chuc_vu:"",
                ho_va_ten:"",
                email:"",
                so_dien_thoai:"",
            },
            del_nhan_vien: {
                ho_va_ten:"",
            },
            create: {
                id_chuc_vu:"",
                ho_va_ten:"",
                email:"",
                password:"", 
                so_dien_thoai:"",
            },
            list: [],
            search:{},
        }
    },
    mounted() {
        this.loadData();     
    },
    methods: {
        timKiem() {
            axios
                .post(
                    "http://127.0.0.1:8000/api/admin/nhan-vien/tim-kiem",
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
        // doiTrangThai(value) {
        //     axios
        //         .post("http://127.0.0.1:8000/api/admin/nhan-vien/change-status", value)
        //         .then((res) => {
        //             if (res.data.status) {
        //                 this.loadData();
        //                 this.$toast.success(res.data.message);
        //             }
        //         })
        //         .catch((res) => {
        //             const list = Object.values(res.response.data.errors);
        //             list.forEach((v, i) => {
        //                 this.$toast.error(v[0]);
        //             });
        //         })
        // },
        capNhatNhanVien() {
            axios
                .post("http://127.0.0.1:8000/api/admin/nhan-vien/update", this.edit_nhan_vien,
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
                });
        },
        xoaNhanVien() {
            axios
                .post("http://127.0.0.1:8000/api/admin/nhan-vien/delete", this.del_nhan_vien,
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
                });
        },
        themMoiNhanVien() {
            axios
                .post("http://127.0.0.1:8000/api/admin/nhan-vien/create", this.create,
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
                        id_chuc_vu:"",
                        ho_va_ten:"",
                        email:"",
                        password:"",  
                        so_dien_thoai:"",
                    };
                    this.$toast.success(res.data.message);

                });
        },
        loadData() {
            axios
                .get("http://127.0.0.1:8000/api/admin/nhan-vien/data",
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
