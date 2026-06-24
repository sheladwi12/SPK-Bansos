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

<h2>LAPORAN REKAPITULASI</h2>

    <table width="100%" border="1">
        <tr><th>Keterangan</th><th>Jumlah</th></tr>

        <tr><td>Total Warga</td><td>{{ $totalWarga }}</td></tr>
        <tr><td>Total Kriteria</td><td>{{ $totalKriteria }}</td></tr>
        <tr><td>Layak</td><td>{{ $layak }}</td></tr>
        <tr><td>Cadangan</td><td>{{ $cadangan }}</td></tr>
        <tr><td>Tidak Layak</td><td>{{ $tidakLayak }}</td></tr>
        <tr><td>Diterima</td><td>{{ $diterima }}</td></tr>
        <tr><td>Ditolak</td><td>{{ $ditolak }}</td></tr>
    </table>

</body>
</html>