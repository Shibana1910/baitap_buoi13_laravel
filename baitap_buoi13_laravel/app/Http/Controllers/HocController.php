<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HocController extends Controller
{
    //
    public function index()
    {
        $name = "Nguyễn Văn Thanh";
        return view('hoc', ['name' => $name]);
    }
}
