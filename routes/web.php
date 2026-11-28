<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JobfairController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TesController;
use App\Models\Loker;

Route::get('/', function () {
    $loker = Loker::where('status_loker', 'aktif')->orderBy('nama_loker')->get();
    return view('welcome', compact('loker'));
});

Auth::routes(['register' => false]);

Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::post('/form_daftar', [PendaftaranController::class, 'form_daftar'])->middleware('throttle:60,1')->name('form_daftar');
Route::get('/daftar/{loker}', [PendaftaranController::class, 'tampilkanForm'])->whereNumber('loker')->middleware('throttle:60,1')->name('form_daftar.show');
Route::get('/form_daftar', function () {
    // Formulir dibuka lewat URL langsung, refresh, atau tombol back browser.
    // Tampilkan halaman penjelasan supaya pengguna tahu harus memilih PT dulu.
    return response()->view('pendaftaran.metode_salah', [], 405, ['Allow' => 'POST']);
});
Route::post('/bayar', [PendaftaranController::class, 'bayar'])->middleware('throttle:60,1')->name('bayar');
Route::get('/pembayaran/{code}', [PendaftaranController::class, 'pembayaran'])->where('code', '[A-Za-z0-9_-]+')->middleware('throttle:120,1')->name('pembayaran');
Route::post('/pembayaran/{code}/midtrans', [PendaftaranController::class, 'midtrans'])->where('code', '[A-Za-z0-9_-]+')->middleware('throttle:20,1')->name('pembayaran.midtrans');
Route::get('/bayar', function () {
    return response()->view('pendaftaran.metode_salah', [
        'judul' => 'Halaman Pembayaran Tidak Bisa Dibuka Langsung',
        'pesan' => 'Halaman pembayaran harus dibuka dari link pendaftaran Anda. Gunakan kode pendaftaran untuk melanjutkan pembayaran atau melihat status.',
        'langkah' => [
            'Buka halaman utama, lalu isi kode pendaftaran pada kolom pencarian.',
            'Klik tombol Cari untuk membuka halaman pembayaran Anda.',
            'Upload bukti transfer, lalu lihat hasil pendaftaran.',
        ],
        'utamaLabel' => 'Cek Kode Pendaftaran',
        'utamaUrl' => url('/').'#cari',
        'keduaLabel' => 'Kembali ke Beranda',
        'keduaUrl' => url('/'),
    ], 405, ['Allow' => 'POST']);
});
Route::put('/bukti_pembayaran', [PendaftaranController::class, 'bukti_pembayaran'])->middleware('throttle:60,1')->name('bukti_pembayaran');
Route::get('/hasil/{code}', [PendaftaranController::class, 'hasil'])->where('code', '[A-Za-z0-9_-]+')->middleware('throttle:120,1')->name('hasil');
Route::get('/bukti_pembayaran', function () {
    return response()->view('pendaftaran.metode_salah', [
        'judul' => 'Halaman Upload Bukti Tidak Bisa Dibuka Langsung',
        'pesan' => 'Upload bukti pembayaran harus dilakukan dari halaman pembayaran pendaftaran Anda.',
        'langkah' => [
            'Buka halaman utama, lalu isi kode pendaftaran pada kolom pencarian.',
            'Klik tombol Cari untuk membuka halaman pembayaran Anda.',
            'Pilih file bukti transfer, lalu klik Upload.',
        ],
        'utamaLabel' => 'Cek Kode Pendaftaran',
        'utamaUrl' => url('/').'#cari',
        'keduaLabel' => 'Kembali ke Beranda',
        'keduaUrl' => url('/'),
    ], 405, ['Allow' => 'PUT']);
});
Route::post('/cari', [PendaftaranController::class, 'cari'])->middleware('throttle:60,1')->name('cari');
Route::get('/scan/{code_pendaftaran}', [PendaftaranController::class, 'scan'])->middleware('throttle:60,1')->name('scan');
Route::post('/print_bukti_transfer', [PendaftaranController::class, 'print_bukti_transfer'])->middleware('throttle:30,1')->name('print_bukti_transfer');

Route::get('/data_loker', [HomeController::class, 'data_loker'])->name('data_loker');
Route::post('/tambah_loker', [HomeController::class, 'tambah_loker'])->name('tambah_loker');
Route::get('/edit_loker/{id}', [HomeController::class, 'edit_loker'])->whereNumber('id');
Route::put('/update_loker/{id}', [HomeController::class, 'update_loker'])->whereNumber('id')->name('update_loker');
Route::put('/download_pelamar/{id}', [HomeController::class, 'download_pelamar'])->whereNumber('id')->name('download_pelamar');
Route::delete('/hapus_loker/{id}', [HomeController::class, 'hapus_loker'])->whereNumber('id')->name('hapus_loker');
Route::delete('/hapus_seluruh_pelamar/{id}', [HomeController::class, 'hapus_seluruh_pelamar'])->whereNumber('id')->name('hapus_seluruh_pelamar');

Route::get('/status_pelamar', [HomeController::class, 'status_pelamar'])->name('status_pelamar');
Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
Route::get('/get_data_pelamar', [HomeController::class, 'get_data_pelamar'])->name('get_data_pelamar');
Route::delete('/hapus_pelamar/{id}', [HomeController::class, 'hapus_pelamar'])->whereNumber('id')->name('hapus_pelamar');
Route::get('/edit_pelamar/{id}', [HomeController::class, 'edit_pelamar'])->whereNumber('id')->name('edit_pelamar');
Route::put('/update_pelamar/{id}', [HomeController::class, 'update_pelamar'])->whereNumber('id');
Route::get('/laporan/download', [HomeController::class, 'download_laporan']);

Route::post('/update_status_pembayaran/{id}', [HomeController::class, 'update_status_pembayaran'])->whereNumber('id');

Route::post('disnaker/jobfair/pendaftaran', [JobfairController::class, 'external_pendaftaran'])->middleware('throttle:20,1')->name('external_pendaftaran');

// Halaman peserta tes interview: wajib login dan hanya untuk admin/operator BKK.
Route::middleware(['auth', 'can:akses-tes', 'throttle:120,1'])->group(function () {
    Route::get('/tes', [TesController::class, 'index'])->name('tes.index');
    Route::get('/cari-tes', [TesController::class, 'index'])->name('tes.cari');
});

// Panel admin peserta tes interview.
Route::prefix('tes/admin')->name('tes.')->middleware(['auth', 'throttle:120,1'])->group(function () {
    Route::get('/', [TesController::class, 'adminIndex'])->name('admin');
    Route::post('/', [TesController::class, 'store'])->name('store');
    Route::post('/import', [TesController::class, 'import'])->name('import');
    Route::delete('/bulk-delete', [TesController::class, 'bulkDestroy'])->name('bulk-destroy');
    Route::put('/{id}', [TesController::class, 'update'])->whereNumber('id')->name('update');
    Route::delete('/{id}', [TesController::class, 'destroy'])->whereNumber('id')->name('destroy');
});
