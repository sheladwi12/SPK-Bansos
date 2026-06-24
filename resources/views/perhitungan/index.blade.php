@extends('layouts.admin')

@section('content')

<div class="card">

    <div class="card-header d-flex justify-content-between align-items-center">
        <h3>Perhitungan Metode TOPSIS</h3>

        <a href="{{ route('perhitungan.hitung') }}" class="btn btn-success">
            Hitung TOPSIS
        </a>
    </div>

    <div class="card-body">

        <h5>Matriks Keputusan</h5>

        <table class="table table-bordered table-striped">

            <thead class="table-dark">

                <tr>
                    <th>No</th>
                    <th>Nama Warga</th>

                    @foreach($kriteria as $k)
                        <th>{{ $k->kode_kriteria }}</th>
                    @endforeach

                </tr>

            </thead>

            <tbody>

                @foreach($warga as $w)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $w->nama }}</td>

                    @foreach($kriteria as $k)

                        @php
                            $nilai = \App\Models\Penilaian::where('warga_id', $w->id)
                                    ->where('kriteria_id', $k->id)
                                    ->first();
                        @endphp

                        <td>
                            {{ $nilai->nilai ?? 0 }}
                        </td>

                    @endforeach

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection