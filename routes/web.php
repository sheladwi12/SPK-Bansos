<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Models\Warga;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\Hasil;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\WargaController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\PerhitunganController;
use App\Http\Controllers\HasilController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PersetujuanController;

/*
|--------------------------------------------------------------------------
| ROOT
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});


/*Route::get('/', function () {
    return redirect()->route('login');
});
|--------------------------------------------------------------------------
| DASHBOARD GATEWAY (REDIRECT ROLE)
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {

    $user = Auth::user();

    if ($user->role === 'kepala_desa') {
        return redirect()->route('dashboard.kades');
    }

    return redirect()->route('dashboard.petugas');

})->middleware('auth')->name('dashboard');

/*
|--------------------------------------------------------------------------
| DASHBOARD VIEW
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/dashboard-petugas', function () {

        $totalWarga = Warga::count();
        $totalKriteria = Kriteria::count();
        $totalPenilaian = Penilaian::count();
        $totalHasil = Hasil::count();

        return view('petugas.dashboard', compact(
            'totalWarga',
            'totalKriteria',
            'totalPenilaian',
            'totalHasil'
        ));

    })->name('dashboard.petugas');

    Route::get('/dashboard-kades', function () {

        $totalWarga = Warga::count();
        $totalHasil = Hasil::count();

        return view('kades.dashboard', compact(
            'totalWarga',
            'totalHasil'
        ));

    })->name('dashboard.kades');

});

/*
|--------------------------------------------------------------------------
| MASTER DATA
|--------------------------------------------------------------------------
*/

Route::resource('warga', WargaController::class);
Route::resource('kriteria', KriteriaController::class);

/*
|--------------------------------------------------------------------------
| PENILAIAN
|--------------------------------------------------------------------------
*/

Route::resource('penilaian', PenilaianController::class);

/*
|--------------------------------------------------------------------------
| PERHITUNGAN
|--------------------------------------------------------------------------
*/

Route::get('/perhitungan', [PerhitunganController::class,'index'])->name('perhitungan.index');
Route::get('/perhitungan/hitung', [PerhitunganController::class,'hitung'])->name('perhitungan.hitung');

/*
|--------------------------------------------------------------------------
| HASIL
|--------------------------------------------------------------------------
*/

Route::get('/hasil', [HasilController::class,'index'])->name('hasil.index');

/*
|--------------------------------------------------------------------------
| LAPORAN
|--------------------------------------------------------------------------
*/

Route::prefix('laporan')->name('laporan.')->group(function () {

    Route::get('/penilaian', [LaporanController::class,'penilaian'])->name('penilaian');
    Route::get('/ranking', [LaporanController::class,'ranking'])->name('ranking');
    Route::get('/perhitungan', [LaporanController::class,'perhitungan'])->name('perhitungan');
    Route::get('/status', [LaporanController::class,'status'])->name('status');
    Route::get('/rekap', [LaporanController::class,'rekap'])->name('rekap');

});

Route::get('/laporan/ranking/pdf',
    [LaporanController::class, 'rankingPdf'])
    ->name('laporan.ranking.pdf');
    
Route::get('/laporan/penilaian/pdf', [LaporanController::class, 'penilaianPdf'])
    ->name('laporan.penilaian.pdf');

Route::get('/laporan/perhitungan/pdf', [LaporanController::class, 'perhitunganPdf'])
    ->name('laporan.perhitungan.pdf');

Route::get('/laporan/status/pdf', [LaporanController::class, 'statusPdf'])
    ->name('laporan.status.pdf');

Route::get('/laporan/rekap/pdf', [LaporanController::class, 'rekapPdf'])
    ->name('laporan.rekap.pdf');
/*
|--------------------------------------------------------------------------
| PERSETUJUAN (KADES)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/persetujuan', [PersetujuanController::class, 'index'])
        ->name('persetujuan.index');

    Route::post('/persetujuan/{id}/terima', [PersetujuanController::class, 'terima'])
        ->name('persetujuan.terima');

    Route::post('/persetujuan/{id}/tolak', [PersetujuanController::class, 'tolak'])
        ->name('persetujuan.tolak');

});

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/



require __DIR__.'/auth.php';