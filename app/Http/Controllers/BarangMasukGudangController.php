dibagian codingan ini code smells apa yang bisa di temui
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use App\Models\Barang;
use App\Models\BarangMasuk;
use RealRashid\SweetAlert\Facades\Alert;

class BarangMasukGudangController extends Controller
{
    
    public function index(Request $request){
        if($request->has ('search')){
            $barangmasuk = DB::table('barangmasuk')->where('nama_barang','LIKE','%'.$request->search.'%')->paginate(20);
        }else{
            $barangmasuk = DB::table('barangmasuk')->paginate(20);
        }
        $beli = DB::table('barangmasuk')->sum('harga');

        return view('TokoRetail.Gudang.BarangMasuk.barangmasuk',compact('barangmasuk','beli'));
    }

    /**
     * untuk menambah data barang
     * 
     */
    public function tambah(){
        $q =DB::table('barangmasuk')->select(DB::raw('MAX(RIGHT(kode_bm,3)) as kode'));
        $kd="";
        if($q->count()>0)
        {
            foreach($q->get() as $k){
                $tmp = ((int) $k->kode)+1;
                $kd = sprintf("%03s", $tmp);
            }
        }
        else
        {
            $kd ="001";
        }

        return view('TokoRetail.Gudang.BarangMasuk.tambah', compact('kd'));
    }
    

    /**
     * Fungsi edit
     */
    public function store(Request $request){
        $rules = [
            'kode_bm'=>'required',
            'kode_barang'=>'required',
            // 'tanggal_masuk'=>'required',
            'nama_barang'=>'required',
            'stok'=>'required',
            'satuan'=>'required',
            'harga'=>'required',
            'tgl_kedaluwarsa'=>'required',

        ];

        $message = [
            'kode_bm.required' => ' kode barang masuk tidak boleh kosong',
            'kode_barang.required' => ' kode barang tidak boleh kosong',
            // 'tanggal_masuk.required' => ' tanggal masuk tidak boleh kosong',
            'nama_barang.required' => ' nama barang tidak boleh kosong',
            'stok.required' => ' stok tidak boleh kosong',
            'satuan.required' => ' satuan tidak boleh kosong',
            'harga.required' => ' harga tidak boleh kosong',
            'tgl_kedaluwarsa.required' => ' tgl_kedaluwarsa tidak boleh kosong',
        ];

        $this->validate($request, $rules, $message);
        DB::table('barangmasuk')->insert([
            'kode_bm'=>$request->kode_bm,
            'kode_barang'=>$request->kode_barang,
            // 'tanggal_masuk'=>$request->tanggal_masuk,
            'nama_barang'=>$request->nama_barang,
            'stok'=>$request->stok,
            'satuan'=>$request->satuan,
            'harga'=>$request->harga,
            'tgl_kedaluwarsa'=>$request->tgl_kedaluwarsa,
        ]);
        Alert::success('Di Tambah','Data Barang Masuk Berhasil Di Tambah');
        return redirect('/gudang/masuk');
    }

    public function edit($kode_bm){
        $barangmasuk = DB::table('barangmasuk')->where('kode_bm',$kode_bm)->get();
       return view('TokoRetail.Gudang.BarangMasuk.edit', compact('barangmasuk'));
    }

    public function update(Request $request){
        DB::table('barang')->where('kode_bm',$request->kode_bm)->update([
            'kode_bm'=>$request->kode_bm,
            'kode_barang'=>$request->kode_barang,
            'tanggal_masuk'=>$request->tanggal_masuk,
            'nama_barang'=>$request->nama_barang,
            'stok'=>$request->stok,
            'satuan'=>$request->satuan,
            'harga'=>$request->harga,
            'tgl_kedaluwarsa'=>$request->tgl_kedaluwarsa,
        ]);

        Alert::success('Di Update','Data Barang Berhasil Diupdate.');
        return redirect('/gudang/masuk');
    }
    
    public function hapus($kode_bm){
        DB::table('barangmasuk')->where('kode_bm',$kode_bm)->delete();
        Alert::success('Dihapus','Data Barang Masuk Telah Dihapus!!');
        return redirect('/gudang/masuk');
    }
}


