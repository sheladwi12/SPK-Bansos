@extends('layouts.admin')

@section('content')

<div class="card">

    <div class="card-header">
        <h4>Penilaian Warga</h4>
    </div>

    <div class="card-body">

        <form action="{{ route('penilaian.store') }}" method="POST">

            @csrf

            <div class="mb-3">
                <label>Pilih Warga</label>

                <select name="warga_id" class="form-control" required>

                    <option value="">-- Pilih Warga --</option>

                    @foreach($warga as $w)

                        <option value="{{ $w->id }}">
                            {{ $w->nama }}
                        </option>

                    @endforeach

                </select>
            </div>

            <table class="table table-bordered">

                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Kriteria</th>
                        <th>Bobot</th>
                        <th>Nilai</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($kriteria as $k)

                    <tr>

                        <td>{{ $k->kode_kriteria }}</td>

                        <td>{{ $k->nama_kriteria }}</td>

                        <td>{{ $k->bobot }}</td>

                        <td>

                            <select
                                name="nilai[{{ $k->id }}]"
                                class="form-control"
                                required>

                                <option value="">Pilih</option>

                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                                <option value="4">4</option>
                                <option value="5">5</option>

                            </select>

                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

            <button class="btn btn-primary">
                Simpan Penilaian
            </button>

        </form>

    </div>

</div>

@endsection