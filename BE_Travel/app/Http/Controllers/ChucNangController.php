<?php

namespace App\Http\Controllers;

use App\Models\ChucNang;
use App\Models\ChucVu;
use App\Models\PhanQuyen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChucNangController extends Controller
{
    public function getData(){
        $data = ChucNang::get();
        return response()->json([
            'data' => $data
        ]);
    }
}
