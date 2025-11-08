<?php

use App\Http\Controllers\BaiVietController;
use App\Http\Controllers\ChucNangController;
use App\Http\Controllers\ChucVuController;
use App\Http\Controllers\DaiLyController;
use App\Http\Controllers\DanhGiaController;
use App\Http\Controllers\DanhSachTourController;
use App\Http\Controllers\DiemDenController;
use App\Http\Controllers\HuongDanVienController;
use App\Http\Controllers\KhachHangController;
use App\Http\Controllers\LienHeController;
use App\Http\Controllers\NhanVienController;
use App\Http\Controllers\PhanQuyenController;
use App\Http\Controllers\QLDatTourController;
use App\Http\Controllers\ThongKeController;
use App\Http\Controllers\TkKhachHangController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


//DanhSachTour
Route::post('/admin/danh-sach-tour/create', [DanhSachTourController::class, 'store']);
Route::post('/admin/danh-sach-tour/delete', [DanhSachTourController::class, 'destroy']);
Route::post('/admin/danh-sach-tour/update', [DanhSachTourController::class, 'update']);
Route::get('/admin/danh-sach-tour/data', [DanhSachTourController::class, 'getData']);
Route::post('/admin/danh-sach-tour/change-status', [DanhSachTourController::class, 'changeStatus']);
Route::post('/admin/danh-sach-tour/tim-kiem', [DanhSachTourController::class, 'search']);
Route::post('/admin/danh-sach-tour/chuyen-type-tour', [DanhSachTourController::class, 'updateTourType']);
Route::post('/admin/danh-sach-tour/checkSlug', [DanhSachTourController::class, 'checkSlug']);
Route::post('/admin/danh-muc-tour/data-open', [DanhSachTourController::class, 'getDataOpen']);
Route::post('/admin/danh-muc-tour/data-open-pro', [DanhSachTourController::class, 'getDataPro']);
Route::post('/admin/danh-muc-tour/data-open-sieu-chat', [DanhSachTourController::class, 'getDataSieuChat']);
Route::post('/admin/danh-muc-tour/data-open-bth', [DanhSachTourController::class, 'getDataBth']);
Route::get('/chi-tiet-tour/{id}', [DanhSachTourController::class, 'getDataTour']);

//Quản lý đặt Tour
Route::get('/admin/ql-dat-tour/data', [QLDatTourController::class, 'getData']);
Route::post('/khach-hang/ql-dat-tour/create', [QLDatTourController::class, 'store']);
Route::post('/khach-hang/ql-dat-tour/chon-huong-dan-tour', [QLDatTourController::class, 'updateLanguageType']);
//Hướng Dẫn Viên
Route::post('/admin/huong-dan-vien/create', [HuongDanVienController::class, 'store']);
Route::post('/admin/huong-dan-vien/delete', [HuongDanVienController::class, 'destroy']);
Route::post('/admin/huong-dan-vien/update', [HuongDanVienController::class, 'update']);
Route::get('/admin/huong-dan-vien/data', [HuongDanVienController::class, 'getData']);
Route::post('/admin/huong-dan-vien/change-status', [HuongDanVienController::class, 'changeStatus']);
Route::post('/admin/huong-dan-vien/tim-kiem', [HuongDanVienController::class, 'search']);
//Bài Viết
Route::post('/admin/bai-viet/create', [BaiVietController::class, 'store']);
Route::post('/admin/bai-viet/delete', [BaiVietController::class, 'destroy']);
Route::post('/admin/bai-viet/update', [BaiVietController::class, 'update']);
Route::get('/admin/bai-viet/data', [BaiVietController::class, 'getData']);
Route::post('/admin/bai-viet/change-status', [BaiVietController::class, 'changeStatus']);
Route::post('/admin/bai-viet/tim-kiem', [BaiVietController::class, 'search']);
Route::post('/admin/bai-viet/checkSlug', [BaiVietController::class, 'checkSlug']);
Route::post('/admin/bai-viet/data-open', [BaiVietController::class, 'getDataOpen']);
Route::get('/chi-tiet-bai-viet/{id}', [BaiVietController::class, 'getDataBaiViet']);

//Khách Hàng
Route::post('/admin/khach-hang/create', [KhachHangController::class, 'store']);
Route::post('/admin/khach-hang/delete', [KhachHangController::class, 'destroy']);
Route::post('/admin/khach-hang/update', [KhachHangController::class, 'update']);
Route::post('/admin/khach-hang/tim-kiem', [KhachHangController::class, 'search']);
Route::get('/admin/khach-hang/data', [KhachHangController::class, 'getData']);


