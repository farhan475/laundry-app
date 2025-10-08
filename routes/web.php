<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OutletController;
use App\Http\Controllers\PaketController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LogController;

// Guest
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
});

// Authenticated
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    // Admin only
    Route::middleware('role:admin')->group(function () {
        Route::resource('outlet', OutletController::class);
        Route::resource('paket', PaketController::class);
        Route::resource('pengguna', UserController::class);
        Route::get('aktivitas', [LogController::class, 'index'])->name('aktivitas.index');
    });

    // Admin + Kasir — semua terkait transaksi dan pelanggan
    Route::middleware('role:admin,kasir')->group(function () {
        Route::resource('pelanggan', PelangganController::class);

        // Prefix dan nama konsisten untuk transaksi
        Route::prefix('transaksi')->name('transaksi.')->group(function () {
            Route::get('/', [TransaksiController::class, 'index'])->name('index');
            Route::get('create', [TransaksiController::class, 'create'])->name('create');
            Route::post('/', [TransaksiController::class, 'store'])->name('store');

            Route::get('{transaksi}', [TransaksiController::class, 'show'])->name('show');
            Route::patch('{transaksi}', [TransaksiController::class, 'updateStatus'])->name('updateStatus');

            // HANYA admin dan kasir bisa cetak dan bayar
            Route::get('{transaksi}/invoice', [TransaksiController::class, 'invoice'])->name('invoice');
            Route::get('{transaksi}/invoice/download', [TransaksiController::class, 'invoiceDownload'])->name('invoice.download');
            Route::post('{transaksi}/bayar', [TransaksiController::class, 'tandaiLunas'])->name('bayar');
        });
    });

    // Admin + Kasir + Owner — laporan saja
    Route::middleware('role:admin,kasir,owner')->group(function () {
        Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('laporan/pdf', [LaporanController::class, 'generatePDF'])->name('laporan.pdf');
        Route::get('laporan/excel', [LaporanController::class, 'generateExcel'])->name('laporan.excel');
    });
});

// Redirect root
Route::get('/', fn() => redirect()->route('login'));
// Welcome page
Route::get('/selamat-datang', [DashboardController::class, 'WelcomeView'])->name('welcome.stats');
