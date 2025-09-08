<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SidebarGudangController extends Controller
{
    public function index(){
        return view('TokoRetail.layouts.sidebargudang');
    }
}
