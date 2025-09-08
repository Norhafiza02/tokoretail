<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BarangMasuk extends Model
{
    use HasFactory;
    protected $table = "obatmasuk";
    protected $fillable = [
        'kode_bm',
        'kode_barang',
        'tanggal_msk',
        'nama_barang',
        'jumlah',
        'satuan',
        'harga',
        'tgl_kedaluwarsa',
    ];

    public function obat()
    {
        return $this->belongsTo(Obat::class, 'kode_barang','kode_barang');
    }
}
