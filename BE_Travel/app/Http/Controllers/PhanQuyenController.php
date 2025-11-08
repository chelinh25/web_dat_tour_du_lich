<?php

namespace App\Http\Controllers;

use App\Models\PhanQuyen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PhanQuyenController extends Controller
{
    public function getData(Request $request){
        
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

            $data = PhanQuyen::where('id_chuc_vu', $request->id)
                        ->join('chuc_vus', 'chuc_vus.id', 'phan_quyens.id_chuc_vu')
                        ->join('chuc_nangs', 'chuc_nangs.id', 'phan_quyens.id_chuc_nang')
                        ->select('phan_quyens.*' ,  'chuc_vus.ten_chuc_vu', 'chuc_nangs.ten_chuc_nang')
                        ->get();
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
    public function PhanQuyen(Request $request){
        PhanQuyen::create([
            'id_chuc_vu' => $request->id_chuc_vu,
            'id_chuc_nang' => $request->id_chuc_nang,
        ]);
        return response()->json([
            'status'=> 1,
            'message' => "Phân Quyền thành công",
        ]);
    }
}
