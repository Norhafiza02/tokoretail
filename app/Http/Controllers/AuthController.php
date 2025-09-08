<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException; // Tambahkan ini

class AuthController extends Controller
{
    protected $redirectToLevel = [
        'PemilikToko' => '/pemilik',
        'Gudang' => '/gudang',
        'Kasir' => '/kasir',
        'default' => '/dashboard', // Atau '/' jika tidak ada dashboard umum
    ];

    public function index()
    {
        return view('login');
    }

    public function proses_login(Request $request)
    {
        // 1. Validasi input
        $request->validate(
            [
                'username' => 'required',
                'password' => 'required',
            ],
            // Pesan validasi kustom
            [
                'username.required' => 'Username wajib diisi.',
                'password.required' => 'Password wajib diisi.',
            ]
        );

        $kredensil = $request->only('username', 'password');

        // 2. Coba autentikasi
        if (Auth::attempt($kredensil)) {
            $user = Auth::user();

            // Mendapatkan jalur pengalihan berdasarkan level pengguna
            $redirectPath = $this->redirectToLevel[$user->level] ?? $this->redirectToLevel['default'];

            // Mengalihkan ke halaman yang dituju atau default
            return redirect()->intended($redirectPath);
        }

        // 3. Jika autentikasi gagal, kembali ke halaman login dengan pesan error
        throw ValidationException::withMessages([
            'login_gagal' => 'Username atau Password salah!',
        ]);
        // Alternatif (jika tidak ingin throw ValidationException):
        // return redirect()->back()->withInput($request->only('username'))->withErrors([
        //     'login_gagal' => 'Username atau Password salah!'
        // ]);
    }

    public function logout(Request $request)
    {
        $request->session()->flush();
        Auth::logout();
        return redirect()->route('login'); // Menggunakan named route
    }
}
