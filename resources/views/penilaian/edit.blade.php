@extends('layouts.admin')

@section('content')

<div class="card">

    <div class="card-header">
        <h4>Edit Penilaian</h4>
    </div>

    <div class="card-body">

        <form action="{{ route('penilaian.update', $penilaian->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Warga</label>

                <select name="warga_id" class="form-control">

                    @foreach($warga as $w)
                        <option value="{{ $w->id }}"
                            {{ $w->id == $penilaian->warga_id ? 'selected' : '' }}>
                            {{ $w->nama }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="mb-3">
                <label>Kriteria</label>

                <select name="kriteria_id" class="form-control">

                    @foreach($kriteria as $k)
                        <option value="{{ $k->id }}"
                            {{ $k->id == $penilaian->kriteria_id ? 'selected' : '' }}>
                            {{ $k->nama_kriteria }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="mb-3">
                <label>Nilai</label>

                <input type="number"
                       name="nilai"
                       class="form-control"
                       min="1"
                       max="5"
                       value="{{ $penilaian->nilai }}">
            </div>

            <button type="submit"
                    class="btn btn-warning">
                Update
            </button>

        </form>

    </div>

</div>

@endsection