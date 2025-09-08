<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('login');
});

Route::get('login','App\Http\Controllers\AuthController@index')->name('login');
Route::post('proses_login','App\Http\Controllers\AuthController@proses_login')->name('proses_login');
Route::get('logout','App\Http\Controllers\AuthController@logout')->name('logout');

// auth
// auth -> Pemilik || Gudang || Kasir
Route::group(['middleware' => ['auth']], function(){
    Route::group(['middleware' => ['cek_login::PemilikToko']], function(){
        Route::get('/pemilik','App\Http\Controllers\SidebarPemilikController@index')->name('/pemilik');   
    });
    Route::group(['middleware' => ['cek_login::Gudang']], function(){
        Route::get('/gudang','App\Http\Controllers\SidebarGudangController@index')->name('/gudang');   
    });
    Route::group(['middleware' => ['cek_login::Kasir']], function(){
        Route::get('/kasir','App\Http\Controllers\SidebarKasirController@index')->name('/kasir');   
    });
});

// Pemilik Toko
// Route::get('/pemilik', function () {
//     return view('TokoRetail.layouts.sidebarpemilik');
// });
Route::get('/pemilik','SidebarPemilikController@index');
Route::get('/pemilik/persediaan','PersediaanPemilikController@index');
Route::get('/pemilik/masuk','BarangMasukPemilikController@index');
Route::get('/pemilik/keluar','BarangKeluarPemilikController@index');
Route::get('/pemilik/pemberitahuan','PemberitahuanPemilikController@index');


// Gudang
// Route::get('/gudang', function () {
//     return view('TokoRetail.layouts.sidebargudang');
// });
Route::get('/gudang','SidebarGudangController@index');
Route::get('/gudang/persediaan','PersediaanGudangController@index');
Route::get('/gudang/persediaan/tambah','PersediaanGudangController@tambah');
Route::post('/gudang/persediaan/store','PersediaanGudangController@store');
Route::get('/gudang/persediaan/edit/{kode_barang}','PersediaanGudangController@edit');
Route::post('/gudang/persediaan/update','PersediaanGudangController@update');
Route::get('/gudang/persediaan/hapus/{kode_barang}','PersediaanGudangController@hapus');
Route::get('/gudang/persediaan/show','PersediaanGudangController@show');

Route::get('/gudang/masuk','BarangMasukGudangController@index');
Route::get('/gudang/masuk/tambah','BarangMasukGudangController@tambah');
Route::post('/gudang/masuk/store','BarangMasukGudangController@store');
Route::get('/gudang/masuk/hapus/{kode_bm}','BarangMasukGudangController@hapus');

Route::get('/gudang/pemberitahuan','PemberitahuanGudangController@index');



// Kasir
// Route::get('/kasir', function () {
//     return view('TokoRetail.layouts.sidebarkasir');
// });
Route::get('/kasir','SidebarKasirController@index');
Route::get('/kasir/persediaan','PersediaanKasirController@index');

Route::get('/kasir/keluar','BarangKeluarKasirController@index');
Route::get('/kasir/keluar/tambah','BarangKeluarKasirController@tambah');
Route::post('/kasir/keluar/store','BarangKeluarKasirController@store');
Route::get('/kasir/keluar/hapus/{kode_bk}','BarangKeluarKasirController@hapus');
Route::get('/kasir/keluar/cetaktgl','BarangKeluarKasirController@cetakPertanggal');
Route::get('/kasir/keluar/cetak/{tglAwal}/{tglAkhir}','BarangKeluarKasirController@cetak');
Route::get('/kasir/pemberitahuan','PemberitahuanKasirController@index');