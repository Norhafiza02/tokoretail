<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SidebarKasirController extends Controller
{
    public function index(){
        return view('TokoRetail.layouts.sidebarkasir');
    }
}
