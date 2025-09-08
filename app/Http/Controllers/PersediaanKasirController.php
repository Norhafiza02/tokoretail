<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;

class PersediaanKasirController extends Controller
{
    public function index(Request $request){

        if($request->has ('search')){
            $barang = DB::table('barang')->where('nama_barang','LIKE','%'.$request->search.'%')->paginate(20);
        }else{
            $barang = DB::table('barang')->paginate(20);
        }
        $beli = DB::table('barang')->sum('harga_beli');
        $jual = DB::table('barang')->sum('harga_jual');

        return view('TokoRetail.Kasir.Persediaan.persediaan',compact('barang','beli','jual'));
    }
}
