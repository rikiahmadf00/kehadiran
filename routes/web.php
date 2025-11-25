<?php

use App\Http\Controllers\SimfonippaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/',[App\Http\Controllers\WelcomeController::class, 'index']);

Route::post('/absensi/store',[App\Http\Controllers\AbsensiController::class, 'store']);
Route::post('/absensi/preview',[App\Http\Controllers\AbsensiController::class, 'preview']);
Route::get('/absensi/get/{id}',[App\Http\Controllers\AbsensiController::class, 'get']);
Route::get('/konfirmasi-kehadiran/get/{nip}', [App\Http\Controllers\KonfirmasiKehadiranController::class, 'get']);
Route::post('/konfirmasi-kehadiran/store', [App\Http\Controllers\KonfirmasiKehadiranController::class, 'store']);

Route::post('pendaftaran/unduh-pdf', [App\Http\Controllers\AbsensiController::class, 'unduh_pdf']);

Route::get('voting-koperasi/get/{nip}', [App\Http\Controllers\KoperasiController::class, 'get_voting']);
Route::get('voting-koperasi/get-kandidat', [App\Http\Controllers\KoperasiController::class, 'get_kandidat']);
Route::post('voting-koperasi/kandidat/store', [App\Http\Controllers\KoperasiController::class, 'store_kandidat']);
Route::post('voting-koperasi/pengurus/store', [App\Http\Controllers\KoperasiController::class, 'store_pengurus']);

Route::get('pemilihan-kandidat-kepengurusan-koperasi', [App\Http\Controllers\KoperasiController::class, 'pemilihan_kandidat']);
Route::get('pemilihan-kepengurusan-koperasi', [App\Http\Controllers\KoperasiController::class, 'pemilihan_kepengurusan']);

Route::get('harmonisasi-perubahan-perpres-25-2021-kla', [App\Http\Controllers\PerubahanPerpresController::class, 'index']);
Route::post('perubahan-perpres', [App\Http\Controllers\PerubahanPerpresController::class, 'store']);

Route::get('store-emeeting', [App\Http\Controllers\AgendaController::class, 'store_emeeting']);
Route::get('konfirmasi-kehadiran-sosialisasi-simfonippav3', [App\Http\Controllers\SimfonippaController::class, 'konfirmasi_kehadiran_sosialisasi']);

Auth::routes();
Route::middleware(['auth'])->group(function () {
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
    Route::get('/report', [App\Http\Controllers\ReportController::class, 'summary'])->name('summary');
    Route::get('/report/get',[App\Http\Controllers\ReportController::class, 'get']);
    Route::get('/report/unduh-pdf',[App\Http\Controllers\ReportController::class, 'unduh_pdf']);
    Route::get('/report/unduh-excel/{id}',[App\Http\Controllers\ReportController::class, 'unduh_excel']);
    Route::get('/report/{id}/show',[App\Http\Controllers\ReportController::class, 'show']);


    Route::get('/report/unduh-pdf-pendaftaran/{id}',[App\Http\Controllers\ReportController::class, 'unduh_pdf_pendaftaran']);
    Route::get('/report/unduh-pendaftaran-pdf/{id}',[App\Http\Controllers\ReportController::class, 'unduh_pendaftaran_pdf']);
    Route::get('/report/unduh-pendaftaran-excel/{id}',[App\Http\Controllers\ReportController::class, 'unduh_pendaftaran_excel']);

    Route::get('profile', [App\Http\Controllers\ProfileController::class, 'index']);
    Route::put('profile/{id}', [App\Http\Controllers\ProfileController::class, 'update']);
    
    Route::get('koperasi/dashboard-utama',[App\Http\Controllers\KoperasiController::class, 'dashboard_utama']);
    Route::get('koperasi/dashboard',[App\Http\Controllers\KoperasiController::class, 'dashboard']);
    Route::get('koperasi/dashboard-pengawas',[App\Http\Controllers\KoperasiController::class, 'dashboard_pengawas']);
    Route::get('koperasi/dashboard-pemilihan',[App\Http\Controllers\KoperasiController::class, 'dashboard_pemilihan']);
    
    Route::resource('kla', App\Http\Controllers\KlaController::class);

    Route::resource('agenda', App\Http\Controllers\AgendaController::class);
    Route::get('konfirmasi-kehadiran/{id}/show',[App\Http\Controllers\KonfirmasiKehadiranController::class, 'show']);
    Route::group(['middleware' => ['admin']], function () {
        Route::resource('user', App\Http\Controllers\UserController::class);
        Route::resource('bank', App\Http\Controllers\BankController::class);


        Route::get('user/get-data/{id}',[App\Http\Controllers\UserController::class, 'get_data']);
        Route::get('user/get/option',[App\Http\Controllers\UserController::class, 'option']);
        Route::get('user/get/autocomplete',[App\Http\Controllers\UserController::class, 'autocomplete']);
    });
});

Route::get('/konfirmasi-kehadiran/{slug}', [App\Http\Controllers\WelcomeController::class, 'confirm'])->where('slug', '[\w\d\-\_]+');
Route::get('/{slug}', [App\Http\Controllers\WelcomeController::class, 'show'])->where('slug', '[\w\d\-\_]+');

Route::get('/artisan/{artisan}', function ($artisan) {
    $output = [];
    Artisan::call($artisan, $output);
    dd('success');
});
