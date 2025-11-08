<?php

namespace App\Http\Controllers;

use App\Http\Requests\LienHeRequest;
use App\Models\LienHe;
use Illuminate\Http\Request;

class LienHeController extends Controller
{
    public function store(LienHeRequest $request)
    {
        LienHe::create([
            'ho_va_ten' =>$request->ho_va_ten,
            'email' =>$request->email,
            'so_dien_thoai' =>$request->so_dien_thoai,
            'noi_dung'  =>$request->noi_dung,

        ]);
        return response()->json([
            'status'  => 1,
            'message' => 'Đã thêm mới đánh giá của Khách hàng thành công.'
        ]);
    }
    public function getData()
    {
        $data = LienHe::get();
        return response()->json([
            'data' => $data
        ]);
    }
}
