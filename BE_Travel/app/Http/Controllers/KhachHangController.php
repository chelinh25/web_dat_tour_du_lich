<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateKhachHangRequest;
use App\Http\Requests\DeleteKhachHangRequest;
use App\Http\Requests\KhachHangDangKyRequest;
use App\Http\Requests\KhachHangDangNhapRequest;
use App\Http\Requests\upDateKhachHangRequest;
use App\Models\KhachHang;
use App\Models\TaiKhoanKhachHang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;

class KhachHangController extends Controller
{
    public function store(CreateKhachHangRequest $request)
    {
        KhachHang::create([
            'ho_va_ten' =>$request->ho_va_ten,
            'email' =>$request->email,
            'ghi_chu'  =>$request->ghi_chu,
            'so_dien_thoai' =>$request->so_dien_thoai,
            'ngay_sinh' =>$request->ngay_sinh,
            'cccd' =>$request->cccd,
            'gioi_tinh' =>$request->gioi_tinh,
            'quoc_tich' =>$request->quoc_tich,
        ]);
        return response()->json([
            'status'  => 1,
            'message' => 'Đã thêm mới Khách hàng ' . $request->ho_va_ten . ' thành công.'
        ]);
    }
    public function getData(){
        $data =KhachHang::get();
        return response()->json([
            'data' => $data
        ]);
    }
    public function destroy(DeleteKhachHangRequest $request)
    {
        KhachHang::where('id', $request->id)->delete();
        return response()->json([
            'status'    =>  1,
            'message'   =>  'Đã xóa khách hàng ' . $request->ho_va_ten . ' thành công'
        ]);
    }
    public function update(upDateKhachHangRequest $request)
    {
        KhachHang::where('id', $request->id)->update([
            'ho_va_ten' =>$request->ho_va_ten,
            'email' =>$request->email,
            'ghi_chu'  =>$request->ghi_chu,
            'so_dien_thoai' =>$request->so_dien_thoai,
            'ngay_sinh' =>$request->ngay_sinh,
            'cccd' =>$request->cccd,
            'gioi_tinh' =>$request->gioi_tinh,
            'quoc_tich' =>$request->quoc_tich,
        ]);
        return response()->json([
            'status' => 1,
            'message' => 'Đã cập nhật Khách hàng ' . $request->ho_va_ten . ' thành công!'
        ]);
    }
    public function search(Request $request)
    {
        $noi_dung = '%' . $request->noi_dung . '%';

        $data = KhachHang::where('ten_tour', 'like', $noi_dung)->get();

        return response()->json([
            'data' => $data
        ]);
    }
    


}
