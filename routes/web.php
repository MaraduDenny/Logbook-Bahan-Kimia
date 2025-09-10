<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\PemakaianAlatController;
use App\Http\Controllers\BahanController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
});

// Redirect by role route
Route::get('/redirect-by-role', function () {
    if (Auth::check()) {
        $user = Auth::user();
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($user->role === 'staff') {
            return redirect()->route('staff.dashboard');
        } else {
            // Fallback untuk user tanpa role atau role null - arahkan ke staff dashboard
            return redirect()->route('staff.dashboard');
        }
    }
    return redirect('/');
})->middleware(['auth'])->name('redirect-by-role');

// Dashboard Admin
Route::get('/admin/dashboard', [AdminController::class, 'index'])
    ->middleware(['auth'])
    ->name('admin.dashboard');

// Dashboard Staff
Route::get('/staff/dashboard', [StaffController::class, 'index'])
    ->middleware(['auth'])
    ->name('staff.dashboard');

// New: Staff - Daftar Bahan
Route::get('/staff/bahan', [StaffController::class, 'listBahan'])
    ->middleware(['auth'])
    ->name('staff.daftar_bahan_kimia.index');

Route::get('/staff/bahan/create', [BahanController::class, 'create'])
    ->middleware(['auth'])
    ->name('staff.daftar_bahan_kimia.create');

Route::post('/staff/bahan', [BahanController::class, 'store'])
    ->middleware(['auth'])
    ->name('staff.daftar_bahan_kimia.store');

Route::get('/staff/bahan/{id}/tambah', [BahanController::class, 'formTambah'])
    ->middleware(['auth'])
    ->name('staff.bahan.formTambah');

Route::post('/staff/bahan/{id}/tambah', [BahanController::class, 'tambah'])
    ->middleware(['auth'])
    ->name('staff.bahan.tambah');

Route::get('/staff/bahan/{id}/kurangi', [BahanController::class, 'formKurangi'])
    ->middleware(['auth'])
    ->name('staff.bahan.formKurangi');

Route::post('/staff/bahan/{id}/kurangi', [BahanController::class, 'kurangi'])
    ->middleware(['auth'])
    ->name('staff.bahan.kurangi');

Route::delete('/staff/bahan/{id}', [BahanController::class, 'destroy'])
    ->middleware(['auth'])
    ->name('staff.bahan.destroy');

// New: Staff - Riwayat Aktivitas
Route::get('/staff/riwayat', [StaffController::class, 'riwayatAktivitas'])
    ->middleware(['auth'])
    ->name('staff.riwayat.index');

// Staff - Bahan Management
Route::get('/staff/bahan-management', [StaffController::class, 'bahanManagement'])
    ->middleware(['auth'])
    ->name('staff.bahan.management');

// New: Staff - Pemakaian Alat
Route::middleware(['auth'])->group(function () {
    Route::get('/staff/pemakaian-alat', [PemakaianAlatController::class, 'index'])->name('staff.pemakaian_alat.index');
    Route::get('/staff/pemakaian-alat/create', [PemakaianAlatController::class, 'create'])->name('staff.pemakaian_alat.create');
    Route::post('/staff/pemakaian-alat', [PemakaianAlatController::class, 'store'])->name('staff.pemakaian_alat.store');
});

// New: Staff - Penggunaan Bahan
Route::get('/staff/penggunaan-bahan', [StaffController::class, 'penggunaanBahanIndex'])
    ->middleware(['auth'])
    ->name('staff.penggunaan_bahan.index');

// Route::middleware(['auth'])->group(function () {
//     Route::get('/bahan', [BahanController::class, 'index'])->name('bahan.index');
//     Route::get('/bahan/create', [BahanController::class, 'create'])->name('bahan.create');
//     Route::post('/bahan', [BahanController::class, 'store'])->name('bahan.store');
//
//     Route::get('/bahan/{id}/tambah', [BahanController::class, 'formTambah'])->name('bahan.formTambah');
//     Route::post('/bahan/{id}/tambah', [BahanController::class, 'tambah'])->name('bahan.tambah');
//     Route::get('/bahan/{id}/kurangi', [BahanController::class, 'formKurangi'])->name('bahan.formKurangi');
//     Route::post('/bahan/{id}/kurangi', [BahanController::class, 'kurangi'])->name('bahan.kurangi');
//     Route::delete('/bahan/{id}', [BahanController::class, 'destroy'])->name('bahan.destroy');
// });

require __DIR__.'/auth.php';