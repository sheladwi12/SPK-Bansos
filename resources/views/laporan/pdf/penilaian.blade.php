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

<h2>LAPORAN PENILAIAN WARGA</h2>

    <table width="100%" border="1">
        <tr>
            <th>Warga</th>
            <th>Kriteria</th>
            <th>Nilai</th>
        </tr>

        @foreach($penilaian as $p)
        <tr>
            <td>{{ $p->warga->nama }}</td>
            <td>{{ $p->kriteria->nama }}</td>
            <td>{{ $p->nilai }}</td>
        </tr>
    @endforeach
</table>

</body>
</html>