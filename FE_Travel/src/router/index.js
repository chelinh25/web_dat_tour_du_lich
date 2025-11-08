import { createRouter, createWebHistory } from "vue-router"; // cài vue-router: npm install vue-router@next --save
import checkLoginAdmin from "./checkLoginAdmin";
import checkLoginKhachHang from "./checkLoginKhachHang";
// import routes from './routes';
const routes = [
    {
        path : '/',
        component: ()=>import('../components/Admin/DangNhap/index.vue'),
        meta: { layout: 'blank' }

    },
    
    //Admin
    {
        path : '/admin/dang-ky',
        component: ()=>import('../components/Admin/DangKy/index.vue'),
        meta: { layout: 'blank' }

    },
    {
        path : '/admin/dang-nhap',
        component: ()=>import('../components/Admin/DangNhap/index.vue'),
        meta: { layout: 'blank' }

    },
    
    {
        path : '/admin/danh-sach-tour',
        component: ()=>import('../components/Admin/DanhSachTour/index.vue'),
        beforeEnter: checkLoginAdmin,
    },
    {
        path : '/admin/chuc-vu',
        component: ()=>import('../components/Admin/ChucVu/index.vue'),
        beforeEnter: checkLoginAdmin,
    },
    {
        path : '/admin/khach-hang',
        component: ()=>import('../components/Admin/KhachHang/index.vue'),
        beforeEnter: checkLoginAdmin,

    },
    {
        path : '/admin/tk-khach-hang',
        component: ()=>import('../components/Admin/TKKhachHang/index.vue'),
        beforeEnter: checkLoginAdmin,

    },
    {
        path : '/admin/nhan-vien',
        component: ()=>import('../components/Admin/NhanVien/index.vue'),
        beforeEnter: checkLoginAdmin,

    },
    {
        path : '/admin/diem-den',
        component: ()=>import('../components/Admin/DiemDen/index.vue'),
        beforeEnter: checkLoginAdmin,

    },
    {
        path : '/admin/dai-ly',
        component: ()=>import('../components/Admin/DaiLy/index.vue'),
        beforeEnter: checkLoginAdmin,

    },
    {
        path : '/admin/danh-gia',
        component: ()=>import('../components/Admin/DanhGia/index.vue'),
        beforeEnter: checkLoginAdmin,
    },
    {
        path : '/admin/ql-tour',
        component: ()=>import('../components/Admin/QuanLyTour/index.vue'),
        beforeEnter: checkLoginAdmin,
    },
    {
        path : '/admin/bai-viet',
        component: ()=>import('../components/Admin/BaiViet/index.vue'),
        beforeEnter: checkLoginAdmin,
    },
    {
        path : '/admin/huong-dan-vien',
        component: ()=>import('../components/Admin/HuongDanVien/index.vue'),
        beforeEnter: checkLoginAdmin,
    },
    {
        path : '/admin/thong-ke',
        component: ()=>import('../components/Admin/ThongKe/index.vue'),
        beforeEnter: checkLoginAdmin,
    },
    // Client
    {
        path : '/khach-hang/dang-ky',
        component: ()=>import('../components/Client/DangKy/index.vue'),
        meta: { layout: 'blank' }
    },
    {
        path : '/khach-hang/dang-nhap',
        component: ()=>import('../components/Client/DangNhap/index.vue'),
        meta: { layout: 'blank' }
    },
    {
        path : '/khach-hang/profile',
        component: ()=>import('../components/Client/Profile/index.vue'),
        meta: { layout: 'client' },
        beforeEnter: checkLoginKhachHang,
    },
    {
        path : '/khach-hang/lich-trinh',
        component: ()=>import('../components/Client/LichTrinh/index.vue'),
        meta: { layout: 'client' },
        beforeEnter: checkLoginKhachHang,
    },
    {
        path : '/khach-hang/danh-muc-tour',
        component: ()=>import('../components/Client/DanhMucTour/index.vue'),
        meta: { layout: 'client' },
        beforeEnter: checkLoginKhachHang,
    },
    {
        path : '/khach-hang/home-page',
        component: ()=>import('../components/Client/Home/index.vue'),
        meta: { layout: 'client' },
        beforeEnter: checkLoginKhachHang,
    },
    {
        path : '/khach-hang/chi-tiet-tour/:id_tour-:slug_tour',
        component: ()=>import('../components/Client/ChiTietTour/index.vue'),
        meta: { layout: 'client' },
        beforeEnter: checkLoginKhachHang,
    },
    {
        path : '/khach-hang/lien-he',
        component: ()=>import('../components/Client/LienHe/index.vue'),
        meta: { layout: 'client' },
        beforeEnter: checkLoginKhachHang,
    },
    {
        path : '/khach-hang/tour-pro',
        component: ()=>import('../components/Client/TourPro/index.vue'),
        meta: { layout: 'client' },
        beforeEnter: checkLoginKhachHang,
    },
    {
        path : '/khach-hang/tour-sieu-chat',
        component: ()=>import('../components/Client/TourSieuChat/index.vue'),
        meta: { layout: 'client' },
        beforeEnter: checkLoginKhachHang,
    },
    {
        path : '/khach-hang/bai-viet',
        component: ()=>import('../components/Client/BaiViet/index.vue'),
        meta: { layout: 'client' },
        beforeEnter: checkLoginKhachHang,
    },
    {
        path : '/khach-hang/chi-tiet-bai-viet/:id_bai_viet-:slug_bai_viet',
        component: ()=>import('../components/Client/ChiTietBaiViet/index.vue'),
        meta: { layout: 'client' },
        beforeEnter: checkLoginKhachHang,
    },
    //home
    {
        path : '/danh-muc-tour',
        component: ()=>import('../components/HomePage/DanhMucTour/index.vue'),
        meta: { layout: 'home' }
    },
    {
        path : '/home-page',
        component: ()=>import('../components/HomePage/Home/index.vue'),
        meta: { layout: 'home' }
    },
    {
        path : '/chi-tiet-tour/:id_tour-:slug_tour',
        component: ()=>import('../components/HomePage/ChiTietTour/index.vue'),
        meta: { layout: 'home' }
    },
    {
        path : '/lien-he',
        component: ()=>import('../components/HomePage/LienHe/index.vue'),
        meta: { layout: 'home' }
    },
    {
        path : '/tour-pro',
        component: ()=>import('../components/HomePage/TourPro/index.vue'),
        meta: { layout: 'home' }
    },
    {
        path : '/tour-sieu-chat',
        component: ()=>import('../components/HomePage/TourSieuChat/index.vue'),
        meta: { layout: 'home' }
    },
    {
        path : '/bai-viet/',
        component: ()=>import('../components/HomePage/BaiViet/index.vue'),
        meta: { layout: 'home' }
    },
    {
        path : '/chi-tiet-bai-viet/:id_bai_viet-:slug_bai_viet',
        component: ()=>import('../components/HomePage/ChiTietBaiViet/index.vue'),
        meta: { layout: 'home' }
    },
]

const router = createRouter({
    history: createWebHistory(),
    routes: routes
})

export default router