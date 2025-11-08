<template>
    <div class="row row-cols-1 row-cols-lg-2 row-cols-xl-2">
        <div class="col mx-auto">
            <div class="my-4 text-center">
                <img src="../../../assets/images/logo-lauraTravel.png" width="180" alt="">
            </div>
            <div class="card">
                <div class="card-body">
                    <div class="border p-4 rounded">
                        <div class="text-center">
                            <h3 class="">Đăng Nhập</h3>
                            <p>Bạn chưa có tài khoản?
                                <router-link to="/admin/dang-ky">
                                    <a href="/admin/dang-ky">Đăng Ký</a>
                                </router-link>
                            </p>
                        </div>
                        <div class="login-separater text-center mb-4">
                            <hr>
                        </div>
                        <div class="form-body">
                            <form class="row g-3">
                                <div class="col-12">
                                    <label class="form-label">Email</label>
                                    <input v-model="tai_Khoan.email" type="email" class="form-control" placeholder="Nhập vào Email">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Mật Khẩu</label>
                                    <div class="input-group">
                                        <input v-model="tai_Khoan.password" type="password" class="form-control" placeholder="Nhập vào Mật Khẩu">
                                    </div>
                                </div>
                                
                                <div class="col-12">
                                    <div class="d-grid">
                                        <button v-on:click="dangNhap()"  type="button" class="btn btn-primary"><i class="bx bx-user"></i>Đăng
                                            Nhập</button>
                                    </div>
                                </div>
                            </form>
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
            tai_Khoan: {
                'email': "",
                'password': "",
            }
        }
    },
    mounted() {
        this.kiemTraDangNhap();
    },
    methods: {
        dangNhap() {            
            axios
                .post("http://127.0.0.1:8000/api/admin/dang-nhap", this.tai_Khoan)
                .then((res) => {
                    if (res.data.status == 1) {
                        this.$toast.success(res.data.message);
                        this.create = {
                            'email': "",
                            'password': "",
                        };
                        localStorage.setItem("key_admin", res.data.key);
                        this.$router.push('/admin/nhan-vien')
                    }
                    else {
                        this.$toast.error(res.data.message);
                    }
                })
                .catch((res) => {
                    const list = Object.values(res.response.data.errors);
                    list.forEach((v, i) => {
                        this.$toast.error(v[0]);
                    });
                })           
        },
        kiemTraDangNhap() {
            axios
                .get("http://127.0.0.1:8000/api/admin/nhan-vien/check-login")
                .then((res) => {
                    if(res.data.status) {
                        this.$router.push('/admin/nhan-vien')
                    }
                });
        },
    }
}
</script>
<style></style>