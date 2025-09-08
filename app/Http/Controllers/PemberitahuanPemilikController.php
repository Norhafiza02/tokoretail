<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PemberitahuanPemilikController extends Controller
{
    public function index(){
        return view('TokoRetail.PemilikToko.pemberitahuan');
    }
}
