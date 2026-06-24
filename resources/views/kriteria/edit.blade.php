@extends('layouts.admin')

@section('content')

<div class="card">

    <div class="card-header">
        <h3>Edit Kriteria</h3>
    </div>

    <div class="card-body">

        <form action="{{ route('kriteria.update', $kriteria->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Kode Kriteria</label>
                <input type="text"
                       name="kode_kriteria"
                       class="form-control"
                       value="{{ $kriteria->kode_kriteria }}"
                       required>
            </div>

            <div class="mb-3">
                <label>Nama Kriteria</label>
                <input type="text"
                       name="nama_kriteria"
                       class="form-control"
                       value="{{ $kriteria->nama_kriteria }}"
                       required>
            </div>

            <div class="mb-3">
                <label>Bobot</label>
                <input type="number"
                       step="0.01"
                       name="bobot"
                       class="form-control"
                       value="{{ $kriteria->bobot }}"
                       required>
            </div>

            <div class="mb-3">
                <label>Jenis</label>

                <select name="jenis" class="form-control">

                    <option value="benefit"
                        {{ $kriteria->jenis == 'benefit' ? 'selected' : '' }}>
                        Benefit
                    </option>

                    <option value="cost"
                        {{ $kriteria->jenis == 'cost' ? 'selected' : '' }}>
                        Cost
                    </option>

                </select>

            </div>

            <button type="submit" class="btn btn-warning">
                Update
            </button>

            <a href="{{ route('kriteria.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</div>

@endsection