<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SinhVienController extends Controller
{
    //
     public function info()
    {
        $hoten = "Nguyễn Văn B";
        $masv = "SV12345";
        $lop = "CNTT1";
        $nganh = "Công nghệ thông tin";
        $namhoc = 2025;

        // Truyền nhiều biến sang view
        return view('sinhvien', [
            'hoten' => $hoten,
            'masv' => $masv,
            'lop' => $lop,
            'nganh' => $nganh,
            'namhoc' => $namhoc
        ]);
    }
}
