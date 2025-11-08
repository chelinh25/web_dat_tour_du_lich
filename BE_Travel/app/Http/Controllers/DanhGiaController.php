<?php

namespace App\Http\Controllers;

use App\Models\DanhGia;
use Illuminate\Http\Request;

class DanhGiaController extends Controller
{
    public function getData()
    {
        $data = DanhGia::get();
        return response()->json([
            'data' => $data,
        ]);
    }
    public function getDataOpen()
    {
        $data =DanhGia::where('tinh_trang',1)->take(10)->get();
        return response()->json([
            'data' => $data
        ]);
    }
    public function search(Request $request)
    {
        $noi_dung = '%' . $request->noi_dung . '%';

        $data = DanhGia::where('ho_va_ten', 'like', $noi_dung)->get();

        return response()->json([
            'data' => $data
        ]);
    }
    public function changeStatus(Request $request)
    {
        $danh_gia = DanhGia::where('id', $request->id)->first();

        if ($danh_gia->tinh_trang == 1) {
            $danh_gia->tinh_trang = 0;
            $danh_gia->save();
        } else {
            $danh_gia->tinh_trang = 1;
            $danh_gia->save();
        }
        return response()->json([
            'status'    =>  true,
            'message'   =>  'Bạn đã cập nhật đánh giá của ' . $request->ho_va_ten . ' thành công'
        ]);
    }
    public function destroy(Request $request)
    {
       DanhGia::where('id', $request->id)->delete();
        return response()->json([
            'status' => 1,
            'message' => 'Đã xóa đánh giá thành công!'
        ]);
    }
}
