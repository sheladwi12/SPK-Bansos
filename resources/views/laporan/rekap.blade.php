@extends('layouts.admin')

@section('content')

<div class="card">

    <div class="card-header">
        <h3>Laporan Rekap Penerima Bansos</h3>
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

                    <th>Nilai Akhir</th>
                    <th>Ranking</th>
                    <th>Status</th>

                </tr>

            </thead>

            <tbody>

                @foreach($hasil as $item)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $item->warga->nama }}</td>

                    @foreach($kriteria as $k)

                        <td>
                            {{ $matriks[$item->warga_id][$k->id] }}
                        </td>

                    @endforeach

                    <td>{{ $item->nilai_preferensi }}</td>

                    <td>{{ $item->ranking }}</td>

                    <td>{{ $item->status }}</td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

    <div class="mb-3" style="padding-left: 20px;">

        <a href="{{ route('laporan.rekap.pdf') }}"
        class="btn btn-danger">

        <i class="fas fa-file-pdf"></i>
        Cetak PDF

        </a>

    </div>

</div>

@endsection