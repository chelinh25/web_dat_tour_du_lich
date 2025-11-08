<template>
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h5>Danh Sách Tour</h5>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#themMoiBaiVietModal">
                        <i class="fa-solid fa-user-plus"></i> Thêm mới Bài Viết
                    </button>
                </div>

                <div class="card-body">
                    <div class="input-group mt-3 w-100">
                        <input v-on:keyup.enter="timKiem()" v-model="search.noi_dung" type="text"
                            class="form-control search-control border border-1 border-secondary"
                            placeholder="Search..." />
                        <span class="position-absolute top-50 search-show translate-middle-y" style="left: 15px"><i
                                class="bx bx-search"></i></span>
                        <button class="btn btn-outline-secondary" type="button" id="button-addon2">
                            Tìm Kiếm
                        </button>
                    </div>
                    <table class="table table-bordered mb-0">
                        <thead>
                            <tr class="text-center">
                                <th>#</th>
                                <th>Hình ảnh</th>
                                <th>Tên Bài Viết</th>
                                <th>Slug Bài Viết</th>
                                <th>Mô tả</th>
                                <th>Nội Dung</th>
                                <th>Tình trạng</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template v-for="(value, index) in list" :key="index">
                                <tr class="align-middle">
                                    <th class="text-center">{{ index + 1 }}</th>
                                    <td class="text-center align-middle">
                                        <img :src="value.hinh_anh" class="img-fluid" style="width: 180px; height: 100px"
                                            alt="" />
                                    </td>
                                    <td>{{ value.ten_bai_viet }}</td>
                                    <td>{{ value.slug_bai_viet }}</td>
                                    <td class="text-center">
                                        <button v-on:click="Object.assign(mo_ta_bai_viet, value)" class="btn"
                                            data-bs-toggle="modal" data-bs-target="#moTaModal">
                                            <i class="fa-solid fa-circle-info"></i>
                                        </button>
                                    </td>
                                    <td class="text-center">
                                        <button v-on:click="Object.assign(noi_dung_bai_viet, value)" class="btn"
                                            data-bs-toggle="modal" data-bs-target="#moTaModal">
                                            <i class="fa-solid fa-circle-info"></i>
                                        </button>
                                    </td>
                                    
                                    <td class="align-middle text-center text-nowrap">
                                        <button v-on:click="doiTrangThai(value)" v-if="value.tinh_trang == 1"
                                            class="btn btn-success">
                                            Hiển thị
                                        </button>
                                        <button v-on:click="doiTrangThai(value)" v-else class="btn btn-warning">
                                            Tạm ngừng
                                        </button>
                                    </td>
                                    <td class="text-center">
                                        <button v-on:click="Object.assign(edit_bai_viet, value)"
                                            class="btn btn-primary me-3" data-bs-toggle="modal"
                                            data-bs-target="#capNhatBaiVietModal">
                                            Cập Nhật
                                        </button>
                                        <button v-on:click="Object.assign(del_bai_viet, value)" class="btn btn-danger"
                                            data-bs-toggle="modal" data-bs-target="#xoaBaiVietModal">
                                            Xóa
                                        </button>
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
    <div class="modal fade" id="themMoiBaiVietModal" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Thêm mới Bài Viết</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12 mb-2">
                            <label class="form-label">Tên Bài Viết</label>
                            <input v-on:blur="checkSlug()" v-model="create.ten_bai_viet" type="text"
                                class="form-control" v-on:change="taoSlugDM()" />
                        </div>
                        <div class="col-md-12 mb-2">
                            <label class="form-label">Slug Bài Viết</label>
                            <input v-on:blur="checkSlug()" v-model="create.slug_bai_viet" type="email"
                                class="form-control" />
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 mb-2">
                            <label class="form-label">Hình ảnh</label>
                            <input v-model="create.hinh_anh" type="email" class="form-control" />
                        </div>
                        <div class="col-md-12 mb-2">
                            <label class="form-label">Nội Dung</label>
                            <input v-model="create.noi_dung" type="email" class="form-control" />
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 mb-2">
                            <label class="form-label">Mô tả </label>
                            <input v-model="create.mo_ta" type="text" class="form-control" />
                        </div>

                    </div>
                    <div class="row">

                        <div class="col-md-12">
                            <label> Tình Trạng</label>
                            <select v-model="create.tinh_trang" class="form-control mt-2">
                                <option value="1">Hiển thị</option>
                                <option value="0">Tạm ngừng</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Hủy
                    </button>
                    <button v-if="is_them_moi == 0" class="btn btn-danger" disabled>Thêm Mới</button>
                    <button v-else v-on:click="themMoiBaiViet()" type="button" class="btn btn-primary"
                        data-bs-dismiss="modal">
                        Thêm mới
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- modal cập nhật -->
    <div class="modal fade" id="capNhatBaiVietModal" tabindex="-1" aria-labelledby="exampleModalLabel"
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
                            <label class="form-label">Tên Bài Viết</label>
                            <input v-on:blur="checkSlug()" v-model="edit_bai_viet.ten_bai_viet" type="text"
                                class="form-control" v-on:change="taoSlugDM()" />
                        </div>
                        <div class="col-md-12 mb-2">
                            <label class="form-label">Slug Bài Viết</label>
                            <input v-on:blur="checkSlug()" v-model="edit_bai_viet.slug_bai_viet" type="email"
                                class="form-control" />
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 mb-2">
                            <label class="form-label">Hình ảnh</label>
                            <input v-model="edit_bai_viet.hinh_anh" type="email" class="form-control" />
                        </div>
                        <div class="col-md-12 mb-2">
                            <label class="form-label">Hình ảnh</label>
                            <input v-model="edit_bai_viet.noi_dung" type="email" class="form-control" />
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 mb-2">
                            <label class="form-label">Mô tả </label>
                            <input v-model="edit_bai_viet.mo_ta" type="text" class="form-control" />
                        </div>
                        <div class="col-md-12 mb-2">
                            <label class="form-label">Lịch trình</label>
                            <input v-model="edit_bai_viet.lich_trinh" type="text" class="form-control" />
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 mb-2">
                            <label class="form-label">Giá tour</label>
                            <input v-model="edit_bai_viet.gia_tour" type="text" class="form-control" />
                        </div>
                        <div class="col-md-12">
                            <label> Tình Trạng</label>
                            <select v-model="edit_bai_viet.tinh_trang" name="" id="" class="form-control mt-2">
                                <option value="1">Hiển thị</option>
                                <option value="0">Tạm ngừng</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Đóng
                    </button>
                    <button v-on:click="capNhatDanhSachTour()" type="button" class="btn btn-primary"
                        data-bs-dismiss="modal">
                        Lưu thay đổi
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- modal xóa -->
    <div class="modal fade" id="xoaBaiVietModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Xóa Bài Viết</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger border-0 bg-danger alert-dismissible fade show py-2">
                        <div class="d-flex align-items-center">
                            <div class="font-35 text-white">
                                <i class="bx bxs-message-square-x"></i>
                            </div>
                            <div class="ms-1">
                                <h6 class="mb-1 text-white">
                                    Bạn chắc chắc xóa bài viết
                                    <b>{{ del_bai_viet.ten_bai_viet }}</b> này chứ !!!
                                </h6>
                                <div class="text-white text-nowrap">
                                    <b>LƯU Ý !!!</b> Điều này không thể khôi phục khi ấn xác nhận
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Close
                    </button>
                    <button v-on:click="xoaBaiViet()" type="button" class="btn btn-danger" data-bs-dismiss="modal">
                        Xóa
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- modal mô tả -->
    <div class="modal fade" id="moTaModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel"></h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    {{ mo_ta_bai_viet.mo_ta }}
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Đóng
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- modal nội dung -->
    <div class="modal fade" id="noiDungModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel"></h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    {{ noi_dung_bai_viet.noi_dung }}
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

