@extends('layouts.admin')

@section('content')

<div class="card">

    <div class="card-header">

        <h3>Data Penilaian</h3>

        <a href="{{ route('penilaian.create') }}"
           class="btn btn-primary">
            + Tambah Penilaian
        </a>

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
                    <th>Kriteria</th>
                    <th>Nilai</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @foreach($penilaian as $item)

                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->warga->nama }}</td>
                    <td>{{ $item->kriteria->nama_kriteria }}</td>
                    <td>{{ $item->nilai }}</td>

                    <td>

                        <a href="{{ route('penilaian.edit', $item->id) }}"
                           class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form action="{{ route('penilaian.destroy', $item->id) }}"
                              method="POST"
                              style="display:inline;">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus data ini?')">
                                Hapus
                            </button>

                        </form>

                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection