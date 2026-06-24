<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Ranking Penerima Bansos</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            font-size:12px;
        }

        table{
            width:100%;
            border-collapse: collapse;
        }

        table, th, td{
            border:1px solid black;
        }

        th, td{
            padding:8px;
            text-align:center;
        }

        h2{
            text-align:center;
        }
    </style>
</head>
<body>

<h2>LAPORAN RANKING PENERIMA BANSOS</h2>

<table>

    <thead>
        <tr>
            <th>No</th>
            <th>Nama Warga</th>
            <th>Nilai Preferensi</th>
            <th>Ranking</th>
            <th>Status</th>
        </tr>
    </thead>

    <tbody>

        @foreach($hasil as $item)

        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->warga->nama }}</td>
            <td>{{ $item->nilai_preferensi }}</td>
            <td>{{ $item->ranking }}</td>
            <td>{{ $item->status }}</td>
        </tr>

        @endforeach

    </tbody>

</table>

</body>
</html>