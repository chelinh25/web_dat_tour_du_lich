<?php

namespace App\Http\Controllers;

use App\Models\DanhSachTour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ThongKeController extends Controller
{
    public function thongKe1(Request $request)
    {

        $data = DB::table('q_l_dat_tours')
            ->join('danh_sach_tours', 'q_l_dat_tours.id_tour', '=', 'danh_sach_tours.id')
            ->whereDate('q_l_dat_tours.created_at', '>=', $request->tu_ngay)
            ->whereDate('q_l_dat_tours.created_at', '<=', $request->den_ngay)
            ->select(
                'danh_sach_tours.ten_tour',
                DB::raw('COUNT(q_l_dat_tours.id) as tong_so_luong')
            )
            ->groupBy('danh_sach_tours.ten_tour')
            ->get();

        // Khởi tạo mảng để chứa tên tour và tổng số lượng
        $array_ten_tour = [];
        $array_tong_so_luong = [];

        foreach ($data as $value) {
            $array_ten_tour[] = $value->ten_tour;
            $array_tong_so_luong[] = $value->tong_so_luong;
        }

        // Trả về kết quả dưới dạng JSON
        return response()->json([
            'data' => $data,
            'array_ten_tour' => $array_ten_tour,
            'array_tong_so_luong' => $array_tong_so_luong,
        ]);
    }
}
