@extends('layouts.admin')

@section('content')

<div class="card">

    <div class="card-header">
        <h3>Laporan Ranking Penerima Bansos</h3>
    </div>

    <div class="card-body">

        <table class="table table-bordered">

            <thead>
                <tr>
                    <th>Ranking</th>
                    <th>Nama Warga</th>
                    <th>Nilai Preferensi</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                @foreach($ranking as $item)

                <tr>
                    {{-- ranking otomatis dari loop --}}
                    <td>{{ $loop->iteration }}</td>

                    {{-- nama dari array --}}
                    <td>{{ $item['nama'] }}</td>

                    {{-- nilai preferensi --}}
                    <td>{{ $item['nilai'] }}</td>

                    {{-- status berdasarkan nilai --}}
                    <td>
                        @if($item['nilai'] >= 0.75)
                            Layak
                        @elseif($item['nilai'] >= 0.60)
                            Cadangan
                        @else
                            Tidak Layak
                        @endif
                    </td>
                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

    <div class="mb-3" style="padding-left: 20px;">

        <a href="{{ route('laporan.ranking.pdf') }}"
        class="btn btn-danger">

        <i class="fas fa-file-pdf"></i>
        Cetak PDF

        </a>

    </div>

</div>

@endsection