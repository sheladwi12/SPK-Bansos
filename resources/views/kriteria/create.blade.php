@extends('layouts.admin')

@section('content')

<div class="card">

    <div class="card-header">
        <h3>Tambah Kriteria</h3>
    </div>

    <div class="card-body">

        <form action="{{ route('kriteria.store') }}" method="POST">

            @csrf

            <div class="mb-3">
                <label>Kode Kriteria</label>
                <input type="text"
                       name="kode_kriteria"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label>Nama Kriteria</label>
                <input type="text"
                       name="nama_kriteria"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label>Bobot</label>
                <input type="number"
                       step="0.01"
                       name="bobot"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label>Jenis</label>

                <select name="jenis" class="form-control">
                    <option value="benefit">Benefit</option>
                    <option value="cost">Cost</option>
                </select>
            </div>

            <button class="btn btn-primary">
                Simpan
            </button>

        </form>

    </div>

</div>

@endsection