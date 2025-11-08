<template>
    <header>
        <div class="topbar d-flex align-items-center">
            <nav class="navbar navbar-expand">
                <div class="topbar-logo-header d-flex align-items-center">
                    <img src="../../../assets/images/logo-lauraTravel.png" class="logo-icon" style="width: 70px;"
                        alt="logo icon">
                    <h4 class="mt-3 ms-2">LAURA TRAVEL</h4>
                </div>
                <div class="mobile-toggle-menu"><i class='bx bx-menu'></i></div>
                <div class="search-bar flex-grow-1">
                    <div class="position-relative search-bar-box input-group w-100">
                        <input type="text"
                            class="form-control search-control border border-1 border-secondary radius-30"
                            placeholder="Search..."> <span
                            class="position-absolute top-50 search-show translate-middle-y"><i
                                class='bx bx-search'></i></span>
                        <span class="position-absolute top-50 search-close translate-middle-y"><i
                                class='bx bx-x'></i></span>
                        <button v-on:click="timKiem()"  class="btn btn-outline-secondary radius-30" type="button"
                            id="button-addon2">Tìm
                            Kiếm</button>
                    </div>
                </div>
                <div class="top-menu ms-3">
                        <ul class="navbar-nav align-items-center">
                            <li class="nav-item mobile-search-icon">
                                <a class="nav-link" href="#"> <i class='bx bx-search'></i>
                                </a>
                            </li>
                            <li class="nav-item dropdown dropdown-large">
                                <router-link to="/khach-hang/gio-hang">
                                    <a class="nav-link position-relative"> <span class="alert-count">7</span>
                                        <i class='bx bx-cart-alt'></i>
                                    </a>
                                </router-link>
                            </li>
                        </ul>
                    </div>
                    <div class="user-box dropdown">
                        <a class="d-flex align-items-center nav-link dropdown-toggle dropdown-toggle-nocaret" href="#"
                            role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="../../../assets/images/avatars/avatar-2.png" class="user-img" alt="user avatar">
                            <div class="user-info ps-3">
                                <p class="user-name mb-0">{{ name_kh }}</p>
                                <p class="designattion mb-0">Khách Hàng</p>
                            </div>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <router-link to="/khach-hang/profile">
                                    <a class="dropdown-item" href="/khach-hang/profile">
                                        <i class="bx bx-user"></i><span>Profile</span>
                                    </a>
                                </router-link>
                            </li>                            
                            <li><a v-on:click="dangXuat()" class="dropdown-item"><i
                                        class='bx bx-log-out-circle'></i><span>Đăng
                                        Xuất</span></a>
                            </li>
                            
                        </ul>
                    </div>
                    
            </nav>
        </div>
    </header>
</template>
<script>
import axios from 'axios';


export default {
    data() {
        return {
            name_kh: '',
            auth: false,
            search: {},
        }
    },
    mounted() {
        this.kiemTraDangNhap();
        this.name_kh = localStorage.getItem('ten_kh');
    },
    methods: {
        dangXuat() {
			axios
				.post('http://127.0.0.1:8000/api/tk-khach-hang/dang-xuat', {}, 
					{
                        headers: {
                            Authorization: 'Bearer ' + localStorage.getItem("key_khach_hang")
                        }
                    }
				)
				.then((res) => {
					if (res.data.status) {
						this.$toast.success(res.data.message);
						this.$router.push('/home-page');
					} else {
						this.$toast.error(res.data.message);


					}
				})
		},
        timKiem() {
            this.$router.push({
                name: 'name_tim_kiem',
                params: {
                    thong_tin: this.noi_dung_tim,
                }
            });
        },
        kiemTraDangNhap() {
            axios
                .get("http://127.0.0.1:8000/api/tk-khach-hang/check-login",
                {
                    headers: {
                        Authorization: 'Bearer ' + localStorage.getItem("key_khach_hang")
                    }
                }
                 )
                .then((res) => {
                    if(res.data.status) {
                        this.auth = true
                    }
                });
        },
    },
}
</script>
<style></style>