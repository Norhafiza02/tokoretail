<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Barang Keluar</title>
</head>

<body>
    <div class="form-group">
        <table width="100%">
            <tr>
                <td width="25" align="center"><img src="http://localhost:8000/img/logo.png" width="40%"></td>
                <td width="50" align="center">
                    <h2>Toko Pak Ja'Far</h2><span>Dusun Sei Berang, Tameran, Kec. Bengkalis, Kabupaten Bengkalis, Riau
                        28711</span><br><span>Telepon. 0822-8941-9798</span>
                </td>
                <td width="25" align="center"><img src="http://localhost:8000/img/logo.png" width="40%"></td>
            </tr>
        </table>
        <hr><br>
        <p align="center"><b>Laporan Barang Keluar</b></p>
        <table class="static" position="Relative" align="center" rules="all" border="1px" style="width: 100%;">
            <thead>
                <tr>
                    <th scope="col">Kode Barang Keluar</th>
                    <th scope="col">Tanggal dan Waktu</th>
                    <th scope="col">Nama Barang</th>
                    <th scope="col">Jumlah</th>
                    <th scope="col">Harga Satuan</th>
                    <th scope="col">Harga Total</th>
                    <th scope="col">Total Transaksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($barangkeluar as $o)
                    <tr>
                        <td>{{ $o->kode_bk }}</td>
                        <td>{{ $o->tgl_klr }}</td>
                        <td>
                            @foreach (json_decode($o->items) as $item)
                                {{ $item->nama_barang }}<br>
                            @endforeach
                        </td>
                        <td>
                            @foreach (json_decode($o->items) as $item)
                                {{ $item->stok . ' ' . $item->satuan }}<br>
                            @endforeach
                        </td>
                        <td>
                            @foreach (json_decode($o->items) as $item)
                                Rp {{ number_format($item->harga, 0, ',', '.') }}<br>
                            @endforeach
                        </td>
                        <td>
                            @foreach (json_decode($o->items) as $item)
                                Rp {{ number_format($item->harga * $item->stok, 0, ',', '.') }}<br>
                            @endforeach
                        </td>
                        <td>Rp {{ number_format($o->total, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <script type="text/javascript">
        window.print();
    </script>
</body>

</html>
