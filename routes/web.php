<?php

use App\Http\Controllers\AnalisisTemuanController;
use App\Http\Controllers\AuditorController;
use App\Http\Controllers\PenilaianManualController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KompetensiAuditorController;
use App\Http\Controllers\LibraryLaporanController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PelatihanController;
use App\Http\Controllers\PerjalananDinasController;
use App\Http\Controllers\PkatController;
use App\Http\Controllers\TindakLanjutController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::redirect('/', '/ringkasan');
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    // Pemimpin Divisi dan Auditor.
    Route::get('/ringkasan', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/kompetensi-auditor', [KompetensiAuditorController::class, 'index'])->name('kompetensi-auditor.index');
    Route::get('/pkat-audit-rating', [PkatController::class, 'index'])->name('pkat.index');
    Route::get('/gap-tindak-lanjut', [TindakLanjutController::class, 'index'])->name('tindak-lanjut.index');
    Route::get('/analisis-temuan', [AnalisisTemuanController::class, 'index'])->name('analisis-temuan.index');
    Route::get('/library-laporan', [LibraryLaporanController::class, 'index'])->name('library-laporan.index');
    Route::get('/laporan-wajib', [LibraryLaporanController::class, 'laporanWajib'])->name('laporan-wajib.index');
    Route::get('/dokumen/{dokumen}/unduh', [LibraryLaporanController::class, 'unduh'])->name('dokumen.unduh');
    Route::resource('pelatihan', PelatihanController::class)->only(['index', 'store', 'destroy']);

    // Khusus Pemimpin Divisi.
    Route::middleware('role:pindiv')->group(function () {
        Route::post('/dokumen', [LibraryLaporanController::class, 'store'])->name('dokumen.store');
        Route::post('/catatan-eksternal/import', [LibraryLaporanController::class, 'importCatatan'])->name('catatan-eksternal.import');
        Route::post('/kompetensi-auditor/auditor', [AuditorController::class, 'store'])->name('auditor.store');
        Route::post('/pkat-audit-rating/unit', [PkatController::class, 'store'])->name('pkat.store');
        Route::post('/pkat-audit-rating/exit-meeting', [PkatController::class, 'storeExit'])->name('pkat.exit.store');
        Route::put('/pkat-audit-rating/exit-meeting/{exitMeeting}', [PkatController::class, 'updateExit'])->name('pkat.exit.update');
        Route::put('/pkat-audit-rating/jadwal', [PkatController::class, 'updateJadwal'])->name('pkat.jadwal.update');
        Route::put('/pkat-audit-rating/rating', [PkatController::class, 'updateRating'])->name('pkat.rating.update');
        Route::delete('/pkat-audit-rating/rating/{unitKerja}', [PkatController::class, 'destroyRating'])->name('pkat.rating.destroy');
        Route::delete('/pkat-audit-rating/tahun/{tahun}', [PkatController::class, 'destroyTahun'])->whereNumber('tahun')->name('pkat.tahun.destroy');
        Route::post('/pkat-audit-rating/sla', [PkatController::class, 'storeSla'])->name('pkat.sla.store');
        Route::put('/pkat-audit-rating/sla/{laporan}', [PkatController::class, 'updateSla'])->name('pkat.sla.update');
        Route::delete('/pkat-audit-rating/sla/{laporan}', [PkatController::class, 'destroySla'])->name('pkat.sla.destroy');
        Route::put('/kompetensi-auditor/{auditor}/penilaian', [PenilaianManualController::class, 'update'])->name('penilaian.update');
        Route::resource('perjalanan-dinas', PerjalananDinasController::class)
            ->parameters(['perjalanan-dinas' => 'perjalananDina'])
            ->only(['index', 'store', 'update', 'destroy']);
    });
});
