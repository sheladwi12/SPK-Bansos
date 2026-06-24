@extends('layouts.admin')

@section('content')

<div class="card">

    <div class="card-header">
        <h3>Hasil Ranking TOPSIS</h3>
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

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $item['nama'] }}</td>

                    <td>{{ $item['nilai'] }}</td>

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

</div>

@endsection