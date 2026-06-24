@extends('layouts.admin')

@section('content')

<div class="card">

    <div class="card-header">
        <h3>Hasil Perhitungan TOPSIS</h3>
    </div>

    {{-- ================= NORMALISASI ================= --}}
    <div class="card-body">

        <h5>Matriks Normalisasi</h5>

        <table class="table table-bordered">

            <thead class="table-dark">
                <tr>
                    <th>Nama Warga</th>
                    @foreach($kriteria as $k)
                        <th>{{ $k->kode_kriteria }}</th>
                    @endforeach
                </tr>
            </thead>

            <tbody>

                @foreach($warga as $w)
                <tr>
                    <td>{{ $w->nama }}</td>

                    @foreach($kriteria as $k)
                        <td>
                            {{ $normalisasi[$w->id][$k->id] ?? 0 }}
                        </td>
                    @endforeach
                </tr>
                @endforeach

            </tbody>

        </table>

    </div>

    {{-- ================= TERBOBOT ================= --}}
    <div class="card-body">

        <h5>Matriks Normalisasi Terbobot</h5>

        <table class="table table-bordered">

            <thead class="table-dark">
                <tr>
                    <th>Nama Warga</th>
                    @foreach($kriteria as $k)
                        <th>{{ $k->kode_kriteria }}</th>
                    @endforeach
                </tr>
            </thead>

            <tbody>

                @foreach($warga as $w)
                <tr>
                    <td>{{ $w->nama }}</td>

                    @foreach($kriteria as $k)
                        <td>
                            {{ $terbobot[$w->id][$k->id] ?? 0 }}
                        </td>
                    @endforeach

                </tr>
                @endforeach

            </tbody>

        </table>

    </div>

    {{-- ================= A+ DAN A- ================= --}}
    <div class="card-body">

        <h5>Solusi Ideal Positif (A+)</h5>

        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    @foreach($kriteria as $k)
                        <th>{{ $k->kode_kriteria }}</th>
                    @endforeach
                </tr>
            </thead>

            <tbody>
                <tr>
                    @foreach($kriteria as $k)
                        <td>{{ $aplus[$k->id] ?? 0 }}</td>
                    @endforeach
                </tr>
            </tbody>
        </table>

        <h5 class="mt-3">Solusi Ideal Negatif (A-)</h5>

        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    @foreach($kriteria as $k)
                        <th>{{ $k->kode_kriteria }}</th>
                    @endforeach
                </tr>
            </thead>

            <tbody>
                <tr>
                    @foreach($kriteria as $k)
                        <td>{{ $amin[$k->id] ?? 0 }}</td>
                    @endforeach
                </tr>
            </tbody>
        </table>

    </div>

    {{-- ================= RANKING ================= --}}
    <div class="card-body">

        <h5>Hasil Ranking TOPSIS</h5>

        <table class="table table-bordered">

            <thead class="table-dark">
                <tr>
                    <th>Ranking</th>
                    <th>Nama Warga</th>
                    <th>Nilai Preferensi</th>
                </tr>
            </thead>

            <tbody>

                @foreach($ranking as $item)
                <tr @if($loop->iteration == 1) class="table-success" @endif>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item['nama'] }}</td>
                    <td>{{ $item['nilai'] }}</td>
                </tr>
                @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection