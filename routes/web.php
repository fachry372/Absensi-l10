<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\RedirectController;
use App\Http\Controllers\Kelas\AbsensiController;
use App\Http\Controllers\Pengawas\GuruController;
use App\Http\Controllers\Pengawas\AbsensiController as PengawasAbsensiController;
use App\Http\Controllers\AbsensiExportController;
use App\Http\Controllers\Kelas\DashboardController as KelasDashboardController;
use App\Http\Controllers\Pengawas\DashboardController as PengawasDashboardController;

// // Halaman awal
// Route::get('/', fn() => view('welcome'));

// Tampilkan form login custom
Route::get('/', fn() => view('custom-login'))->name('login')->middleware('guest');

// Proses login
Route::post('/login', function (Request $request) {
    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials, $request->filled('remember'))) {
        $request->session()->regenerate();
        return redirect()->intended('/dashboard');
    }

    return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
});

// Redirect setelah login
Route::get('/redirect', RedirectController::class)->middleware(['auth', 'verified'])->name('dashboard');

// Profile routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// =====================
// Routes untuk Role Kelas
// =====================
Route::middleware(['auth', 'role:kelas'])->prefix('kelas')->name('kelas.')->group(function () {
    Route::get('/dashboard', [KelasDashboardController::class, 'index'])->name('dashboard');

    Route::resource('/absensi', AbsensiController::class);

    Route::get('/absensi/{guru}/edit-by-guru', [AbsensiController::class, 'editByGuru'])->name('absensi.editByGuru');
    Route::put('/absensi/{guru}/update-by-guru', [AbsensiController::class, 'updateByGuru'])->name('absensi.updateByGuru');
    Route::delete('/absensi/guru/{guru_id}', [AbsensiController::class, 'destroyByGuru'])->name('absensi.destroyByGuru');
    Route::delete('/absensi/guru/{guru_id}/delete-all', [AbsensiController::class, 'destroyAllByGuru'])->name('absensi.destroyAllByGuru');

    Route::get('/absensi/guru/{guru}/edit-multiple', [AbsensiController::class, 'editMultiple'])->name('absensi.editMultiple');
    Route::put('/absensi/guru/{guru}/update-multiple', [AbsensiController::class, 'updateMultiple'])->name('absensi.updateMultiple');

    Route::delete('/absensi/{guru_id}/delete-by-date', [AbsensiController::class, 'destroyByGuruByDate'])->name('absensi.destroyByGuruByDate');

    Route::get('/absensi/kelas', [AbsensiController::class, 'indexByKelas'])->name('kelas.absensi.index');

    Route::post('/absensi/{guru}/kirim-wa', [AbsensiController::class, 'kirimKonfirmasi'])
    ->name('absensi.kirimWA');


});

// =====================
// Routes untuk Role Pengawas
// =====================
Route::middleware(['auth', 'role:pengawas'])->prefix('pengawas')->name('pengawas.')->group(function () {
    Route::get('/dashboard', [PengawasDashboardController::class, 'index'])->name('dashboard');

    Route::resource('/guru', GuruController::class);

    Route::get('/absensi', [PengawasAbsensiController::class, 'index'])->name('absensi.index');
    Route::get('/absensi/semua', [PengawasAbsensiController::class, 'showAll'])->name('absensi.semua'); // pakai semua

    Route::get('/absensi/semua/export-xlsx', [AbsensiExportController::class, 'exportAll'])->name('absensi.exportAll');

    Route::get('/absensi/{kelas}', [PengawasAbsensiController::class, 'show'])->name('absensi.show');
    Route::get('/absensi/{kelas}/export-xlsx', [AbsensiExportController::class, 'export'])->name('absensi.export');


    Route::resource('users', \App\Http\Controllers\Pengawas\UserController::class);

    Route::get('/absensi/guru/{guru}/input-jumlah', [PengawasAbsensiController::class, 'formInputPerGuru'])->name('absensi.inputJml');
    Route::post('/absensi/guru/{guru}/input-jumlah', [PengawasAbsensiController::class, 'storeJumlah'])->name('absensi.storeJumlah');

    Route::resource('jurusan', \App\Http\Controllers\Pengawas\JurusanController::class);

    Route::get('/absensi/kirim-wa/{guru}', [AbsensiController::class, 'kirimWa'])->name('absensi.kirimWa');

});


Route::get('/pengawas/absensi/tanggal/{guruId}', [PengawasAbsensiController::class, 'getTanggalByGuru'])
    ->name('pengawas.absensi.tanggal');


// Routes auth default dari Laravel Breeze
require __DIR__ . '/auth.php';
