@extends('TokoRetail.layouts.main')
@section('container')
<div class="container">
    <div class="jumbotron jumbotron-fluid">
        <div class="container">
          <a href="/gudang/persediaan" class="btn icon"><i class="fa fa-left-long size"></i></a>
          <br>
          <img src="http://localhost:8000/img/logo.png" style="display:block; margin:auto" width="180px" height="180px">
          <h3 align="center">Update Persediaan Barang</h3>
          <br>
        </div>
    </div><br>
</div>
<div class="col-lg-8 container">
    <form action="/gudang/persediaan/update" method="post" >
        {{csrf_field()}}
        @foreach($barang as $b)
            <input type="hidden" name="kode_barang" value="{{$b->kode_barang}}">

            <label for="kode_barang">Kode Obat</label><br>
            <input type="text" class="form-control" readonly="" name="kode_barang" value="{{$b->kode_barang}}"><br>

            <label for="nama_barang">Nama Obat</label><br>
            <input type="text" class="form-control" name="nama_barang" value="{{$b->nama_barang}}"> <br>
                        
            <label for="harga_beli">Harga Beli</label><br>
            <input type="text" class="form-control" name="harga_beli" value="{{$b->harga_beli}}"> <br>
            
            <label for="harga_jual">Harga Jual</label><br>
            <input type="text" class="form-control" name="harga_jual" value="{{$b->harga_jual}}"> <br>

            <label for="stok">Stok</label><br>
            <input type="text" class="form-control" name="stok" value="{{$b->stok}}"> <br>

            <div class="mb-3">
              <label for="satuan" class="form-label">Satuan</label>
              <select name="satuan" id="satuan" class="form-control" required>
                <option>{{$b->satuan}}</option>
                <option id="satuan" name="satuan">Pcs</option>
                <option id="satuan" name="satuan">Botol</option>
                <option id="satuan" name="satuan">Kotak</option>
              </select>
            </div>

            <label for="tgl_kedaluwarsa">Tanggal Kedaluwarsa Produk</label><br>
            <input type="date" class="form-control" name="tgl_kedaluwarsa" value="{{$b->tgl_kedaluwarsa}}"> <br>

            <input style="display:block; margin:auto" class=" btn btn-primary" type="submit" value="Update" onclick="myFunction()">
    </form>
    @endforeach
</div>
@endsection