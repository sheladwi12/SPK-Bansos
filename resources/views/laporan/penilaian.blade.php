@extends('layouts.admin')

@section('content')

<div class="card">

    <div class="card-header">

        <h3>Laporan Penilaian Warga</h3>

    </div>

    <div class="card-body">

        <table class="table table-bordered">

            <thead>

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

                        <td>
                            {{ $matriks[$w->id][$k->id] }}
                        </td>

                    @endforeach

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

    <div class="mb-3" style="padding-left: 20px;">

        <a href="{{ route('laporan.penilaian.pdf') }}"
        class="btn btn-danger">

        <i class="fas fa-file-pdf"></i>
        Cetak PDF

        </a>

    </div>


</div>

@endsection