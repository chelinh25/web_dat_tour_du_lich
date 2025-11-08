<?php

namespace App\Http\Controllers;

use App\Http\Requests\DeleteDiemDenRequest;
use App\Http\Requests\DiemDenRequest;
use App\Http\Requests\upDateDiemDenRequest;
use App\Models\DiemDen;
use Illuminate\Http\Request;

class DiemDenController extends Controller
{
    public function store(DiemDenRequest $request)
    {
       DiemDen::create([
            'ten_diem_den'  =>$request->ten_diem_den,
            'ten_thanh_pho' =>$request->ten_thanh_pho,
            'dia_chi_cu_the'=>$request->dia_chi_cu_the,
            'hinh_anh'      =>$request->hinh_anh,
            'mo_ta'         =>$request->mo_ta,
            'tinh_trang'    =>$request->tinh_trang,

        ]);
        return response()->json([
            'status'  => 1,
            'message' => 'Đã thêm mới danh sách điểm đến '. $request->ten_diem_den .' thành công.'
        ]);
    }
    public function getData()
    {
        $data =DiemDen::get();
        return response()->json([
            'data' => $data
        ]);
    }
    public function destroy(DeleteDiemDenRequest $request)
    {
       DiemDen::where('id', $request->id)->delete();
        return response()->json([
            'status' => 1,
            'message' => 'Đã xóa danh sách điểm đến '. $request->ten_diem_den .' thành công!'
        ]);
    }
    public function update(upDateDiemDenRequest $request)
    {
       DiemDen::where('id', $request->id)->update([
            'ten_diem_den'  =>$request->ten_diem_den,
            'ten_thanh_pho' =>$request->ten_thanh_pho,
            'dia_chi_cu_the'=>$request->dia_chi_cu_the,
            'hinh_anh'      =>$request->hinh_anh,
            'mo_ta'         =>$request->mo_ta,
            'tinh_trang'    =>$request->tinh_trang,
        ]);
        return response()->json([
            'status' => 1,
            'message' => 'Đã cập nhật danh sách điểm đến '. $request->ten_diem_den .' thành công!'
        ]);
    }
    public function search(Request $request)
    {
        $noi_dung = '%' . $request->noi_dung . '%';

        $data = DiemDen::where('ten_diem_den', 'like', $noi_dung)->get();

        return response()->json([
            'data' => $data
        ]);
    }
    public function changeStatus(Request $request)
    {
        $diemDen = DiemDen::where('id', $request->id)->first();

        if ($diemDen->tinh_trang == 1) {
            $diemDen->tinh_trang = 0;
            $diemDen->save();
        } else {
            $diemDen->tinh_trang = 1;
            $diemDen->save();
        }
        return response()->json([
            'status'    =>  true,
            'message'   =>  'Bạn đã cập nhật điểm đến ' . $request->ten_diem_den . ' thành công'
        ]);
    }
}
