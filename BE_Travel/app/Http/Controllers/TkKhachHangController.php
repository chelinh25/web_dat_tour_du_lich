<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateTaiKhoanKhachHangRequest;
use App\Http\Requests\DangKyTaiKhoanKhachHangRequest;
use App\Http\Requests\DeleteTaiKhoanKhachHangRequest;
use App\Http\Requests\UpdateTaiKhoanKhachHangRequest;
use App\Mail\MasterMail;
use App\Models\KhachHang;
use App\Models\TaiKhoanKhachHang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
class TkKhachHangController extends Controller
{
    public function store(CreateTaiKhoanKhachHangRequest $request)
    {
        TaiKhoanKhachHang::create([
            'ho_va_ten'     => $request->ho_va_ten,
            'email'         => $request->email,
            'ngay_sinh'         => $request->ngay_sinh,
            'password'      => $request->password,
            'so_dien_thoai' => $request->so_dien_thoai,
            'ngay_sinh'     => $request->ngay_sinh,
        ]);
        return response()->json([
            'status'  => 1,
            'message' => 'Bạn Đăng Ký Tài Khoản  ' . $request->email . '  Thành Công'
        ]);
    }
    public function getData()
    {
        $data = TaiKhoanKhachHang::get();
        return response()->json([
            'data' => $data
        ]);
    }
    public function destroy(DeleteTaiKhoanKhachHangRequest $request)
    {
        TaiKhoanKhachHang::where('id', $request->id)->delete();
        return response()->json([
            'status'    =>  1,
            'message'   =>  'Đã xóa khách hàng ' . $request->ten_khoa_hoc . ' thành công'
        ]);
    }
    public function update(UpdateTaiKhoanKhachHangRequest $request)
    {
        TaiKhoanKhachHang::where('id', $request->id)->update([
            'ho_va_ten'     => $request->ho_va_ten,
            'ngay_sinh'         => $request->ngay_sinh,
            'email'         => $request->email,
            'password'      => $request->password,
            'so_dien_thoai' => $request->so_dien_thoai,
            'ngay_sinh'     => $request->ngay_sinh,
        ]);
        return response()->json([
            'status'    =>  1,
            'message'   =>  'Đã cập nhật khách hàng ' . $request->ten_khoa_hoc . ' thành công'
        ]);
    }
    public function changeStatus(Request $request)
    {
        $khachHang = TaiKhoanKhachHang::where('id', $request->id)->first();

        if ($khachHang->is_block == 1) {
            $khachHang->is_block = 0;
            $khachHang->save();
        } else {
            $khachHang->is_block = 1;
            $khachHang->save();
        }
        return response()->json([
            'status'    =>  true,
            'message'   =>  'Bạn đã cập nhật khách hàng ' . $request->ho_va_ten . ' thành công'
        ]);
    }
    public function search(Request $request)
    {
        $noi_dung = '%' . $request->noi_dung . '%';

        $data = TaiKhoanKhachHang::where('ho_va_ten', 'like', $noi_dung)
                        ->orwhere('email', 'like', $noi_dung)
                        ->orwhere('so_dien_thoai', 'like', $noi_dung)
                        ->get();

        return response()->json([
            'data' => $data
        ]);
    }
    public function updateProfile(Request $request)
    {
        $tai_khoan_dang_dang_nhap   = Auth::guard('sanctum')->user();
        $check = TaiKhoanKhachHang::where('id', $tai_khoan_dang_dang_nhap->id)->update([
            'email'         => $request->email,
            'so_dien_thoai' => $request->so_dien_thoai,
            'ho_va_ten'     => $request->ho_va_ten,
        ]);

        if($check) {
            return response()->json([
                'status'    =>  true,
                'message'   =>  'Cập nhật profile thành công'
            ]);
        } else {
            return response()->json([
                'status'    =>  false,
                'message'   =>  'Cập nhật thất bại'
            ]);
        }
    }
    public function getDataProfile()
    {
        $data   = Auth::guard('sanctum')->user();
        return response()->json([
            'data'    =>  $data
        ]);
    }
    public function login(Request $request)
    {
        $user = TaiKhoanKhachHang::where('email', $request->email)
                                    ->where('password', $request->password)
                                    ->first();
            if($user){
                return response()->json([
                    'status'    => 1,
                    'message'   => 'Đăng nhập thành công',
                    'key'       => $user->createToKen('key_khach_hang')->plainTextToken,

                ]);
            }
            else{
                return response()->json([
                    'status'    => 0,
                    'message'   => 'Tài khoản hoặc mật khẩu không đúng'
                ]);
            }
    }
    public function checkLogin(Request $request)
    {
        $user = Auth::guard('sanctum')->user();

        if($user && $user instanceof \App\Models\TaiKhoanKhachHang )  {
            return response()->json([
                'status' => 1,
            ]);
        }
    }
    public function dangKy(DangKyTaiKhoanKhachHangRequest $request)
    {
        $khachHang = TaiKhoanKhachHang::create([
            'email'             => $request->email,
            'so_dien_thoai'     => $request->so_dien_thoai,
            'ho_va_ten'         => $request->ho_va_ten,
            'ngay_sinh'         => $request->ngay_sinh,
            'password'          => $request->password,
        ]);

        $data['ho_va_ten']  = $request->ho_va_ten;
        return response()->json([
            'status' => true,
            'message' => "Đăng Kí Tài Khoản Thành Công!"
        ]);
    }
    public function logout(Request $request)
    {

        Auth::logout();
       
        return response()->json([
            'status' => true,
            'message' => 'Đăng xuất thành công'
        ]);
    }

}