export default {
    data() {
        return {
            edit_bai_viet: {
                ten_bai_viet: "",
                hinh_anh: "",
                slug_bai_viet: "",
                mo_ta: "",
                noi_dung: "",
                tinh_trang: "",
            },
            del_bai_viet: {
                ten_bai_viet: "",
            },
            mo_ta_bai_viet: {
                mo_ta: "",
            },
            noi_dung_bai_viet: {
                noi_dung: "",
            },
            create: {
                ten_bai_viet: "",
                slug_bai_viet: "",
                hinh_anh: "",
                noi_dung: "",
                mo_ta: "",
                tinh_trang: "",
            },
            is_them_moi: 0,
            list: [],
            search: {},

        };
    },
    mounted() {
        this.loadData();
    },
    methods: {
        checkSlug() {
            axios
                .post("http://127.0.0.1:8000/api/admin/bai-viet/checkSlug", this.create, {
                    headers: {
                        Authorization: 'Bearer ' + localStorage.getItem("key_admin")
                    }
                })
                .then((res) => {
                    if (res.data.status) {
                        this.$toast.success(res.data.message);
                        this.is_them_moi = res.data.status;

                    } else {
                        this.$toast.error(res.data.message);

                    }

                })
        },
        taoSlugDM() {
            this.create.slug_bai_viet = this.toSluggg(this.create.ten_bai_viet)
            this.edit_bai_viet.slug_bai_viet = this.toSluggg(this.edit_bai_viet.ten_bai_viet)
        },
        toSluggg(title) {
            var slug = title.toLowerCase();
            //Đổi ký tự có dấu thành không dấu
            slug = slug.replace(/á|à|ả|ạ|ã|ă|ắ|ằ|ẳ|ẵ|ặ|â|ấ|ầ|ẩ|ẫ|ậ/gi, 'a');
            slug = slug.replace(/é|è|ẻ|ẽ|ẹ|ê|ế|ề|ể|ễ|ệ/gi, 'e');
            slug = slug.replace(/i|í|ì|ỉ|ĩ|ị/gi, 'i');
            slug = slug.replace(/ó|ò|ỏ|õ|ọ|ô|ố|ồ|ổ|ỗ|ộ|ơ|ớ|ờ|ở|ỡ|ợ/gi, 'o');
            slug = slug.replace(/ú|ù|ủ|ũ|ụ|ư|ứ|ừ|ử|ữ|ự/gi, 'u');
            slug = slug.replace(/ý|ỳ|ỷ|ỹ|ỵ/gi, 'y');
            slug = slug.replace(/đ/gi, 'd');
            //Xóa các ký tự đặt biệt
            slug = slug.replace(/\`|\~|\!|\@|\#|\||\$|\%|\^|\&|\*|\(|\)|\+|\=|\,|\.|\/|\?|\>|\<|\'|\"|\:|\;|_/gi, '');
            //Đổi khoảng trắng thành ký tự gạch ngang
            slug = slug.replace(/ /gi, "-");
            //Đổi nhiều ký tự gạch ngang liên tiếp thành 1 ký tự gạch ngang
            //Phòng trường hợp người nhập vào quá nhiều ký tự trắng
            slug = slug.replace(/\-\-\-\-\-/gi, '-');
            slug = slug.replace(/\-\-\-\-/gi, '-');
            slug = slug.replace(/\-\-\-/gi, '-');
            slug = slug.replace(/\-\-/gi, '-');
            //Xóa các ký tự gạch ngang ở đầu và cuối
            slug = '@' + slug + '@';
            slug = slug.replace(/\@\-|\-\@|\@/gi, '');
            return slug;
        },

        timKiem() {
            axios
                .post(
                    "http://127.0.0.1:8000/api/admin/bai-viet/tim-kiem",
                    this.search,
                    {
                        headers: {
                            Authorization: "Bearer " + localStorage.getItem("key_admin"),
                        },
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
                .post(
                    "http://127.0.0.1:8000/api/admin/bai-viet/change-status",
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
        capNhatDanhSachTour() {
            axios
                .post(
                    "http://127.0.0.1:8000/api/admin/bai-viet/update",
                    this.edit_bai_viet,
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
        xoaBaiViet() {
            axios
                .post(
                    "http://127.0.0.1:8000/api/admin/bai-viet/delete",
                    this.del_bai_viet,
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
        themMoiBaiViet() {
            axios
                .post(
                    "http://127.0.0.1:8000/api/admin/bai-viet/create",
                    this.create,
                    {
                        headers: {
                            Authorization: "Bearer " + localStorage.getItem("key_admin"),
                        },
                    }
                )
                .then((res) => {
                    console.log(res);
                    this.$toast.success(res.data.message);
                    this.loadData();
                    this.create = {
                        ten_bai_viet: "",
                        slug_bai_viet: "",
                        noi_dung: "",
                        hinh_anh: "",
                        mo_ta: "",
                        tinh_trang: "",
                    };
                });
        },
        loadData() {
            axios
                .get("http://127.0.0.1:8000/api/admin/bai-viet/data", {
                    headers: {
                        Authorization: "Bearer " + localStorage.getItem("key_admin"),
                    },
                })
                .then((res) => {
                    console.log(res);
                    this.list = res.data.data;
                });
        },
    },
};
</script>
<style></style>
