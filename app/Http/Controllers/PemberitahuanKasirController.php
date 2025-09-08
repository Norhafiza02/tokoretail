<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PemberitahuanKasirController extends Controller
{
    public function index(){
        return view('TokoRetail.Kasir.Pemberitahuan.pemberitahuan');
    }
}
