<?php

namespace App\Http\Controllers;

use App\Models\Warga;
use Illuminate\Http\Request;

class WargaController extends Controller
{
    public function index()
    {
        $warga = Warga::all();

        return view('warga.index', compact('warga'));
    }

    public function create()
    {
        return view('warga.create');
    }

    public function store(Request $request)
    {
        Warga::create($request->all());

        return redirect('/warga')
            ->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $warga = Warga::findOrFail($id);

        return view('warga.edit', compact('warga'));
    }

    public function update(Request $request, $id)
    {
        $warga = Warga::findOrFail($id);

        $warga->update($request->all());

        return redirect()->route('warga.index')
                    ->with('success', 'Data berhasil diubah');
    }

    public function destroy($id)
    {
        Warga::destroy($id);

        return redirect()->route('warga.index')
            ->with('success', 'Data berhasil dihapus');
    }
}