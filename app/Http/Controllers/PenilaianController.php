<?php

namespace App\Http\Controllers;

use App\Models\Warga;
use App\Models\Kriteria;
use App\Models\Penilaian;
use Illuminate\Http\Request;

class PenilaianController extends Controller
{
    public function index()
    {
        $penilaian = Penilaian::with(['warga','kriteria'])->get();

        return view('penilaian.index', compact('penilaian'));
    }

    public function create()
    {
        $warga = Warga::all();
        $kriteria = Kriteria::orderBy('kode_kriteria')->get();

        return view('penilaian.create', compact(
            'warga',
            'kriteria'
        ));
    }

    public function store(Request $request)
    {
        foreach ($request->nilai as $kriteria_id => $nilai)
        {
            Penilaian::updateOrCreate(
                [
                    'warga_id' => $request->warga_id,
                    'kriteria_id' => $kriteria_id
                ],
                [
                    'nilai' => $nilai
                ]
            );
        }

        return redirect()
                ->route('penilaian.index')
                ->with('success', 'Penilaian berhasil disimpan');
    }

    public function edit($id)
    {
        $penilaian = Penilaian::findOrFail($id);

        $warga = Warga::all();
        $kriteria = Kriteria::all();

        return view('penilaian.edit', compact(
            'penilaian',
            'warga',
            'kriteria'
        ));
    }

    public function update(Request $request, $id)
    {
        $penilaian = Penilaian::findOrFail($id);

        $penilaian->update([
            'warga_id' => $request->warga_id,
            'kriteria_id' => $request->kriteria_id,
            'nilai' => $request->nilai
        ]);

        return redirect()
            ->route('penilaian.index')
            ->with('success', 'Data penilaian berhasil diubah');
    }

    public function destroy($id)
    {
        $penilaian = Penilaian::findOrFail($id);

        $penilaian->delete();

        return redirect()
            ->route('penilaian.index')
            ->with('success', 'Data penilaian berhasil dihapus');
    }
}