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

<h2>LAPORAN STATUS PERSETUJUAN</h2>

    <table width="100%" border="1">
        <tr>
            <th>Nama</th>
            <th>Status SPK</th>
            <th>Status Persetujuan</th>
        </tr>

        @foreach($hasil as $h)
        <tr>
            <td>{{ $h->warga->nama }}</td>
            <td>{{ $h->status }}</td>
            <td>{{ $h->status_persetujuan ?? '-' }}</td>
        </tr>
    @endforeach
    </table>

</body>
</html>