//Tài Khoản Khách Hàng
Route::post('/admin/tk-khach-hang/delete', [TkKhachHangController::class, 'destroy']);
Route::post('/admin/tk-khach-hang/update', [TkKhachHangController::class, 'update']);
Route::post('/admin/tk-khach-hang/create', [TkKhachHangController::class, 'store']);
Route::post('/admin/tk-khach-hang/tim-kiem', [TkKhachHangController::class, 'search']);
Route::get('/admin/tk-khach-hang/data', [TkKhachHangController::class, 'getData']);
Route::post('/admin/tk-khach-hang/change-status', [TkKhachHangController::class, 'changeStatus']);
Route::get('/tk-khach-hang/profile/data', [TkKhachHangController::class, 'getDataProfile']);
Route::post('/tk-khach-hang/profile/update', [TkKhachHangController::class, 'updateProfile']);
Route::post('/khach-hang/dang-nhap', [TkKhachHangController::class, 'login']);
Route::post('/khach-hang/dang-ky', [TkKhachHangController::class, 'dangKy']);
Route::get('/tk-khach-hang/check-login', [TkKhachHangController::class, 'checkLogin']);
Route::post('/tk-khach-hang/dang-xuat', [TkKhachHangController::class, 'logout']);
Route::post('/tk-khach-hang/tim-kiem', [TkKhachHangController::class, 'TkSearch']);

//Điểm Đến
Route::post('/admin/diem-den/create', [DiemDenController::class, 'store']);
Route::post('/admin/diem-den/delete', [DiemDenController::class, 'destroy']);
Route::post('/admin/diem-den/update', [DiemDenController::class, 'update']);
Route::get('/admin/diem-den/data', [DiemDenController::class, 'getData']);
Route::post('/admin/diem-den/change-status', [DiemDenController::class, 'changeStatus']);
Route::post('/admin/diem-den/tim-kiem', [DiemDenController::class, 'search']);

//Nhân viên
Route::post('/admin/nhan-vien/create', [NhanVienController::class, 'store']);
Route::post('/admin/nhan-vien/delete', [NhanVienController::class, 'destroy']);
Route::post('/admin/nhan-vien/update', [NhanVienController::class, 'update']);
Route::get('/admin/nhan-vien/data', [NhanVienController::class, 'getData']);
Route::post('/admin/nhan-vien/tim-kiem', [NhanVienController::class, 'search']);
Route::post('/admin/dang-nhap', [NhanVienController::class, 'login']);
Route::post('/admin/dang-ky', [NhanVienController::class, 'dangKy']);
Route::get('/admin/nhan-vien/check-login', [NhanVienController::class, 'checkLogin']);
Route::post('/admin/dang-xuat', [NhanVienController::class, 'logout']);

//Liên hệ
Route::post('/lien-he/create', [LienHeController::class, 'store']);
Route::get('/lien-he/data', [LienHeController::class, 'getData']);

//Đánh Giá
Route::get('/admin/danh-gia/data', [DanhGiaController::class, 'getData']);
Route::post('/danh-gia/data-open', [DanhGiaController::class, 'getDataOpen']);
Route::post('/admin/danh-gia/change-status', [DanhGiaController::class, 'changeStatus']);
Route::post('/admin/danh-gia/delete', [DanhGiaController::class, 'destroy']);

//Đại lý
Route::post('/admin/dai-ly/create', [DaiLyController::class, 'store']);
Route::get('/admin/dai-ly/data', [DaiLyController::class, 'getData']);
Route::post('/admin/dai-ly/delete', [DaiLyController::class, 'destroy']);
Route::post('/admin/dai-ly/update', [DaiLyController::class, 'update']);
Route::post('/admin/dai-ly/change-status', [DaiLyController::class, 'changeStatus']);
Route::post('/admin/dai-ly/tim-kiem', [DaiLyController::class, 'search']);

//Chức vụ
Route::get('/admin/chuc-vu/data', [ChucVuController::class, 'getData']);
Route::post('/admin/chuc-vu/create', [ChucVuController::class, 'store']);
Route::post('/admin/chuc-vu/delete', [ChucVuController::class, 'destroy']);
Route::post('/admin/chuc-vu/update', [ChucVuController::class, 'update']);

//Chức năng
Route::get('/admin/chuc-nang/data', [ChucNangController::class, 'getData']);
//Phân quyền
Route::post('/admin/phan-quyen/data', [PhanQuyenController::class, 'getData']);
Route::post('/admin/phan-quyen/phan-quyen', [PhanQuyenController::class, 'PhanQuyen']);

//Thống kê
Route::post('/admin/thong-ke-1', [ThongKeController::class, 'thongKe1']);


