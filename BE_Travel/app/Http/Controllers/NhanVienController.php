<?php

namespace App\Http\Controllers;

use App\Http\Requests\DangKyNhanVienRequest;
use App\Http\Requests\DeleteNhanVienRequest;
use App\Http\Requests\NhanVienRequest;
use App\Http\Requests\upDateNhanVienRequest;
use App\Mail\MasterMail;
use App\Models\NhanVien;
use App\Models\PhanQuyen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class NhanVienController extends Controller
{
    public function store(NhanVienRequest $request)
    {
        NhanVien::create([
            'id_chuc_vu'    =>$request->id_chuc_vu,
            'ho_va_ten'     =>$request->ho_va_ten,
            'email'         =>$request->email,
            'password'      =>$request->password,
            'so_dien_thoai' =>$request->so_dien_thoai,
        ]);
        return response()->json([
            'status'  => 1,
            'message' => 'Đã thêm mới nhân viên '.$request->ho_va_ten.' thành công.'
        ]);
    }
    public function getData()
    {$id_chuc_nang = 1;
        $user_login = Auth::guard('sanctum')->user();
        if($user_login && $user_login instanceof \App\Models\NhanVien )  {
            $check = PhanQuyen::where('id_chuc_vu', $user_login->id_chuc_vu)->where('id_chuc_nang', $id_chuc_nang)->first();

            if (!$check) {
                return response()->json([
                    'status'    =>  false,
                    'message'   =>  'Bạn không có quyền sử dụng chức năng này!'
                ]);
            }

            $data =NhanVien::get();
            return response()->json([
                'data' => $data
            ]);
        } else {
            return response()->json([
                'status'    =>  false,
                'message'   =>  'Bạn không có quyền sử dụng chức năng này!'
            ]);
        }
    }
    public function destroy(DeleteNhanVienRequest $request)
    {
        NhanVien::where('id', $request->id)->delete();
        return response()->json([
            'status'    =>  1,
            'message'   =>  'Đã xóa khách nhân viên'.$request->ho_va_ten.' thành công'
        ]);
    }
    public function update(upDateNhanVienRequest $request)
    {
        NhanVien::where('id', $request->id)->update([
            'id_chuc_vu'    =>$request->id_chuc_vu,
            'ho_va_ten'     =>$request->ho_va_ten,
            'email'         =>$request->email,
            'so_dien_thoai' =>$request->so_dien_thoai,
        ]);
        return response()->json([
            'status' => 1,
            'message' => 'Đã cập nhật nhân viên'.$request->ho_va_ten.' thành công!'
        ]);
    }
    public function search(Request $request)
    {
        $noi_dung = '%' . $request->noi_dung . '%';

        $data = NhanVien::where('ho_va_ten', 'like', $noi_dung)->get();

        return response()->json([
            'data' => $data
        ]);
    }
    public function login(Request $request)
    {
        $user = NhanVien::where('email', $request->email)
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

        if($user && $user instanceof \App\Models\NhanVien )  {
            return response()->json([
                'status' => 1,
            ]);
        }
    }
    public function dangKy(DangKyNhanVienRequest $request)
    {
        $nhan_vien = NhanVien::create([
            'email'             => $request->email,
            'so_dien_thoai'     => $request->so_dien_thoai,
            'ho_va_ten'         => $request->ho_va_ten,
            'password'          => $request->password,

        ]);

        $data['ho_va_ten']  = $request->ho_va_ten;

        return response()->json([
            'status' => true,
            'message' => "Đăng Kí Tài Khoản Thành Công!",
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
