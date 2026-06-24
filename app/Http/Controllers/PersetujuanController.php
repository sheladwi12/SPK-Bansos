<?php

namespace App\Http\Controllers;

use App\Models\Hasil;
use Illuminate\Support\Facades\Auth;

class PersetujuanController extends Controller
{
    public function index()
    {
        $hasil = Hasil::with('warga')
                    ->orderBy('ranking')
                    ->get();

        return view(
            'persetujuan.index',
            compact('hasil')
        );
    }

    public function acc($id)
    {
        $hasil = Hasil::findOrFail($id);

        $hasil->update([
            'disetujui_oleh' => auth()->user()->name,
            'tanggal_acc' => now(),
            'status_persetujuan' => 'diterima'
        ]);

        return back()->with('success', 'Data berhasil disetujui');
    }

    public function terima($id)
    {
        $hasil = Hasil::findOrFail($id);

        $hasil->update([
            'status_persetujuan' => 'diterima',
            'disetujui_oleh' => auth()->user()->name,
            'tanggal_acc' => now()
        ]);

        return back()->with('success', 'Data berhasil diterima');
    }

    public function tolak($id)
    {
        $hasil = Hasil::findOrFail($id);

        $hasil->update([
            'status_persetujuan' => 'ditolak',
            'disetujui_oleh' => auth()->user()->name,
            'tanggal_acc' => now()
        ]);

        return back()->with('success', 'Data berhasil ditolak');
    }
}