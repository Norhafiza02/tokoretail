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
          <a href="/gudang" class="btn icon"><i class="fa fa-left-long size"></i></a>
          <br>
          <img src="http://localhost:8000/img/logo.png" style="display:block; margin:auto" width="180px" height="180px">
          <h3 align="center">Barang Masuk</h3>
          <br>
        </div>
      </div>
      <br>
    </div>
    <div class="row justify-content-end">
            <div class="col-md-3">
              <form action="/gudang/masuk" method="GET">
                <div class="input-group mb-3">
                  <input type="search" class="form-control" placeholder="Cari Barang....." name="search">
                  <button class="btn btn-success" type="submit"><i class="fa fa-search"></i></button>
                </div>
              </form>
            </div>
      </div>  
      <a href="/gudang/masuk/tambah" class="btn btn-success mb-3 tambah"><i class="fa fa-circle-plus"></i></a> 
      <br><br>
        <table class="table table-striped table-sm">
          <thead>
            <tr>
              <th scope="col">Kode Barang Masuk</th>
              <th scope="col">Kode Barang</th>
              <th scope="col">Tanggal dan Waktu</th>
              <th scope="col">Nama Barang</th>
              <th scope="col">Stok</th>
              <th scope="col">Satuan</th>
              <th scope="col">Total Harga</th>
              <th scope="col">Tanggal Kedaluwarsa</th>
              <th scope="col">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach($barangmasuk as $o)
              <tr>
                <td>{{ $o->kode_bm }}</td>
                <td>{{ $o->kode_barang }}</td>
                <td>{{ $o->tanggal_masuk }}</td>
                <td>{{ $o->nama_barang }}</td>
                <td>{{ $o->stok }}</td>
                <td>{{ $o->satuan }}</td>
                <td>{{ $o->harga }}</td>
                <td>{{ $o->tgl_kedaluwarsa }}</td>
                <td>
                    <a href="/gudang/masuk/hapus/{{$o->kode_bm}}" class="badge bg-danger" data-bs-toggle="modal" data-bs-target="#hapus{{ $o->kode_bm }}"><i class="fa fa-trash"></i></a>
                    <div class="modal fade" id="hapus{{ $o->kode_bm }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">Hapus Data Barang</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                            Apakah Anda Yakin Ingin Menghapus Data Barang <b>{{ $o->nama_barang }}</b>
                            </div>
                            <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <a href="/gudang/masuk/hapus/{{$o->kode_bm}}" class="btn btn-danger">Hapus</a>
                            </div>
                        </div>
                        </div>
                    </div>                
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
        {{ $barangmasuk->links() }}
        <table class="table table-bordered warna">
          <thead>
            <tr>
              <th scope="row">Total Harga Barang Masuk: Rp. {{ number_format($beli,0,',','.') }}</th>
            </tr>
          </tbody>
        </table>
      </div>
@endsection