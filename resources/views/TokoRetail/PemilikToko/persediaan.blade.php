@extends('TokoRetail.layouts.main')
@section('container')
    <div class="table-responsive container">
    <style type="text/css">
        .pagination li{
            float:left;
            list-style-type: none;
            margin:10px;
        }
        i.size{
          font-size: 30px;
        }

        .jumbotron{
          background-color: white;
          margin-top: 10px;
        }

        .warna{
          background-color: white;
        }
    </style>
    <div class="container">
      <div class="jumbotron jumbotron-fluid">
        <div class="container">
          <a href="/pemilik" class="btn icon"><i class="fa fa-left-long size"></i></a>
          <br>
          <img src="http://localhost:8000/img/logo.png" style="display:block; margin:auto" width="180px" height="180px">
          <h3 align="center">Persediaan Barang</h3>
          <br>
        </div>
      </div>
      <br>
    </div>
    <div class="row justify-content-end">
            <div class="col-md-3">
              <form action="/pemilik/persediaan" method="GET">
                <div class="input-group mb-3">
                  <input type="search" class="form-control" placeholder="Cari Barang....." name="search">
                  <button class="btn btn-success" type="submit"><i class="fa fa-search"></i></button>
                </div>
              </form>
            </div>
      </div>  
      <br><br>
        <table class="table table-striped table-sm">
          <thead>
            <tr>
              <th scope="col">Kode Barang</th>
              <th scope="col">Nama Barang</th>
              <th scope="col">Harga Beli</th>
              <th scope="col">Harga Jual</th>
              <th scope="col">Stok</th>
              <th scope="col">Satuan</th>
              <th scope="col">Tanggal Kedaluwarsa</th>
            </tr>
          </thead>
          <tbody>
            @foreach($barang as $o)
              <tr>
                <td>{{ $o->kode_barang }}</td>
                <td>{{ $o->nama_barang }}</td>
                <td>{{ $o->harga_beli }}</td>
                <td>{{ $o->harga_jual }}</td>
                <td>{{ $o->stok }}</td>
                <td>{{ $o->satuan }}</td>
                <td>{{ $o->tgl_kedaluwarsa}}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
        {{ $barang->links() }}
        <table class="table table-bordered warna">
          <thead>
            <tr>
              <th scope="row">Total Harga Beli : Rp. {{ number_format($beli,0,',','.') }}</th>
              <th>Total Harga Jual : Rp. {{ number_format($jual,0,',','.') }}</th>
            </tr>
          </tbody>
        </table>
      </div>
@endsection