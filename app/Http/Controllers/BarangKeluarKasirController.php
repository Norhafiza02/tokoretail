<?php

namespace App\Http\Controllers;

Use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class BarangKeluarKasirController extends Controller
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

        return view('TokoRetail.Kasir.BarangKeluar.barangkeluar', compact('barangkeluar', 'beli'));
    }

    public function tambah(){
        $q =DB::table('barangkeluar')->select(DB::raw('MAX(RIGHT(kode_bk,3)) as kode'));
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
        return view('TokoRetail.Kasir.BarangKeluar.tambah', compact('kd'));
    }

    public function store(Request $request){
        DB::beginTransaction();

        try {
            $items = [];
            $total = 0;
            foreach ($request->kode_barang as $index => $kode_barang) {
                $barang = Barang::where('kode_barang', $kode_barang)->first();

                if (!$barang) {
                    throw new \Exception("Barang dengan kode {$kode_barang} tidak ditemukan");
                }

                if ($request->stok[$index] > $barang->stok) {
                    throw new \Exception("Stok tidak mencukupi untuk barang {$barang->nama_barang}");
                }

                $items[] = [
                    'kode_barang' => $kode_barang,
                    'nama_barang' => $request->nama_barang[$index],
                    'stok' => $request->stok[$index],
                    'satuan' => $barang->satuan,
                    'harga' => $request->harga[$index],
                ];
                $total += $request->harga[$index] * $request->stok[$index];

                // Store
                DB::table('barang')
                ->where('kode_barang', $kode_barang)
                ->decrement('stok', $request->stok[$index]);
            }

            DB::table('barangkeluar')->insert([
                'kode_bk' => $request->kode_bk,
                'tgl_klr' => now()->format('Y-m-d H:i:s'),
                'items' => json_encode($items),
                'total' => $total,
            ]);

            DB::commit();
            Alert::success('Ditambah', 'Data Barang Keluar Berhasil Ditambah');
            return redirect('/kasir/keluar');
        } catch (\Exception $e) {
            DB::rollback();
            Alert::error('Error', $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function hapus($kode_bk)
    {
        DB::beginTransaction();

        try {
            // Get the barang keluar record
            $barangKeluar = DB::table('barangkeluar')->where('kode_bk', $kode_bk)->first();

            if (!$barangKeluar) {
                throw new \Exception('Barang keluar tidak ditemukan');
            }

            // Decode the items JSON
            $items = json_decode($barangKeluar->items, true);

            // Update stock for each item
            foreach ($items as $item) {
                $barang = DB::table('barang')->where('kode_barang', $item['kode_barang'])->first();
                if ($barang) {
                    $newStok = $barang->stok + $item['stok'];
                    DB::table('barang')
                        ->where('kode_barang', $item['kode_barang'])
                        ->update(['stok' => $newStok]);
                }
            }

            // Delete the barang keluar record
            DB::table('barangkeluar')->where('kode_bk', $kode_bk)->delete();

            DB::commit();
            Alert::success('Dihapus', 'Data Barang Keluar Telah Dihapus dan Stok Telah Dikembalikan');
            return redirect('/kasir/keluar');
        } catch (\Exception $e) {
            DB::rollback();
            Alert::error('Error', $e->getMessage());
            return redirect()->back();
        }
    }

    public function cetakPertanggal(){
        return view('TokoRetail.Kasir.BarangKeluar.cetaktgl');
    }

    public function cetak($tglAwal, $tglAkhir){
        $barangkeluar = DB::table('barangkeluar')
            ->whereDate('tgl_klr', '>=', $tglAwal)
            ->whereDate('tgl_klr', '<=', $tglAkhir . ' 23:59:59')
            ->get();
        return view('TokoRetail.Kasir.BarangKeluar.cetak', compact('barangkeluar'));
    }
}