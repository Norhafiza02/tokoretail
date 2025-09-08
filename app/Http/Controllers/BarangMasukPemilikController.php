<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;

class BarangMasukPemilikController extends Controller
{
    public function index(Request $request){
        if($request->has ('search')){
            $barangmasuk = DB::table('barangmasuk')->where('nama_barang','LIKE','%'.$request->search.'%')->paginate(20);
        }else{
            $barangmasuk = DB::table('barangmasuk')->paginate(20);
        }
        $beli = DB::table('barangmasuk')->sum('harga');

        return view('TokoRetail.PemilikToko.barangmasuk',compact('barangmasuk','beli'));
    }
}
