<?php

namespace App\Http\Controllers;

use App\Models\Warga;
use App\Models\Kriteria;
use App\Models\Penilaian;

class HasilController extends Controller
{
    public function index()
    {
        $warga = Warga::all();
        $kriteria = Kriteria::orderBy('kode_kriteria')->get();

        $matriks = [];

        foreach ($warga as $w)
        {
            foreach ($kriteria as $k)
            {
                $nilai = Penilaian::where('warga_id', $w->id)
                    ->where('kriteria_id', $k->id)
                    ->value('nilai');

                $matriks[$w->id][$k->id] = $nilai ?? 0;
            }
        }

        // Normalisasi
        $normalisasi = [];

        foreach ($kriteria as $k)
        {
            $pembagi = 0;

            foreach ($warga as $w)
            {
                $pembagi += pow($matriks[$w->id][$k->id], 2);
            }

            $pembagi = sqrt($pembagi);

            foreach ($warga as $w)
            {
                $normalisasi[$w->id][$k->id] =
                    $pembagi == 0 ? 0 :
                    $matriks[$w->id][$k->id] / $pembagi;
            }
        }

        // Terbobot
        $terbobot = [];

        foreach ($warga as $w)
        {
            foreach ($kriteria as $k)
            {
                $terbobot[$w->id][$k->id] =
                    $normalisasi[$w->id][$k->id] * $k->bobot;
            }
        }

        // A+ dan A-
        $aplus = [];
        $amin = [];

        foreach ($kriteria as $k)
        {
            $kolom = [];

            foreach ($warga as $w)
            {
                $kolom[] = $terbobot[$w->id][$k->id];
            }

            if ($k->jenis == 'benefit')
            {
                $aplus[$k->id] = max($kolom);
                $amin[$k->id] = min($kolom);
            }
            else
            {
                $aplus[$k->id] = min($kolom);
                $amin[$k->id] = max($kolom);
            }
        }

        // D+ dan D-
        $ranking = [];

        foreach ($warga as $w)
        {
            $dplus = 0;
            $dmin = 0;

            foreach ($kriteria as $k)
            {
                $dplus += pow(
                    $terbobot[$w->id][$k->id] - $aplus[$k->id],
                    2
                );

                $dmin += pow(
                    $terbobot[$w->id][$k->id] - $amin[$k->id],
                    2
                );
            }

            $dplus = sqrt($dplus);
            $dmin = sqrt($dmin);

            $preferensi =
                ($dplus + $dmin) == 0
                ? 0
                : $dmin / ($dplus + $dmin);

            $ranking[] = [
                'nama' => $w->nama,
                'nilai' => round($preferensi, 4)
            ];
        }

        usort($ranking, function ($a, $b) {
            return $b['nilai'] <=> $a['nilai'];
        });

        return view('laporan.ranking', compact('ranking'));
    }
}