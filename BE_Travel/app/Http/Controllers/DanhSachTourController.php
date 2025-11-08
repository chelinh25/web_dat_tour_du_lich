<?php

namespace App\Http\Controllers;

use App\Http\Requests\DanhSachTourRequest;
use App\Http\Requests\DeleteDanhSachTourRequest;
use App\Http\Requests\updateDanhSachTourRequest;
use App\Models\DanhSachTour;
use App\Models\PhanQuyen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DanhSachTourController extends Controller
{
    public function store(DanhSachTourRequest $request)
    {
       DanhSachTour::create([
            'ten_tour'       => $request->ten_tour,
            'slug_tour'       => $request->slug_tour,
            'hinh_anh'       => $request->hinh_anh,
            'mo_ta'          => $request->mo_ta,
            'lich_trinh'     => $request->lich_trinh,
            'khoi_hanh'     => $request->khoi_hanh,
            'gia_tour'       => $request->gia_tour,
            'tinh_trang'     => $request->tinh_trang,

        ]);
        return response()->json([
            'status'  => 1,
            'message' => 'Đã thêm mới danh sách tour '.$request->ten_tour.' thành công.'
        ]);
    }
    public function getData()
    {
        $id_chuc_nang = 1;
        $user_login = Auth::guard('sanctum')->user();
        if($user_login && $user_login instanceof \App\Models\NhanVien )  {
            $check = PhanQuyen::where('id_chuc_vu', $user_login->id_chuc_vu)->where('id_chuc_nang', $id_chuc_nang)->first();

            if (!$check) {
                return response()->json([
                    'status'    =>  false,
                    'message'   =>  'Bạn không có quyền sử dụng chức năng này!'
                ]);
            }

            $data =DanhSachTour::get();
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
    public function getDataPro()
    {
        $data = DanhSachTour::where('tinh_trang',1)->where('is_pro',1)->take(10)->get();
        return response()->json([
            'data' => $data
        ]);
    }
    public function getDataSieuChat()
    {
        $data = DanhSachTour::where('tinh_trang',1)->where('is_sieu_chat',1)->take(10)->get();
        return response()->json([
            'data' => $data
        ]);
    }
    public function getDataBth()
    {
        $data =DanhSachTour::where('tinh_trang',1)->where('is_bth',1)->get();
        return response()->json([
            'data' => $data
        ]);
    }
    public function getDataOpen()
    {
        $data =DanhSachTour::where('tinh_trang',1)->get();
        return response()->json([
            'data' => $data
        ]);
    }
    public function destroy(DeleteDanhSachTourRequest $request)
    {
       DanhSachTour::where('id', $request->id)->delete();
        return response()->json([
            'status' => 1,
            'message' => 'Đã xóa danh sách tour thành công!'
        ]);
    }
    public function update(updateDanhSachTourRequest $request)
    {
       DanhSachTour::where('id', $request->id)->update([
            'ten_tour'       => $request->ten_tour,
            'slug_tour'       => $request->slug_tour,
            'hinh_anh'       => $request->hinh_anh,
            'mo_ta'          => $request->mo_ta,
            'lich_trinh'     => $request->lich_trinh,
            'khoi_hanh'     => $request->khoi_hanh,
            'gia_tour'       => $request->gia_tour,
            'tinh_trang'     => $request->tinh_trang,
        ]);
        return response()->json([
            'status' => 1,
            'message' => 'Đã cập nhật danh sách tour thành công!'
        ]);
    }
    public function changeStatus(Request $request)
    {
        $danhSachTour = DanhSachTour::where('id', $request->id)->first();

        if ($danhSachTour->tinh_trang == 1) {
            $danhSachTour->tinh_trang = 0;
            $danhSachTour->save();
        } else {
            $danhSachTour->tinh_trang = 1;
            $danhSachTour->save();
        }
        return response()->json([
            'status'    =>  true,
            'message'   =>  'Bạn đã cập nhật tour ' . $request->ten_tour . ' thành công'
        ]);
    }

    public function updateTourType(Request $request)
{
    // Lấy tour cần cập nhật
    $danhSachTour = DanhSachTour::where('id', $request->id)->first();

    if (!$danhSachTour) {
        return response()->json([
            'status'  => false,
            'message' => 'Không tìm thấy tour' . $request->ten_tour
        ]);
    }

    $danhSachTour->is_bth = 0;
    $danhSachTour->is_pro = 0;
    $danhSachTour->is_sieu_chat = 0;
    // Cập nhật loại tour theo yêu cầu
    switch ($request->type) {
        case 'is_pro':
            $danhSachTour->is_pro = 1;
            break;
        case 'is_sieu_chat':
            $danhSachTour->is_sieu_chat = 1;
            break;
        case 'is_bth':
            $danhSachTour->is_binh_thuong = 1;
            break;
        default:
            return response()->json([
                'status'  => false,
                'message' => 'Tour ' . $request->ten_tour . 'không hợp lệ'
            ]);
    }

    // Lưu thay đổi
    $danhSachTour->save();

    return response()->json([
        'status'  => true,
        'message' => 'Cập nhật tour ' . $request->ten_tour . 'thành công',
        'data'    => $danhSachTour
    ]);
}
public function checkSlug(Request $request)
    {

        $check = DanhSachTour::where('slug_tour', $request->slug_tour)->first();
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
        $noi_dung = '%' . $request->noi_dung . '%';

        $data = DanhSachTour::where('ten_tour', 'like', $noi_dung)->get();

        return response()->json([
            'data' => $data
        ]);
    }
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
