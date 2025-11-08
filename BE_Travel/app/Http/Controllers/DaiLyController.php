<?php

namespace App\Http\Controllers;

use App\Models\DaiLy;
use Illuminate\Http\Request;

class DaiLyController extends Controller
{
    public function store(Request $request){
        DaiLy::create([
            'ten_doanh_nghiep' =>$request->ten_doanh_nghiep,
            'email' =>$request->email,
            'so_dien_thoai' =>$request->so_dien_thoai,
            'dia_chi' =>$request->dia_chi,
            'ma_so_thue' =>$request->ma_so_thue,
            'tinh_trang' =>$request->tinh_trang,

        ]);
        return response()->json([
            'status'  => 1,
            'message' => 'Đã thêm mới Đại Lý ' . $request->ten_doanh_nghiep . ' thành công.'
        ]);
    }
    public function getData(){
        $data =DaiLy::get();
        return response()->json([
            'data' => $data
        ]);
    }
    public function search(Request $request)
    {
        $noi_dung = '%' . $request->noi_dung . '%';

        $data = DaiLy::where('ten_doanh_nghiep', 'like', $noi_dung)->get();

        return response()->json([
            'data' => $data
        ]);
    }
    public function changeStatus(Request $request)
    {
        $daiLy = DaiLy::where('id', $request->id)->first();

        if ($daiLy->tinh_trang == 1) {
            $daiLy->tinh_trang = 0;
            $daiLy->save();
        } else {
            $daiLy->tinh_trang = 1;
            $daiLy->save();
        }
        return response()->json([
            'status'    =>  true,
            'message'   =>  'Bạn đã cập nhật tình trạng Đại Lý ' . $request->ten_doanh_nghiep . ' thành công'
        ]);
    }
    public function destroy(Request $request)
    {
       DaiLy::where('id', $request->id)->delete();
        return response()->json([
            'status' => 1,
            'message' => 'Đã xóa Đại Lý ' . $request->ten_doanh_nghiep . ' thành công!'
        ]);
    }
    public function update(Request $request)
    {
       DaiLy::where('id', $request->id)->update([
            'ten_doanh_nghiep' =>$request->ten_doanh_nghiep,
            'email' =>$request->email,
            'so_dien_thoai' =>$request->so_dien_thoai,
            'dia_chi' =>$request->dia_chi,
            'ma_so_thue' =>$request->ma_so_thue,
            'tinh_trang' =>$request->tinh_trang,
        ]);
        return response()->json([
            'status' => 1,
            'message' => 'Đã cập nhật Đại Lý' . $request->ten_doanh_nghiep . ' thành công!'
        ]);
    }
}
