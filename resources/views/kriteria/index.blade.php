@extends('layouts.admin')

@section('content')

<div class="card">

    <div class="card-header">

        <h3>Data Kriteria</h3>

        <a href="{{ route('kriteria.create') }}"
           class="btn btn-primary">
           + Tambah Kriteria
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
                    <th>Kode</th>
                    <th>Nama Kriteria</th>
                    <th>Bobot</th>
                    <th>Jenis</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @foreach($kriteria as $item)

                <tr>

                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->kode_kriteria }}</td>
                    <td>{{ $item->nama_kriteria }}</td>
                    <td>{{ $item->bobot }}</td>
                    <td>{{ ucfirst($item->jenis) }}</td>

                    <td>

                        <a href="{{ route('kriteria.edit', $item->id) }}"
                        class="btn btn-warning btn-sm">
                        Edit
                        </a>

                        <form action="{{ route('kriteria.destroy', $item->id) }}"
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