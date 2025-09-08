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
          <h3 align="center">Pemberitahuan</h3>
          <br>
        </div>
      </div>
      <br>
    </div>
    <div class="row justify-content-end">
            <div class="col-md-3">
              <form action="/kasir/keluar" method="GET">
                <div class="input-group mb-3">
                  <input type="search" class="form-control" placeholder="Cari Barang....." name="search">
                  <button class="btn btn-success" type="submit"><i class="fa fa-search"></i></button>
                </div>
              </form>
            </div>
      </div>
<div class="table-responsive">
    <?php
    $date = date("Y-m-d");
    list($year, $month, $day) 
            = explode("-", date('y-m-d'));
    $result = $year.'-'.$month.'-'.$day;

    $stock = \DB::select("SELECT * from barang where stok < 3 ");
    $exp = \DB::select("SELECT * from barang where (DATEDIFF( tgl_kedaluwarsa, '$date') <= 30) AND (MONTH(tgl_kedaluwarsa)-'$month' >=-1) ");
    // $exp = \DB::select("SELECT * from barang where DAY (tgl_kedaluwarsa) - '$day' <= 30 AND DAY(tgl_kedaluwarsa)-'$day' >1 AND (MONTH(tgl_kedaluwarsa)-'$month'=0)");
    ?>

    <table class="table table-bordered warna">
          <thead>
            <tr>
              <th scope="row">Pemberitahuan Stok Barang Yang Hampir Habis</th>
            </tr>
          </tbody>
    </table>
    <table class="table table-striped table-sm">
          <thead>
            <tr>
              <th scope="col">Kode Barang</th>
              <th scope="col">Nama Barang</th>
              <th scope="col">Stok</th>
            </tr>
          </thead>
          <tbody>
                @foreach($stock as $st)
                <tr>
                    <td>{{ $st->kode_barang }}</td>
                    <td>{{ $st->nama_barang }}</td>
                    <td>{{ $st->stok }}</td>
                </tr>
              @endforeach
         </tbody>
    </table>
    <table class="table table-bordered warna">
          <thead>
            <tr>
              <th scope="row">Pemberitahuan Barang Yang Sudah Kedaluwarsa</th>
            </tr>
          </tbody>
    </table>
    <table class="table table-striped table-sm">
          <thead>
            <tr>
              <th scope="col">Kode Barang</th>
              <th scope="col">Nama Barang</th>
              <th scope="col">Stok</th>
              <th scope="col">Tanggal Kedarluwarsa</th>
            </tr>
          </thead>
          <tbody>
                @foreach($exp as $ex)
                <tr>
                    <td>{{ $ex->kode_barang }}</td>
                    <td>{{ $ex->nama_barang }}</td>
                    <td>{{ $ex->stok }}</td>
                    <td>{{ $ex->tgl_kedaluwarsa }}</td>
                </tr>
              @endforeach
         </tbody>
    </table>
</div>   

 <!-- @foreach($stock as $st)
        <li>
            Stok {{$st->nama_barang}} Tersisa {{$st->stok}} {{$st->satuan}}
        </li>
    @endforeach
    @foreach($exp as $ex)
        <li>
            Obat <b>{{$ex->nama_barang}}</b> dengan kode <b>{{$ex->kode_barang}}</b> expired tanggal <b>{{$ex->tgl_kedaluwarsa}}</b> <br> Harap Memperbaharui Barang
        </li>
    @endforeach -->
@endsection