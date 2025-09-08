@extends('TokoRetail.layouts.main')
@section('container')
    <div class="table-responsive container">
        <style type="text/css">
            .pagination li {
                float: left;
                list-style-type: none;
                margin: 10px;
            }

            i.size {
                font-size: 30px;
            }

            .jumbotron {
                background-color: white;
                margin-top: 10px;
            }

            .warna {
                background-color: white;
            }
        </style>
        <div class="container">
            <div class="jumbotron jumbotron-fluid">
                <div class="container">
                    <a href="/pemilik" class="btn icon"><i class="fa fa-left-long size"></i></a>
                    <br>
                    <img src="http://localhost:8000/img/logo.png" style="display:block; margin:auto" width="180px"
                        height="180px">
                    <h3 align="center">Barang Keluar</h3>
                    <br>
                </div>
            </div>
            <br>
        </div>
        <div class="row justify-content-end">
            <div class="col-md-3">
                <form action="/pemilik/keluar" method="GET">
                    <div class="input-group mb-3">
                        <input type="search" class="form-control" placeholder="Cari Barang....." name="search" value="{{ request('search') }}">
                        <button class="btn btn-success" type="submit"><i class="fa fa-search"></i></button>
                    </div>
                </form>
            </div>
        </div>
        <br><br>
        <table class="table table-striped table-sm">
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
        {{ $barangkeluar->links() }}
        <table class="table table-bordered warna">
            <thead>
                <tr>
                    <th scope="row">Total Barang Keluar: Rp. {{ number_format($beli, 0, ',', '.') }}</th>
                </tr>
                </tbody>
        </table>
    </div>
@endsection
