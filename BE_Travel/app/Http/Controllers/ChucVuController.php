<?php

namespace App\Http\Controllers;


use App\Models\ChucVu;
use App\Models\PhanQuyen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChucVuController extends Controller
{
    public function getData(){
        $data = ChucVu::get();
        return response()->json([
            'data' => $data
        ]);
    }

    public function store(Request $request){
        ChucVu::create([
            'ten_chuc_vu' => $request->ten_chuc_vu,
        ]);
        return response()->json([
            'status'  => 1,
            'message' => 'Đã thêm mới Chức Vụ ' . $request->ten_chuc_vu . ' thành công.'
        ]);
    }
    public function update(Request $request){
        ChucVu::where('id', $request->id)->update([
            'ten_chuc_vu' => $request->ten_chuc_vu,
        ]);
        return response()->json([
            'status'  => 1,
            'message' => 'Đã cập nhật Chức Vụ ' . $request->ten_chuc_vu . ' thành công.'
        ]);
    }
    public function destroy(Request $request){
        ChucVu::where('id', $request->id)->delete();
        return response()->json([
            'status'  => 1,
            'message' => 'Đã xoá Chức Vụ ' . $request->ten_chuc_vu . ' thành công.'
        ]);
    }
}
 