@extends('TokoRetail.layouts.main')
@section('container')
    <div class="container">
        <div class="jumbotron jumbotron-fluid">
            <div class="container">
                <a href="/gudang/persediaan" class="btn icon"><i class="fa fa-left-long size"></i></a>
                <br>
                <img src="http://localhost:8000/img/logo.png" style="display:block; margin:auto" width="180px" height="180px">
                <h3 align="center">Tambah Persediaan Barang</h3>
                <br>
            </div>
        </div><br>
    </div>
    <div class="col-lg-8 container">
        <form action="/gudang/persediaan/store" method="post">
            {{ csrf_field() }}
            <div class="mb-3">
                <label for="kode_barang" class="form-label">Kode Barang </label>
                <input type="text" class="form-control @error('kode_barang') is-invalid @enderror" id="kode_barang"
                    name="kode_barang" value="{{ old('kode_barang') }}" autofocus autocomplete="off"
                    onkeydown="javascript: return random_function(event)">
                @error('kode_barang')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="nama_barang" class="form-label">Nama Barang</label>
                <input type="text" class="form-control @error('nama_barang') is-invalid @enderror" id="nama_barang"
                    name="nama_barang" value="{{ old('nama_barang') }}">
                @error('nama_barang')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="harga_beli" class="form-label">Harga Beli</label>
                <input type="number" class="form-control @error('harga_beli') is-invalid @enderror tanpa-rupiah"
                    id="harga_beli" name="harga_beli" value="{{ old('harga_beli') }}">
                @error('harga_beli')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="harga_jual" class="form-label">Harga Jual</label>
                <input type="number" class="form-control @error('harga_jual') is-invalid @enderror" id="harga_jual"
                    name="harga_jual" value="{{ old('harga_jual') }}">
                @error('harga_jual')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="stok" class="form-label">Stok </label>
                <input type="text" class="form-control @error('stok') is-invalid @enderror" id="stok" name="stok"
                    value="{{ old('stok') }}">
                @error('stok')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="satuan" class="form-label">Satuan</label>
                <select name="satuan" id="satuan" class="form-control" required autocomplete="off"
                    onkeydown="javascript: return random_function(event)">
                    <option>Pilih Satuan</option>
                    <option id="satuan" name="satuan">Pcs</option>
                    <option id="satuan" name="satuan">Botol</option>
                    <option id="satuan" name="satuan">Kotak</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="tgl_kedaluwarsa" class="form-label">Tanggal Kedaluwarsa Produk</label>
                <input type="date" class="form-control @error('tgl_kedaluwarsa') is-invalid @enderror"
                    id="tgl_kedaluwarsa" name="tgl_kedaluwarsa" value="{{ old('tgl_kedaluwarsa') }}">
                @error('tgl_kedaluwarsa')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary mb-4" style="display:block; margin:auto">Tambah</button>
        </form>
    </div>

    <script type="text/javascript">
        // Initial check
        checkHarga();

        // Add event listeners to both input fields
        document.getElementById('harga_beli').addEventListener('blur', checkHarga);
        document.getElementById('harga_jual').addEventListener('blur', checkHarga);

        function random_function(evt) {
            var bool = true;
            if (evt.keyCode == 13) {
                bool = false;
            }
            return bool;
        }

        function checkHarga() {
            var hargaBeli = parseFloat(document.getElementById('harga_beli').value);
            var hargaJual = parseFloat(document.getElementById('harga_jual').value);
            var submitButton = document.querySelector('button[type="submit"]');

            if (hargaBeli > hargaJual) {
                Swal.fire({
                    title: 'Perhatian',
                    text: 'Harga beli lebih tinggi dari harga jual',
                    icon: 'warning',
                    confirmButtonText: 'OK'
                })
            }
        }
    </script>

    <style type="text/css">
        i.size {
            font-size: 30px;
        }
    </style>
@endsection
