<?php

namespace App\Http\Controllers;

use App\Models\DanhSachTour;
use Illuminate\Http\Request;

class TourController extends Controller
{
    public function getDataTour($id)
    {
        $data   = DanhSachTour::where('id', $id)->where('tinh_trang', 1)->first();
        // dd($data);
        if($data) {
            return response()->json([
                'status'  => true,
                'data'    => $data
            ]);
        } else {
            return response()->json([
                'status'     => false,
                'message'    => "Danh Sách không có bất kỳ tour nào"
            ]);
        }
    }
}
