<?php

namespace App\Http\Controllers;

use App\Models\Warga;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\Hasil;

class PerhitunganController extends Controller
{
    public function index()
    {
        $warga = Warga::all();
        $kriteria = Kriteria::orderBy('kode_kriteria')->get();

        return view('perhitungan.index', compact(
            'warga',
            'kriteria'
        ));
    }

    public function hitung()
    {
        $warga = Warga::all();
        $kriteria = Kriteria::orderBy('kode_kriteria')->get();

        $matriks = [];

        foreach($warga as $w)
        {
            foreach($kriteria as $k)
            {
                $nilai = Penilaian::where('warga_id',$w->id)
                        ->where('kriteria_id',$k->id)
                        ->value('nilai');

                $matriks[$w->id][$k->id] = $nilai ?? 0;
            }
        }

        $normalisasi = [];

        foreach($kriteria as $k)
        {
            $pembagi = 0;

            foreach($warga as $w)
            {
                $pembagi += pow(
                    $matriks[$w->id][$k->id],
                    2
                );
            }

            $pembagi = sqrt($pembagi);

            foreach($warga as $w)
            {
                $normalisasi[$w->id][$k->id] = round(
                    $matriks[$w->id][$k->id] / $pembagi,
                    4
                );
            }
        }

        $terbobot = [];

        foreach ($warga as $w)
        {
            foreach ($kriteria as $k)
            {
                $terbobot[$w->id][$k->id] =
                    round(
                        $normalisasi[$w->id][$k->id] * $k->bobot,
                        4
                    );
            }
        }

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

        $dplus = [];

        foreach ($warga as $w)
        {
            $jumlah = 0;

            foreach ($kriteria as $k)
            {
                $jumlah += pow(
                    $terbobot[$w->id][$k->id] - $aplus[$k->id],
                    2
                );
            }

            $dplus[$w->id] = round(sqrt($jumlah), 4);
        }

        $dmin = [];

        foreach ($warga as $w)
        {
            $jumlah = 0;

            foreach ($kriteria as $k)
            {
                $jumlah += pow(
                    $terbobot[$w->id][$k->id] - $amin[$k->id],
                    2
                );
            }

            $dmin[$w->id] = round(sqrt($jumlah), 4);
        }

        $preferensi = [];

        foreach ($warga as $w)
        {
            $penyebut = $dmin[$w->id] + $dplus[$w->id];

            if ($penyebut == 0)
            {
                $preferensi[$w->id] = 0;
            }
            else
            {
                $preferensi[$w->id] = round(
                    $dmin[$w->id] / $penyebut,
                    4
                );
            }
        }

        $ranking = [];

        foreach ($warga as $w)
        {
            $ranking[] = [
                'warga_id' => $w->id,
                'nama' => $w->nama,
                'nilai' => $preferensi[$w->id]
            ];
        }

        usort($ranking, function($a, $b){
            return $b['nilai'] <=> $a['nilai'];
        });

        Hasil::truncate();

        $no = 1;

        foreach ($ranking as $item)
        {
            if($item['nilai'] >= 0.75)
            {
                $status = 'Layak';
            }
            elseif($item['nilai'] >= 0.60)
            {
                $status = 'Cadangan';
            }
            else
            {
                $status = 'Tidak Layak';
            }

            Hasil::create([
                'warga_id' => $item['warga_id'],
                'nilai_preferensi' => $item['nilai'],
                'ranking' => $no,
                'status' => $status
            ]);

            $no++;
        }
        
            //dd($warga);

        return view('perhitungan.hasil', compact(
            'warga',
            'kriteria',
            'matriks',
            'normalisasi',
            'terbobot',
            'aplus',
            'amin',
            'dplus',
            'dmin',
            'preferensi',
            'ranking'
        ));
    }
}