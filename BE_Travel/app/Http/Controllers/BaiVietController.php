<?php

namespace App\Http\Controllers;

use App\Models\BaiViet;
use App\Models\PhanQuyen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BaiVietController extends Controller
{
    public function store(Request $request)
    {
        BaiViet::create([
            'ten_bai_viet'       => $request->ten_bai_viet,
            'slug_bai_viet'       => $request->slug_bai_viet,
            'hinh_anh'       => $request->hinh_anh,
            'mo_ta'          => $request->mo_ta,
            'noi_dung'       => $request->noi_dung,
            'tinh_trang'     => $request->tinh_trang,

        ]);
        return response()->json([
            'status'  => 1,
            'message' => 'Đã thêm mới danh sách tour thành công.'
        ]);
    }
    public function getData()
    {
        $id_chuc_nang = 1;
        $user_login = Auth::guard('sanctum')->user();
        if ($user_login && $user_login instanceof \App\Models\NhanVien) {
            $check = PhanQuyen::where('id_chuc_vu', $user_login->id_chuc_vu)->where('id_chuc_nang', $id_chuc_nang)->first();

            if (!$check) {
                return response()->json([
                    'status'    =>  false,
                    'message'   =>  'Bạn không có quyền sử dụng chức năng này!'
                ]);
            }

            $data = BaiViet::get();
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

    public function getDataOpen()
    {
        $data = BaiViet::where('tinh_trang', 1)->take(10)->get();
        return response()->json([
            'data' => $data
        ]);
    }
    public function destroy(Request $request)
    {
        BaiViet::where('id', $request->id)->delete();
        return response()->json([
            'status' => 1,
            'message' => 'Đã xóa danh sách tour thành công!'
        ]);
    }
    public function update(Request $request)
    {
        BaiViet::where('id', $request->id)->update([
            'ten_bai_viet'       => $request->ten_bai_viet,
            'slug_bai_viet'       => $request->slug_bai_viet,
            'hinh_anh'       => $request->hinh_anh,
            'mo_ta'          => $request->mo_ta,
            'noi_dung'       => $request->noi_dung,
            'tinh_trang'     => $request->tinh_trang,
        ]);
        return response()->json([
            'status' => 1,
            'message' => 'Đã cập nhật danh sách tour thành công!'
        ]);
    }
    public function changeStatus(Request $request)
    {
        $BaiViet = BaiViet::where('id', $request->id)->first();

        if ($BaiViet->tinh_trang == 1) {
            $BaiViet->tinh_trang = 0;
            $BaiViet->save();
        } else {
            $BaiViet->tinh_trang = 1;
            $BaiViet->save();
        }
        return response()->json([
            'status'    =>  true,
            'message'   =>  'Bạn đã cập nhật tour ' . $request->ten_bai_viet . ' thành công'
        ]);
    }


    public function checkSlug(Request $request)
    {

        $check = BaiViet::where('slug_bai_viet', $request->slug_bai_viet)->first();
        if ($check) {
            return response()->json([
                'status' => false,
                'message' => "Slug này đã tồn tại.",
            ]);
        } else {
            return response()->json([
                'status' => true,
                'message' => "Có thể thêm tour này.",
            ]);
        }
    }
    public function search(Request $request)
    {
        $noidung = '%' . $request->noidung . '%';

        $data = BaiViet::where('ten_bai_viet', 'like', $noidung)->get();

        return response()->json([
            'data' => $data
        ]);
    }

    public function getDataBaiViet($id)
    {
        $data   = BaiViet::where('id', $id)->where('tinh_trang', 1)->first();
        
        if($data) {
            return response()->json([
                'status'  => true,
                'data'    => $data
            ]);
        } else {
            return response()->json([
                'status'     => false,
                'message'    => "Danh Sách không có bất kỳ bài viết nào nào"
            ]);
        }
    }
}
