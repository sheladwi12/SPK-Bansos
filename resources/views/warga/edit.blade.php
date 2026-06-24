@extends('layouts.app')

@section('content')

<div class="card">

    <div class="card-header">
        <h3>Edit Data Warga</h3>
    </div>

    <div class="card-body">

        <form action="{{ route('warga.update', $warga->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>NIK</label>
                <input type="text"
                       name="nik"
                       class="form-control"
                       value="{{ $warga->nik }}"
                       required>
            </div>

            <div class="mb-3">
                <label>Nama</label>
                <input type="text"
                       name="nama"
                       class="form-control"
                       value="{{ $warga->nama }}"
                       required>
            </div>

            <div class="mb-3">
                <label>Alamat</label>
                <textarea name="alamat"
                          class="form-control"
                          rows="3"
                          required>{{ $warga->alamat }}</textarea>
            </div>

            <div class="mb-3">
                <label>Pekerjaan</label>
                <input type="text"
                       name="pekerjaan"
                       class="form-control"
                       value="{{ $warga->pekerjaan }}"
                       required>
            </div>

            <div class="mb-3">
                <label>Penghasilan</label>
                <input type="number"
                       name="penghasilan"
                       class="form-control"
                       value="{{ $warga->penghasilan }}"
                       required>
            </div>

            <div class="mb-3">
                <label>Jumlah Tanggungan</label>
                <input type="number"
                       name="tanggungan"
                       class="form-control"
                       value="{{ $warga->tanggungan }}"
                       required>
            </div>

            <button type="submit" class="btn btn-warning">
                Update
            </button>

            <a href="{{ route('warga.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</div>

@endsection