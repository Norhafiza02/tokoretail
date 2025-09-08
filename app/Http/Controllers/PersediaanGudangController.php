<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use DB;
use RealRashid\SweetAlert\Facades\Alert;

class PersediaanGudangController extends Controller
{
    public function index(Request $request){

        if($request->has ('search')){
            $barang = DB::table('barang')->where('nama_barang','LIKE','%'.$request->search.'%')->paginate(20);
        }else{
            $barang = DB::table('barang')->paginate(20);
        }
        $beli = DB::table('barang')->sum('harga_beli');
        $jual = DB::table('barang')->sum('harga_jual');

        return view('TokoRetail.Gudang.Persediaan.persediaan',compact('barang','beli','jual'));
    }

    public function tambah()
    {
        return view('TokoRetail.Gudang.Persediaan.tambah');
    }
    
    public function store(Request $request){
        $rules = [
            'kode_barang'=>'required',
            'nama_barang'=>'required',
            'harga_beli'=>'required',
            'harga_jual'=>'required',
            'stok'=>'required',
            'satuan'=>'required',
            'tgl_kedaluwarsa'=>'required',
        ];

        $message = [ 
            'kode_barang.required' => ' Kode Barang Tidak Boleh Kosong ',
            'nama_barang.required' => ' Nama Barang Tidak Boleh Kosong ',
            'harga_beli.required' => ' Harga Beli Tidak Boleh Kosong ',
            'harga_jual.required' => ' Harga Jual Tidak Boleh Kosong ',
            'stok.required' => ' Stok Tidak Boleh Kosong ',
            'satuan.required' => ' Satuan Tidak Boleh Kosong ',
            'tgl_kedaluwarsa.required' => ' Tanggal Kedaluwarsa Tidak Boleh Kosong ',
        ];

        $this->validate($request, $rules, $message);

        DB::table('barang')->insert([
            'kode_barang'=>$request->kode_barang,
            'nama_barang'=>$request->nama_barang,
            'harga_beli'=>$request->harga_beli,
            'harga_jual'=>$request->harga_jual,
            'stok'=>$request->stok,
            'satuan'=>$request->satuan,
            'tgl_kedaluwarsa'=>$request->tgl_kedaluwarsa,
        ]);
        Alert::success('Di Tambah','Data Barang Berhasil Ditambahkan.');
        return redirect('/gudang/persediaan');

    }

    public function edit($kode_barang){
        $barang = DB::table('barang')->where('kode_barang',$kode_barang)->get();
        return view('TokoRetail.Gudang.Persediaan.edit',['barang'=>$barang]);
    }

    public function update(Request $request){
        DB::table('barang')->where('kode_barang',$request->kode_barang)->update([
            'kode_barang'=>$request->kode_barang,
            'nama_barang'=>$request->nama_barang,
            'harga_beli'=>$request->harga_beli,
            'harga_jual'=>$request->harga_jual,
            'stok'=>$request->stok,
            'satuan'=>$request->satuan,
            'tgl_kedaluwarsa'=>$request->tgl_kedaluwarsa,
        ]);

        Alert::success('Di Update','Data Barang Berhasil Diupdate.');
        return redirect('/gudang/persediaan');
    }

    public function hapus($kode_barang){
        DB::table('barang')->where('kode_barang',$kode_barang)->delete();
        Alert::success('Dihapus','Data Barang Telah Dihapus!!');
        return redirect('/gudang/persediaan');
    }

    public function show(Request $request){
        $kode=$request->get('kode_barang');
        $data_barang=Barang::where('kode_barang',$kode)->get();
        return $data_barang;
    }
}
