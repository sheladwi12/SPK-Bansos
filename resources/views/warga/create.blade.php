@extends('layouts.app')

@section('content')

<div class="card">

    <div class="card-header">
        <h3>Tambah Data Warga</h3>
    </div>

    <div class="card-body">

        <form action="{{ route('warga.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>NIK</label>
                <input type="text" name="nik" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="nama" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Alamat</label>
                <textarea name="alamat" class="form-control" required></textarea>
            </div>

            <div class="mb-3">
                <label>Pekerjaan</label>
                <input type="text" name="pekerjaan" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Penghasilan</label>
                <input type="number" name="penghasilan" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Jumlah Tanggungan</label>
                <input type="number" name="tanggungan" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan
            </button>

            <a href="{{ route('warga.index') }}"
                class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</div>

@endsection