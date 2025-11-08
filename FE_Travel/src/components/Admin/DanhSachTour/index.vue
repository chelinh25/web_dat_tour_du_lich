<template>
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h5>Danh Sách Tour</h5>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#themMoiDanhSachTourModal">
                        <i class="fa-solid fa-user-plus"></i> Thêm mới tour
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
                                <th>Tên Tour</th>
                                <th>Slug Tour</th>
                                <th>Mô tả</th>
                                <th>Điểm Khởi Hành</th>
                                <th>Lịch trình</th>
                                <th>Giá Tour</th>
                                <th>Tình trạng</th>
                                <th>Loại Tour</th>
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
                                    <td>{{ value.ten_tour }}</td>
                                    <td>{{ value.slug_tour }}</td>
                                    <td class="text-center">
                                        <button v-on:click="Object.assign(mo_ta_du_lich, value)" class="btn"
                                            data-bs-toggle="modal" data-bs-target="#moTaModal">
                                            <i class="fa-solid fa-circle-info"></i>
                                        </button>
                                    </td>
                                    <td class="text-center">{{ value.khoi_hanh }}</td>
                                    <td class="text-center">{{ value.lich_trinh }}</td>
                                    <td class="text-center">{{ value.gia_tour }}</td>
                                    <td class="align-middle text-center text-nowrap">
                                        <button v-on:click="doiTrangThai(value)" v-if="value.tinh_trang == 1"
                                            class="btn btn-success">
                                            Hiển thị
                                        </button>
                                        <button v-on:click="doiTrangThai(value)" v-else class="btn btn-warning">
                                            Tạm ngừng
                                        </button>
                                    </td>
                                    <td>
                                        <div class="btn-group-vertical" role="group"
                                            aria-label="Vertical radio toggle button group">
                                            <button v-on:click="chuyenTour('is_pro', value.id)" v-if="value.is_pro ==1" class=" btn btn-primary text-nowrap mb-2" >Tour Pro</button>
                                            <button v-on:click="chuyenTour('is_pro', value.id)" v-else class=" btn btn-outline-primary text-nowrap mb-2" >Tour Pro</button>
                                            <button v-on:click="chuyenTour('is_sieu_chat', value.id)" v-if="value.is_sieu_chat ==1" class=" btn btn-info text-nowrap mb-2" >Tour Siêu Chất</button>
                                            <button v-on:click="chuyenTour('is_sieu_chat', value.id)" v-else class=" btn btn-outline-info text-nowrap mb-2" >Tour Siêu Chất</button>
                                            <button v-on:click="chuyenTour('is_bth', value.id)" v-if="value.is_bth ==1" class=" btn btn-secondary text-nowrap mb-2" >Tour Bình Thường</button>
                                            <button v-on:click="chuyenTour('is_bth', value.id)" v-else class=" btn btn-outline-secondary text-nowrap mb-2" >Tour Bình Thường</button>

                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <button v-on:click="Object.assign(edit_danh_sach_tour, value)"
                                            class="btn btn-primary me-3" data-bs-toggle="modal"
                                            data-bs-target="#capNhatDanhSachTourModal">
                                            Cập Nhật
                                        </button>
                                        <button v-on:click="Object.assign(del_danh_sach_tour, value)"
                                            class="btn btn-danger" data-bs-toggle="modal"
                                            data-bs-target="#xoaDanhSachTourModal">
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
    <div class="modal fade" id="themMoiDanhSachTourModal" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Thêm mới tour</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12 mb-2">
                            <label class="form-label">Tên tour</label>
                            <input v-on:blur="checkSlug()" v-model="create.ten_tour" type="text" class="form-control" v-on:change="taoSlugDM()" />
                        </div>
                        <div class="col-md-12 mb-2">
                            <label class="form-label">Slug tour</label>
                            <input v-on:blur="checkSlug()" v-model="create.slug_tour" type="email" class="form-control" />
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 mb-2">
                            <label class="form-label">Hình ảnh</label>
                            <input v-model="create.hinh_anh" type="email" class="form-control" />
                        </div>
                        <div class="col-md-12 mb-2">
                            <label class="form-label">Khởi Hành</label>
                            <input v-model="create.khoi_hanh" type="email" class="form-control" />
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 mb-2">
                            <label class="form-label">Mô tả </label>
                            <input v-model="create.mo_ta" type="text" class="form-control" />
                        </div>
                        <div class="col-md-12 mb-2">
                            <label class="form-label">Lịch trình</label>
                            <input v-model="create.lich_trinh" type="text" class="form-control" />
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 mb-2">
                            <label class="form-label">Giá tour</label>
                            <input v-model="create.gia_tour" type="text" class="form-control" />
                        </div>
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
                    <button v-else v-on:click="themMoiDanhSachTour()" type="button" class="btn btn-primary"
                        data-bs-dismiss="modal">
                        Thêm mới
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- modal cập nhật -->
    <div class="modal fade" id="capNhatDanhSachTourModal" tabindex="-1" aria-labelledby="exampleModalLabel"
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
                            <label class="form-label">Tên tour</label>
                            <input  v-on:blur="checkSlug()" v-model="edit_danh_sach_tour.ten_tour" type="text" class="form-control" v-on:change="taoSlugDM()" />
                        </div>
                        <div class="col-md-12 mb-2">
                            <label class="form-label">Slug Tour</label>
                            <input v-on:blur="checkSlug()" v-model="edit_danh_sach_tour.slug_tour" type="email" class="form-control" />
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 mb-2">
                            <label class="form-label">Hình ảnh</label>
                            <input v-model="edit_danh_sach_tour.hinh_anh" type="email" class="form-control" />
                        </div>
                        <div class="col-md-12 mb-2">
                            <label class="form-label">Khởi Hành</label>
                            <input v-model="edit_danh_sach_tour.khoi_hanh" type="email" class="form-control" />
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 mb-2">
                            <label class="form-label">Mô tả </label>
                            <input v-model="edit_danh_sach_tour.mo_ta" type="text" class="form-control" />
                        </div>
                        <div class="col-md-12 mb-2">
                            <label class="form-label">Lịch trình</label>
                            <input v-model="edit_danh_sach_tour.lich_trinh" type="text" class="form-control" />
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 mb-2">
                            <label class="form-label">Giá tour</label>
                            <input v-model="edit_danh_sach_tour.gia_tour" type="text" class="form-control" />
                        </div>
                        <div class="col-md-12">
                            <label> Tình Trạng</label>
                            <select v-model="edit_danh_sach_tour.tinh_trang" name="" id="" class="form-control mt-2">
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
    <div class="modal fade" id="xoaDanhSachTourModal" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Xóa Tour</h5>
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
                                    Bạn chắc chắc xóa Tour
                                    <b>{{ del_danh_sach_tour.ten_tour }}</b> này chứ !!!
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
                    <button v-on:click="xoaDanhSachTour()" type="button" class="btn btn-danger" data-bs-dismiss="modal">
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
                    {{ mo_ta_du_lich.mo_ta }}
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
            edit_danh_sach_tour: {
                ten_tour: "",
                hinh_anh: "",
                slug_tour: "",
                mo_ta: "",
                khoi_hanh: "",
                lich_trinh: "",
                gia_tour: "",
                tinh_trang: "",
            },
            del_danh_sach_tour: {
                ten_tour: "",
            },
            mo_ta_du_lich: {
                mo_ta: "",
            },
            create: {
                ten_tour: "",
                slug_tour: "",
                hinh_anh: "",
                khoi_hanh: "",
                mo_ta: "",
                lich_trinh: "",
                gia_tour: "",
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
            .post("http://127.0.0.1:8000/api/admin/danh-sach-tour/checkSlug", this.create, {
                    headers: {
                        Authorization: 'Bearer ' + localStorage.getItem("key_admin")
                    }
                })
            .then((res) => {
               if(res.data.status) {
                this.$toast.success(res.data.message);
                  this.is_them_moi = res.data.status;
                  
               } else {
                this.$toast.error(res.data.message);
                  
               }
               
            })
      },
      taoSlugDM() {
         this.create.slug_tour = this.toSluggg(this.create.ten_tour)
         this.edit_danh_sach_tour.slug_tour = this.toSluggg(this.edit_danh_sach_tour.ten_tour)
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
        chuyenTour(type, tourId) {
            const payload = {
                id: tourId, // ID của tour cần thay đổi
                type: type, // Loại tour mới: 'is_bth', 'is_pro', 'is_sieu_chat'
            };

            axios
                .post("http://127.0.0.1:8000/api/admin/danh-sach-tour/chuyen-type-tour", payload, {
                    headers: {
                        Authorization: "Bearer " + localStorage.getItem("key_admin"),
                    },
                })
                .then((res) => {
                    if (res.data.status) {
                        this.$toast.success(res.data.message);
                        this.loadData();
                    } else {
                        this.$toast.error(res.data.message);
                    }
                })
                .catch((error) => {
                    this.$toast.error("Có lỗi xảy ra. Vui lòng thử lại!");
                    console.error(error);
                });
        },
        timKiem() {
            axios
                .post(
                    "http://127.0.0.1:8000/api/admin/danh-sach-tour/tim-kiem",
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
                    "http://127.0.0.1:8000/api/admin/danh-sach-tour/change-status",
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
                    "http://127.0.0.1:8000/api/admin/danh-sach-tour/update",
                    this.edit_danh_sach_tour,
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
        xoaDanhSachTour() {
            axios
                .post(
                    "http://127.0.0.1:8000/api/admin/danh-sach-tour/delete",
                    this.del_danh_sach_tour,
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
        themMoiDanhSachTour() {
            axios
                .post(
                    "http://127.0.0.1:8000/api/admin/danh-sach-tour/create",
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
                        ten_tour: "",
                        slug_tour: "",
                        khoi_hanh: "",
                        hinh_anh: "",
                        mo_ta: "",
                        lich_trinh: "",
                        gia_tour: "",
                        tinh_trang: "",
                    };
                });
        },
        loadData() {
            axios
                .get("http://127.0.0.1:8000/api/admin/danh-sach-tour/data", {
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
