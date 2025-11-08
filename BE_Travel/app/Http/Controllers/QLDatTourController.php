<?php

namespace App\Http\Controllers;

use App\Models\QLDatTour;
use Illuminate\Http\Request;

class QLDatTourController extends Controller
{
    public function getData()
    {
        $data = QLDatTour::get();
        return response()->json([
            'data' => $data
        ]);
    }
    public function store(Request $request)
    {
        $don_gia = $request->don_gia;
        $tong_tien = $don_gia * $request->so_nguoi_lon + ($don_gia / 2) * $request->so_tre_em;
        QLDatTour::create([
            'id_tour'       => $request->id_tour,
            'id_khach_hang'       => $request->id_khach_hang,
            'so_nguoi_lon'       => $request->hinh_anh,
            'so_tre_em'          => $request->mo_ta,
            'tong_tien'     => $tong_tien,
            'khoi_hanh'     => $request->khoi_hanh,
            'tinh_trang'     => $request->tinh_trang,
            'ngay_dat'     => $request->ngay_dat,
            'ngay_bat_dau'     => $request->ngay_bat_dau,
            'ngay_ket_thuc'     => $request->ngay_ket_thuc,
            'id_huong_dan_vien'     => $request->id_huong_dan_vien,

        ]);
        return response()->json([
            'status'  => 1,
            'message' => 'Đã đặt Tour' . $request->ten_tour . ' thành công.'
        ]);
    }
    public function changeStatus(Request $request)
    {
        $tour = QLDatTour::where('id', $request->id)->first();

        if ($tour->tinh_trang == 1) {
            $tour->tinh_trang = 0;
            $tour->save();
        } else {
            $tour->tinh_trang = 1;
            $tour->save();
        }
        return response()->json([
            'status'    =>  true,
            'message'   =>  'Bạn đã cập nhật tour ' . $request->ten_tour . ' thành công'
        ]);
    }
    public function updateLanguageType(Request $request)
    {
        // Lấy tour cần cập nhật
        $tour = QLDatTour::where('id', $request->id)->first();

        if (!$tour) {
            return response()->json([
                'status'  => false,
                'message' => 'Không tìm thấy hướng dẫn viên'
            ]);
        }

        $tour->is_trung = 0;
        $tour->is_han = 0;
        $tour->is_anh = 0;
        $tour->is_ban_dia = 0;
        // Cập chọn ngôn ngữ theo yêu cầu
        switch ($request->type) {
            case 'is_trung':
                $tour->is_trung = 1;
                break;
            case 'is_han':
                $tour->is_han = 1;
                break;
            case 'is_anh':
                $tour->is_anh = 1;
                break;
            case 'is_ban_dia':
                $tour->is_ban_dia = 1;
                break;
            default:
                return response()->json([
                    'status'  => false,
                    'message' => 'Hướng dẫn viên không hợp lệ'
                ]);
        }
    }
}
