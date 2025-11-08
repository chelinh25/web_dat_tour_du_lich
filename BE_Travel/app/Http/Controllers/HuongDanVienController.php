<?php

namespace App\Http\Controllers;

use App\Http\Requests\HuongDanVienRequest;
use App\Http\Requests\updateHuongDanVienRequest;
use App\Models\HuongDanVien;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HuongDanVienController extends Controller
{
    public function store(HuongDanVienRequest $request)
    {
        HuongDanVien::create([
            'ho_va_ten' =>$request->ho_va_ten,
            'email' =>$request->email,
            'password'  =>$request->password,
            'ngon_ngu'  =>$request->ngon_ngu,
            'so_dien_thoai' =>$request->so_dien_thoai,
            'tinh_trang'    =>$request->tinh_trang,
        ]);
        return response()->json([
            'status'  => 1,
            'message' => 'Đã thêm mới Hướng dẫn viên ' . $request->ho_va_ten . 'thành công.'
        ]);
    }
    public function getData()
    {
        $data = HuongDanVien::get();
        return response()->json([
            'data' => $data
        ]);
    }
    public function destroy(Request $request)
    {
        HuongDanVien::where('id', $request->id)->delete();
        return response()->json([
            'status'    =>  1,
            'message'   =>  'Đã xóa Hướng dẫn viên ' . $request->ho_va_ten . ' thành công'
        ]);
    }
    public function update(updateHuongDanVienRequest $request)
    {
       HuongDanVien::where('id', $request->id)->update([
            'ho_va_ten' =>$request->ho_va_ten,
            'email' =>$request->email,
            'password'  =>$request->password,
            'ngon_ngu'  =>$request->ngon_ngu,
            'so_dien_thoai' =>$request->so_dien_thoai,
            'tinh_trang'    =>$request->tinh_trang,
        ]);
        return response()->json([
            'status' => 1,
            'message' => 'Đã cập nhật Hướng dẫn viên ' . $request->ho_va_ten . 'thành công.'
        ]);
    }
    public function search(Request $request)
    {
        $noi_dung = '%' . $request->noi_dung . '%';

        $data = HuongDanVien::where('ho_va_ten', 'like', $noi_dung)->get();

        return response()->json([
            'data' => $data
        ]);
    }
    public function changeStatus(Request $request)
    {
        $huongdanvien = HuongDanVien::where('id', $request->id)->first();

        if ($huongdanvien->tinh_trang == 1) {
            $huongdanvien->tinh_trang = 0;
            $huongdanvien->save();
        } else {
            $huongdanvien->tinh_trang = 1;
            $huongdanvien->save();
        }
        return response()->json([
            'status'    =>  true,
            'message'   =>  'Bạn đã cập nhật hướng đãn ' . $request->ho_va_ten . ' thành công'
        ]);
    }
    public function login(Request $request)
    {
        $user = HuongDanVien::where('email', $request->email)
                              ->where('password', $request->password)
                              ->first();
            if($user){
                return response()->json([
                    'status'    => 1,
                    'message'   => 'Đăng nhập thành công',
                    'key'       => $user->createToKen('key_admin')->plainTextToken,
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

        if($user && $user instanceof \App\Models\HuongDanVien )  {
            return response()->json([
                'status' => 1,
            ]);
        }
    }
    public function dangKy(Request $request)
    {


        $huongdanvien = HuongDanVien::create([

            'email'             => $request->email,
            'so_dien_thoai'     => $request->so_dien_thoai,
            'ho_va_ten'         => $request->ho_va_ten,
            'password'          => $request->password,

        ]);

        $huongdanvien['ho_va_ten']  = $request->ho_va_ten;




        return response()->json([
            'status' => true,
            'message' => "Đăng Kí Tài Khoản Thành Công!"
        ]);
    }

    public function logout(Request $request)
    {

    }
}
