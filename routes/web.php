<?php

use App\Http\Controllers\LaporanExportController;
use App\Livewire\Admin\Users\Index as AdminUsersIndex;
use App\Livewire\Auth\ChangePassword;
use App\Livewire\Auth\Login;
use App\Livewire\Dashboard;
use App\Livewire\Laporan\Index as LaporanIndex;
use App\Livewire\Metadata\Index as MetadataIndex;
use App\Livewire\Monev\Index as MonevIndex;
use App\Livewire\PeriodeKunci\Index as PeriodeKunciIndex;
use App\Livewire\PersetujuanLaporan\Index as PersetujuanLaporanIndex;
use App\Livewire\PohonKinerja\Index as PohonKinerjaIndex;
use App\Livewire\RencanaAksi\Index as RencanaAksiIndex;
use App\Livewire\RencanaAksiPerubahan\Index as RencanaAksiPerubahanIndex;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', Login::class)->name('login');
});

Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect()->route('login');
})->name('logout');

Route::middleware(['auth', 'must-change-password'])->group(function () {
    Route::get('/ganti-password', ChangePassword::class)->name('password.edit');

    Route::get('/dashboard', Dashboard::class)->name('dashboard');

    Route::get('/dashboard/eksekutif', fn () => redirect()->route('dashboard'))->name('dashboard.eksekutif');

    Route::get('/admin/users', AdminUsersIndex::class)
        ->middleware('role:Admin Perencana')
        ->name('admin.users.index');

    Route::get('/pohon-kinerja', PohonKinerjaIndex::class)
        ->middleware('permission:pohon-kinerja.view')
        ->name('pohon-kinerja.index');

    Route::get('/rencana-aksi', RencanaAksiIndex::class)
        ->middleware('permission:rencana-aksi.view')
        ->name('rencana-aksi.index');

    Route::get('/rencana-aksi-perubahan', RencanaAksiPerubahanIndex::class)
        ->middleware('permission:rencana-aksi-perubahan.view')
        ->name('rencana-aksi-perubahan.index');

    Route::get('/metadata', MetadataIndex::class)
        ->middleware('role:Admin Perencana')
        ->name('metadata.index');

    Route::get('/monev', MonevIndex::class)
        ->middleware('permission:monev.view')
        ->name('monev.index');

    Route::get('/periode', PeriodeKunciIndex::class)
        ->middleware('permission:period.lock')
        ->name('periode.index');

    Route::get('/laporan', LaporanIndex::class)
        ->middleware('permission:laporan.export')
        ->name('laporan.index');

    Route::get('/persetujuan', PersetujuanLaporanIndex::class)
        ->middleware('permission:laporan.approve-final')
        ->name('persetujuan.index');

    Route::get('/laporan/ekspor-docx', [LaporanExportController::class, 'eksporDocx'])
        ->middleware('permission:laporan.export')
        ->name('laporan.ekspor-docx');

    Route::get('/laporan/ekspor-pdf', [LaporanExportController::class, 'eksporPdf'])
        ->middleware('permission:laporan.export-pdf')
        ->name('laporan.ekspor-pdf');

    Route::get('/laporan/ekspor-xlsx', [LaporanExportController::class, 'eksporXlsx'])
        ->middleware('permission:laporan.export-excel')
        ->name('laporan.ekspor-xlsx');

    Route::get('/laporan/ekspor-csv', [LaporanExportController::class, 'eksporCsv'])
        ->middleware('permission:laporan.export-excel')
        ->name('laporan.ekspor-csv');
});
