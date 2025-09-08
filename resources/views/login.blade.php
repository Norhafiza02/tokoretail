<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport"content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Login Toko Pak Ja'far</title>
    <link rel="stylesheet"href="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <link href="/css/login.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/js/all.min.js" crossorigin="anonymous"></script>
</head>
<style>
    body {
        background-color: #A8A566;
    }

    .login {
        margin-top: 90px;
    }

    /* Tambahkan style untuk pesan error */
    .text-danger {
        color: #dc3545;
        /* Warna merah Bootstrap untuk error */
        font-size: 0.875em;
        /* Ukuran font lebih kecil */
        margin-top: 0.25rem;
        /* Sedikit margin atas */
    }
</style>

<body class="login">
    <div id="layoutAuthentication">
        <div id="layoutAuthentication_content">
            <main>
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-5">
                            <div class="card shadow-lg border-0 rounded-lg mt-5">
                                {{-- Global Session Error Alert (contoh: error dari AuthController sebelumnya) --}}
                                @if (session('error'))
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        {{ session('error') }}
                                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                @endif
                                <div class="card-header">
                                    <h3 class="text-center font-weight-light my-4">Toko Pak Ja'far</h3>
                                </div>
                                <div class="card-body">
                                    {{-- Gunakan route() helper untuk action form --}}
                                    <form action="{{ route('proses_login') }}" method="POST" id="logForm">
                                        {{-- Laravel CSRF field --}}
                                        @csrf {{-- Ini adalah shorthand untuk {{ csrf_field() }} --}}

                                        <div class="form-group">
                                            {{-- Pesan error khusus untuk gagal login dari AuthController --}}
                                            @error('login_gagal')
                                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                                    <span class="alert-inner--text">{{ $message }}</span>
                                                    <button type="button" class="close" data-dismiss="alert"
                                                        aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                            @enderror

                                            <label class="small mb-1" for="inputUsername">Username</label>
                                            <input class="form-control py-4 @error('username') is-invalid @enderror"
                                                {{-- Tambah class is-invalid --}} id="inputUsername" {{-- Ganti id menjadi inputUsername --}}
                                                name="username" type="text" placeholder="Masukkan Username"
                                                value="{{ old('username') }}" {{-- Pertahankan input sebelumnya --}} required
                                                autofocus /> {{-- Tambah required dan autofocus --}}
                                            {{-- Pesan error validasi untuk field username --}}
                                            @error('username')
                                                <span class="text-danger" role="alert"> {{-- Menggunakan class text-danger --}}
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label class="small mb-1" for="inputPassword">Password</label>
                                            <input class="form-control py-4 @error('password') is-invalid @enderror"
                                                {{-- Tambah class is-invalid --}} id="inputPassword" type="password"
                                                name="password" placeholder="Masukkan Password" required />
                                            {{-- Tambah required --}}
                                            {{-- Pesan error validasi untuk field password --}}
                                            @error('password')
                                                <span class="text-danger" role="alert"> {{-- Menggunakan class text-danger --}}
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>

                                        <div
                                            class="form-group d-flex align-items-center justify-content-between mt-4 mb-0">
                                            <button class="btn btn-primary btn-block" type="submit">Login</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.4.1.min.js" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js" crossorigin="anonymous">
    </script>
    <script src="{{ url('assets/js/scripts.js') }}"></script>
    {{-- Pastikan semua JS yang dibutuhkan untuk Bootstrap di-load dengan benar --}}
</body>

</html>
