<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class KhachSanController extends Controller
{
    //
    public function info()
    {
        $ten = "Khách sạn Ánh Dương";
        $diachi = "123 Trần Phú, TP. Đà Nẵng";
        $sosao = 4;
        $gia = "1.200.000 VNĐ / đêm";
        $mota = "Khách sạn nằm gần biển, có hồ bơi và nhà hàng sang trọng.";

        return view('khachsan', [
            'ten' => $ten,
            'diachi' => $diachi,
            'sosao' => $sosao,
            'gia' => $gia,
            'mota' => $mota
        ]);
    }
}
