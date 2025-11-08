<template>
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h3>Quản Lý Danh Sách Tour</h3>
                    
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
                                <th>ID Tour</th>
                                <th>ID Khách Hàng</th>
                                <th>Số Người Lớn</th>
                                <th>Số Trẻ Em</th>
                                <th>Đơn Giá</th>
                                <th>Tổng Tiền</th>
                                <th>Ngày Đặt</th>
                                <th>Ngày Bắt Đầu</th>
                                <th>Ngày Kết Thúc</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template v-for="(value, index) in list" :key="index">
                            <tr class="align-middle">
                                <th class="text-center">{{ index+1 }}</th>
                                <td class="text-center">{{ value.id_tour }}</td>
                                <td class="text-center">{{ value.id_khach_hang }}</td>
                                <td class="text-center">{{ value.so_nguoi_lon }}</td>
                                <td class="text-center">{{ value.so_tre_em }}</td>
                                <td class="text-center">{{ value.don_gia }} VNĐ</td>
                                <td class="text-center">{{ value.tong_tien }} VNĐ</td>
                                <td class="text-center">{{ value.ngay_dat }}</td>
                                <td class="text-center">{{ value.ngay_bat_dau }}</td>
                                <td class="text-center">{{ value.ngay_ket_thuc }}</td>
                                <td class="text-center">
                                    <button class="btn btn-primary me-1" data-bs-toggle="modal"
                                        data-bs-target="#capNhatKhachhangModal">Cập
                                        Nhật</button>
                                    <button class="btn btn-danger" data-bs-toggle="modal"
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
</template>
<script>
import axios from 'axios';

export default {
    data() {
        return {
            list: [],
        }
    },
    mounted() {
        this.loadData();
    },
    methods: {
        loadData(){
            axios
                .get("http://127.0.0.1:8000/api/admin/ql-dat-tour/data",
                    {
                        headers: {
                        Authorization: 'Bearer ' + localStorage.getItem("key_admin")
                    }
                    }
                )
                .then((res) => {
                    this.list = res.data.data;                    
                });

        }
    },
}
</script>
<style></style>
