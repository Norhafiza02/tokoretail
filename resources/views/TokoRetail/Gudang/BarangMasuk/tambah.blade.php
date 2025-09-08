@extends('TokoRetail.layouts.main')
@section('container')
<div class="container">
    <div class="jumbotron jumbotron-fluid">
        <div class="container">
          <a href="/gudang/masuk" class="btn icon"><i class="fa fa-left-long size"></i></a>
          <br>
          <img src="http://localhost:8000/img/logo.png" style="display:block; margin:auto" width="180px" height="180px">
          <h3 align="center">Tambah Barang Masuk</h3>
          <br>
        </div>
    </div><br>
</div>
<div class="col-lg-8 container">
    <form action="/gudang/masuk/store" method="post" >
    {{csrf_field()}}
    <div class="mb-3">
        <label for="kode_bm" class="form-label">Kode Barang Masuk</label>
        <input type="text" class="form-control @error('kode_bm') is-invalid @enderror" readonly="" value="{{ 'BM-'.$kd }}" id="kode_bm" name="kode_bm" value="{{old('kode_bm')}}">
        @error('kode_bm')
            <div class="alert alert-danger">{{$message}}</div>
        @enderror
    </div>

    <?php
        $barang = \DB::select("SELECT * from barang");
    ?>

    <div class="mb-3">
        <label for="kode_barang" class="form-label">Kode Barang</label>
        <input type="number" class="form-control @error('kode_barang') is-invalid @enderror" id="kode_barang" name="kode_barang" value="{{old('kode_barang')}}" autofocus autocomplete="off" onkeydown="javascript: return random_function(event)">
        @error('kode_barang')
            <div class="alert alert-danger">{{$message}}</div>
        @enderror
    </div>

    <!-- <div class="mb-3">
        <label for="tanggal_masuk" class="form-label">Tanggal Masuk</label>
        <input type="date" class="form-control @error('tanggal_masuk') is-invalid @enderror" id="tanggal_masuk" name="tanggal_masuk" value="{{old('tanggal_masuk')}}">
        @error('tanggal_masuk')
            <div class="alert alert-danger">{{$message}}</div>
        @enderror
    </div> -->

    <div class="mb-3">
        <label for="nama_barang" class="form-label">Nama Barang</label>
        <input type="text" class="form-control @error('nama_barang') is-invalid @enderror" readonly id="nama_barang" name="nama_barang" value="{{old('nama_barang')}}">
        @error('nama_barang')
            <div class="alert alert-danger">{{$message}}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="stok" class="form-label">Stok </label>
        <input type="text" class="form-control @error('stok') is-invalid @enderror" id="stok" name="stok" value="{{old('stok')}}">
        @error('stok')
            <div class="alert alert-danger">{{$message}}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="satuan" class="form-label">Satuan </label>
        <input type="text" class="form-control @error('satuan') is-invalid @enderror" readonly id="satuan" name="satuan" value="{{old('satuan')}}">
        @error('satuan')
            <div class="alert alert-danger">{{$message}}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="harga" class="form-label">Harga</label>
        <input type="text" class="form-control @error('harga') is-invalid @enderror" id="harga" name="harga" value="{{old('harga')}}" readonly>
        @error('harga')
            <div class="alert alert-danger">{{$message}}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="tgl_kedaluwarsa" class="form-label">Tanggal Kedaluwarsa Barang</label>
        <input type="date" class="form-control @error('tgl_kedaluwarsa') is-invalid @enderror" id="tgl_kedaluwarsa" name="tgl_kedaluwarsa" value="{{old('tgl_kedaluwarsa')}}">
        @error('tgl_kedaluwarsa')
            <div class="alert alert-danger">{{$message}}</div>
        @enderror
    </div>
    
    <button type="submit" onclick="myFunction()" class="btn btn-primary" style="display:block; margin:auto">Tambah</button>
    </form>
</div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
<script type="text/javascript">
    $("#kode_barang").change(function(){
        var id = $("#kode_barang").val();
        $.ajax({    
            headers:{
                'X-CSRF-TOKEN' : $('meta[name="csrf-token"]').attr('content')
            },
        type:'get',
        url:"/gudang/persediaan/show",
        data:{'kode_barang':id},
        dataType:'json',
        success:function(data){
            console.log(data)
            $("#nama_barang").val(data[0].nama_barang);
            $("#satuan").val(data[0].satuan);
            $("#harga").val(data[0].harga_beli);
        },
        error:function(error){
            console.log(error);
        }
        });
    });
</script>

<script type="text/javascript">
    function random_function(evt){
        var bool=true;
        if(evt.keyCode==13){
            bool=false;
        }
        return bool;
    }
</script>

<style type="text/css">
    i.size{
      font-size: 30px;
    }
</style>
@endsection