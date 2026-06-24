<?php

namespace App\Http\Controllers;

use App\Models\Warga;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\Hasil;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function warga()
    {
        $warga = Warga::all();

        return view(
            'laporan.warga',
            compact('warga')
        );
    }

    public function penilaian()
    {
        $warga = Warga::all();

        $kriteria = Kriteria::orderBy('kode_kriteria')->get();

        $matriks = [];

        foreach ($warga as $w)
        {
            foreach ($kriteria as $k)
            {
                $nilai = Penilaian::where(
                    'warga_id',
                    $w->id
                )
                ->where(
                    'kriteria_id',
                    $k->id
                )
                ->value('nilai');

                $matriks[$w->id][$k->id] = $nilai ?? 0;
            }
        }

        return view(
            'laporan.penilaian',
            compact(
                'warga',
                'kriteria',
                'matriks'
            )
        );
    }

    public function ranking()
    {
        $warga = \App\Models\Warga::all();
        $kriteria = \App\Models\Kriteria::orderBy('kode_kriteria')->get();
        $penilaian = \App\Models\Penilaian::all();

        $matriks = [];

        foreach ($warga as $w) {
            foreach ($kriteria as $k) {
                $matriks[$w->id][$k->id] = $penilaian
                    ->where('warga_id', $w->id)
                    ->where('kriteria_id', $k->id)
                    ->first()
                    ->nilai ?? 0;
            }
        }

        // contoh sederhana (lanjutan SAW/TOPSIS kamu)
        $ranking = [];

        foreach ($warga as $w) {
            $nilaiTotal = 0;

            foreach ($kriteria as $k) {
                $nilaiTotal += $matriks[$w->id][$k->id];
            }

            $ranking[] = [
                'nama' => $w->nama,
                'nilai' => round($nilaiTotal, 4)
            ];
        }

        usort($ranking, function ($a, $b) {
            return $b['nilai'] <=> $a['nilai'];
        });

        return view('laporan.ranking', compact('ranking'));
    }

    public function status()
    {
        $hasil = Hasil::with('warga')
                    ->orderBy('ranking')
                    ->get();

        return view(
            'laporan.status',
            compact('hasil')
        );
    }

    public function rekap()
    {
        $hasil = Hasil::with('warga')
                    ->orderBy('ranking')
                    ->get();

        $kriteria = Kriteria::orderBy('kode_kriteria')->get();

        $matriks = [];

        foreach ($hasil as $item)
        {
            foreach ($kriteria as $k)
            {
                $nilai = Penilaian::where('warga_id', $item->warga_id)
                            ->where('kriteria_id', $k->id)
                            ->value('nilai');

                $matriks[$item->warga_id][$k->id] = $nilai ?? 0;
            }
        }

        return view(
            'laporan.rekap',
            compact(
                'hasil',
                'kriteria',
                'matriks'
            )
        );
    }

    public function perhitungan()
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
                $dataWarga = Warga::where(
                    'nama',
                    $item['nama']
                )->first();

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
                    'warga_id' => $dataWarga->id,
                    'nilai_preferensi' => $item['nilai'],
                    'ranking' => $no,
                    'status' => $status
                ]);

                $no++;
            }

        return view(
            'laporan.perhitungan',
            compact(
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
            )
        );
    }

    public function rankingPdf()
    {
        $hasil = Hasil::with('warga')
            ->orderBy('ranking')
            ->get();

        $pdf = Pdf::loadView(
            'laporan.pdf.ranking',
            compact('hasil')
        );

        return $pdf->download('laporan-ranking.pdf');
    }

    public function penilaianPdf()
    {
        $penilaian = Penilaian::with(['warga','kriteria'])->get();

        $pdf = Pdf::loadView('laporan.pdf.penilaian', compact('penilaian'));

        return $pdf->download('laporan-penilaian.pdf');
    }

    public function perhitunganPdf()
    {
        $hasil = Hasil::with('warga')->get();

        $pdf = Pdf::loadView('laporan.pdf.perhitungan', compact('hasil'));

        return $pdf->download('laporan-perhitungan.pdf');
    }

    public function statusPdf()
    {
        $hasil = Hasil::with('warga')->get();

        $pdf = Pdf::loadView('laporan.pdf.status', compact('hasil'));

        return $pdf->download('laporan-status.pdf');
    }

    public function rekapPdf()
    {
        $totalWarga = Warga::count();
        $totalKriteria = Kriteria::count();
        $layak = Hasil::where('status','Layak')->count();
        $cadangan = Hasil::where('status','Cadangan')->count();
        $tidakLayak = Hasil::where('status','Tidak Layak')->count();
        $diterima = Hasil::where('status_persetujuan','diterima')->count();
        $ditolak = Hasil::where('status_persetujuan','ditolak')->count();

        $pdf = Pdf::loadView('laporan.pdf.rekap', compact(
            'totalWarga',
            'totalKriteria',
            'layak',
            'cadangan',
            'tidakLayak',
            'diterima',
            'ditolak'
        ));

        return $pdf->download('laporan-rekap.pdf');
    }
}
