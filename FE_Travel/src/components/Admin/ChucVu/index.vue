<template>
    <div class="row">
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <div class="row">
                        <div class="col-lg-6">
                            Danh Sách Chức Vụ
                        </div>
                        <div class="col-lg-6 text-end">
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#themMoiChucVuModal">Thêm
                                Chức Vụ</button>
                        </div>
                        <div class="col-lg-12">
                            <div class="input-group mt-3 w-100">
                                <input type="text" class="form-control search-control border border-2 border-secondary"
                                    placeholder="Search...">
                                <span class="position-absolute top-50 search-show translate-middle-y"
                                    style="left: 15px;"><i class="bx bx-search"></i></span>
                                <button class="btn btn-outline-secondary" type="button" id="button-addon2">Tìm
                                    Kiếm</button>
                            </div>
                        </div>
                        <div class="modal fade" id="themMoiChucVuModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                            aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h1 class="modal-title fs-5" id="exampleModalLabel">Thêm Mới Chức Vụ</h1>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="col-12 mb-2">
                                            <label class="form-label">Tên Chức Vụ</label>
                                            <input v-model="create_chuc_vu.ten_chuc_vu" type="text" class="form-control">
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Close</button>
                                        <button v-on:click="ThemChucVu()" type="button" class="btn btn-primary" data-bs-dismiss="modal">Tạo
                                            Mới</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="text-center align-middle">
                                <tr>
                                    <th>#</th>
                                    <th>Tên Chức vụ</th>
                                    <th>Cấp Quyền</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-for="(value, index) in list_chuc_vu" :key="index">
                                    <tr class="align-middle">
                                        <th class="text-center">{{ index + 1 }}</th>
                                        <td>{{ value.ten_chuc_vu }}</td>
                                        <td class="text-center">
                                            <button v-on:click="chuc_vu = value; loadDataPhanQuyen(value)" class="btn btn-info text-white">Phân
                                                Quyền</button>
                                        </td>
                                        <td class="text-center">
                                            <i class="fa-solid fa-square-pen fa-3x text-primary me-2"
                                                data-bs-toggle="modal" data-bs-target="#updateChucVuModal"></i>
                                            <i class="fa-solid fa-trash fa-3x text-danger" data-bs-toggle="modal"
                                                data-bs-target="#xoaChucVuModal"></i>
                                        </td>
                                    </tr>
                                </template>

                            </tbody>
                        </table>
                    </div>
                    <!-- Modal Update Chức Vụ -->
                    <div class="modal fade" id="updateChucVuModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                        aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="exampleModalLabel">Cập Nhật Chức Vụ</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="col-12 mb-2">
                                        <label class="form-label">Tên Chức Vụ</label>
                                        <input v-model="edit_chuc_vu.ten_chuc_vu" type="text" class="form-control">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Close</button>
                                    <button v-on:click="UpdateChucVu()" type="button" class="btn btn-primary" data-bs-dismiss="modal">Xác
                                        Nhận</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Modal Xoá Chức Vụ -->
                    <div class="modal fade" id="xoaChucVuModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                        aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="exampleModalLabel">Xóa Chức Vụ</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div
                                        class="alert alert-warning border-0 bg-warning alert-dismissible fade show py-2">
                                        <div class="d-flex align-items-center">
                                            <div class="font-35 text-dark"><i class="bx bx-info-circle"></i>
                                            </div>
                                            <div class="ms-3">
                                                <h6 class="mb-0 text-dark">Warning</h6>
                                                <div class="text-dark">
                                                    <p>Bạn có muốn xóa chức vụ <b>{{ del_chuc_vu.ten_chuc_vu }}</b> này
                                                        không?
                                                    </p>
                                                    <p>
                                                        <b>Lưu ý:</b> Điều này không thể hoàn tác!
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Close</button>
                                    <button v-on:click="XoaChucVu()" type="button" class="btn btn-danger" data-bs-dismiss="modal">Xóa</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    Danh Sách Chức Năng
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr class="text-center text-nowrap align-middle">
                                        <th>#</th>
                                        <th>Tên Chức Năng</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-for="(value, index) in list_chuc_nang" :key="index">
                                        <tr>
                                            <th>{{ index + 1 }}</th>
                                            <td>{{ value.ten_chuc_nang }}</td>
                                            <td class="text-center">
                                                <button v-on:click="cap_quyen(value)" class="btn btn-info text-white">Cấp Quyền</button>
                                            </td>                                        
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    Đang Phân Quyền Cho <b class="text-danger"> {{ chuc_vu.ten_chuc_vu }}</b>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr class="text-center text-nowrap align-middle">
                                        <th>Tên Chức Năng</th>
                                        <th>Tên chức vụ</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-for="(value, index) in list_phan_quyen" :key="index">
                                        <tr>
                                            <td>{{ value.ten_chuc_vu }}</td>
                                            <td>{{ value.ten_chuc_nang }}</td>
                                            <td>
                                                <button class="btn btn-danger">Xoá</button>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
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
    data() {
        return {
            list_chuc_nang: [],
            list_chuc_vu: [],
            list_phan_quyen: [],
            tim_kiem: {},
            create_chuc_vu: {},
            edit_chuc_vu: {},
            del_chuc_vu: {},
            chuc_vu:{},
        }
    },
    mounted() {

        this.loadDataChucVu();
        this.loadDataChucNang();
        
    },
    methods: {
        timKiem() {
            axios
                .post("http://127.0.0.1:8000/api/admin/chuc-vu/tim-kiem", this.tim_kiem)
                .then((res) => {
                    if (res.data.status == false) {
                        this.$toast.error(res.data.message)
                    }
                    this.list_chuc_vu = res.data.data;
                });
        },
        cap_quyen(value){
            var payload = {
                'id_chuc_vu': this.chuc_vu.id,
                'id_chuc_nang': value.id,
            }
            axios
                .post("http://127.0.0.1:8000/api/admin/phan-quyen/phan-quyen",payload,
                {
                    headers: {
                        Authorization: 'Bearer ' + localStorage.getItem("key_admin")
                    }
                }
                )
                .then((res) => {
                    if (res.data.status ) {
                        this.$toast.success(res.data.message)
                    }
                    
                    
                });

        },
        ThemChucVu(){
            axios
                .post("http://127.0.0.1:8000/api/admin/chuc-vu/create",this.create_chuc_vu,
                {
                    headers: {
                        Authorization: 'Bearer ' + localStorage.getItem("key_admin")
                    }
                }
                )
                .then((res) => {
                    this.loadDataChucVu();
                    this.create_chuc_vu = {};
                });
        },
        UpdateChucVu() {
            axios
                .post("http://127.0.0.1:8000/api/admin/chuc-vu/update", this.edit_chuc_vu,
                {
                    headers: {
                        Authorization: 'Bearer ' + localStorage.getItem("key_admin")
                    }
                }
                )
                .then((res) => {
                    if (res.data.status) {
                        this.loadDataChucVu();                        
                    }
                });
        },
        XoaChucVu() {
            axios
                .post("http://127.0.0.1:8000/api/admin/chuc-vu/delete", this.del_chuc_vu,
                {
                    headers: {
                        Authorization: 'Bearer ' + localStorage.getItem("key_admin")
                    }
                }
                )
                .then((res) => {
                    if (res.data.status) {
                        this.loadDataChucVu();                        
                    }
                });
        },
        loadDataChucVu() {
            axios
                .get("http://127.0.0.1:8000/api/admin/chuc-vu/data",
                {
                    headers: {
                        Authorization: 'Bearer ' + localStorage.getItem("key_admin")
                    }
                }
                )
                .then((res) => {
                    this.list_chuc_vu = res.data.data;
                });
        },
        loadDataChucNang() {
            axios
                .get("http://127.0.0.1:8000/api/admin/chuc-nang/data",
                {
                    headers: {
                        Authorization: 'Bearer ' + localStorage.getItem("key_admin")
                    }
                }
                )
                .then((res) => {
                    this.list_chuc_nang = res.data.data;                    
                });
        },
        loadDataPhanQuyen(value) {
            axios
                .post("http://127.0.0.1:8000/api/admin/phan-quyen/data", value,
                {
                    headers: {
                        Authorization: 'Bearer ' + localStorage.getItem("key_admin")
                    }
                }
                )
                .then((res) => {
                    this.list_phan_quyen = res.data.data;                    
                });
        },

    },
}
</script>
<style></style>
