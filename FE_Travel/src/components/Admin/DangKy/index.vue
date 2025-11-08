<template>
    <div class="row row-cols-1 row-cols-lg-2 row-cols-xl-2">
        <div class="col mx-auto">
            <div class="my-4 text-center">
                <img src="../../../assets//images/logo-lauraTravel.png" width="180" alt="">
            </div>
            <div class="card">
                <div class="card-body">
                    <div class="border p-4 rounded">
                        <div class="text-center">
                            <h3 class="">Đăng Ký Tài Khoản</h3>
                            <p>Bạn đã có tài khoản?
                                <router-link to="/admin/dang-nhap">
                                    <a href="/admin/dang-nhap">Đăng Nhập</a>
                                </router-link>
                            </p>
                        </div>
                        <div class="login-separater text-center mb-4">
                            <hr>
                        </div>
                        <div class="form-body">
                            <div class="row g-3">
                                <div class="col-sm-12">
                                    <label class="form-label">Họ Và Tên</label>
                                    <input v-model="create.ho_va_ten" type="text" class="form-control" placeholder="Nhập vào họ và tên">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Email</label>
                                    <input v-model="create.email" type="email" class="form-control" placeholder="Nhập vào Email">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Số Điện Thoại</label>
                                    <input v-model="create.so_dien_thoai" type="text" class="form-control" placeholder="Nhập vào số điện thoại">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Mật Khẩu</label>
                                    <div class="input-group">
                                        <input v-model="create.password" type="password" class="form-control" placeholder="Nhập vào Mật Khẩu">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Nhập Lại Mật Khẩu</label>
                                    <div class="input-group">
                                        <input v-model="create.re_password" type="password" class="form-control" placeholder="Nhập lại Mật Khẩu">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="d-grid">
                                        <button v-on:click="actionDangKy()" type="button" class="btn btn-primary"><i class="bx bx-user"></i>Đăng
                                            Kí</button>
                                    </div>
                                </div>
                            </div>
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
            create: {
                // 'ho_va_ten': "",
                // 'email': "",
                // 'so_dien_thoai': "",
                // 'password': "",
                // 'repassword': "",
            },
        }
    },
    mounted() {
        
    },
    methods: {
        actionDangKy(){
            axios
                .post('http://127.0.0.1:8000/api/admin/dang-ky', this.create)
                .then((res) => {
                    if (res.data.status) {
                        this.$toast.success(res.data.message);
                        this.create = {};
                        this.$router.push('/admin/dang-nhap');
                    } else {
                        this.$toast.errors(res.data.message);
                        this.$router.push('/admin/dang-ky');
                    }
                })
                .catch((errors) => {
                    const listErrors = errors.response.data.errors;
                    Object.values(listErrors).forEach((value) => {
                        this.$toast.errors(res.data.message);
                    })
                });
        },
    },
}
</script>
<style></style>