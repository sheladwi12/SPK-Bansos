<?php

namespace App\Http\Controllers;

use App\Models\Warga;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\Hasil;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'jumlahWarga' => Warga::count(),
            'jumlahKriteria' => Kriteria::count(),
            'jumlahPenerima' => Penilaian::distinct('warga_id')->count('warga_id')
        ]);
    }
}