@extends('layouts.admin')

@section('content')

<div class="card">

    <div class="card-header d-flex justify-content-between">

        <h3>Persetujuan Kepala Desa</h3>

    </div>

    <div class="card-body">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table class="table table-bordered">

            <thead>

                <tr>
                    <th>No</th>
                    <th>Nama Warga</th>
                    <th>Nilai Akhir</th>
                    <th>Ranking</th>
                    <th>Status</th>
                    <th>Disetujui Oleh</th>
                    <th>Tanggal ACC</th>
                    <th>Aksi</th>
                </tr>

            </thead>

            <tbody>

            @foreach($hasil as $item)

            <tr>

                <td>{{ $loop->iteration }}</td>

                <td>{{ $item->warga->nama ?? '-' }}</td>

                <td>{{ $item->nilai_preferensi ?? '-' }}</td>

                <td>{{ $item->ranking ?? '-' }}</td>

                <td>
                    @if($item->status_persetujuan == 'diterima')
                        <span class="badge bg-success">Diterima</span>

                    @elseif($item->status_persetujuan == 'ditolak')
                        <span class="badge bg-danger">Ditolak</span>

                    @else
                        <span class="badge bg-warning">
                            Menunggu Persetujuan
                        </span>
                    @endif
                </td>

                <td>{{ $item->disetujui_oleh ?? '-' }}</td>

                <td>
                    {{ $item->tanggal_acc
                        ? \Carbon\Carbon::parse($item->tanggal_acc)->format('d-m-Y')
                        : '-'
                    }}
                </td>

                <td>

                    @if($item->status_persetujuan == null)

                        <form action="{{ route('persetujuan.terima',$item->id) }}"
                            method="POST"
                            style="display:inline">
                            @csrf
                            <button class="btn btn-success btn-sm">
                                Terima
                            </button>
                        </form>

                        <form action="{{ route('persetujuan.tolak',$item->id) }}"
                            method="POST"
                            style="display:inline">
                            @csrf
                            <button class="btn btn-danger btn-sm">
                                Tolak
                            </button>
                        </form>

                    @else

                        <span class="text-muted">
                            Sudah Diproses
                        </span>

                    @endif

                </td>

            </tr>

            @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection