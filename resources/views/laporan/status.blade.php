@extends('layouts.admin')

@section('content')

<div class="card">

    <div class="card-header">
        <h3>Laporan Status Persetujuan</h3>
    </div>

    <div class="card-body">

        <table class="table table-bordered">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Warga</th>
                    <th>Status</th>
                    <th>Nilai Akhir</th>
                    <th>Disetujui Oleh</th>
                    <th>Tanggal ACC</th>
                </tr>
            </thead>

            <tbody>

                @foreach($hasil as $item)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $item->warga->nama }}</td>

                    <td>{{ $item->status }}</td>

                    <td>{{ $item->nilai_preferensi }}</td>

                    <td>{{ $item->disetujui_oleh ?? '-' }}</td>

                    <td>{{ $item->tanggal_acc ?? '-' }}</td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

    <div class="mb-3" style="padding-left: 20px;">

        <a href="{{ route('laporan.status.pdf') }}"
        class="btn btn-danger">

        <i class="fas fa-file-pdf"></i>
        Cetak PDF

        </a>

    </div>

</div>

@endsection