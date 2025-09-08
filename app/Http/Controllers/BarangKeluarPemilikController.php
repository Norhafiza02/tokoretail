<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;

class BarangKeluarPemilikController extends Controller
{
    public function index(Request $request)
    {
        if ($request->has('search')) {
            $barangkeluar = DB::table('barangkeluar')
                ->where('items', 'LIKE', '%' . $request->search . '%')
                ->paginate(20);
        } else {
            $barangkeluar = DB::table('barangkeluar')->paginate(20);
        }

        $beli = DB::table('barangkeluar')->sum('total');

        return view('pemilik.barangkeluar.index', compact('barangkeluar', 'totalHarga')); 
    }
}