@extends('layouts.admin')

@section('content')

<div class="card">

    <div class="card-header">

        <h3>Data Warga</h3>

        <a href="{{ route('warga.create') }}"
            class="btn btn-primary">
            + Tambah Warga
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
                    <th>NIK</th>
                    <th>Nama</th>
                    <th>Pekerjaan</th>
                    <th>Penghasilan</th>
                    <th>Tanggungan</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

            @foreach($warga as $item)

                <tr>

                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->nik }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->pekerjaan }}</td>
                    <td>{{ $item->penghasilan }}</td>
                    <td>{{ $item->tanggungan }}</td>

                    <td>

                        <a href="{{ route('warga.edit', $item->id) }}"
                        class="btn btn-warning btn-sm">
                        Edit
                        </a>

                        <form action="{{ route('warga.destroy', $item->id) }}"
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