<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">

    <title>Laporan Sinkronisasi</title>

    <style>

        body{

            font-family: DejaVu Sans;

            font-size:12px;

        }

        table{

            width:100%;

            border-collapse:collapse;

            margin-top:20px;

        }

        table,th,td{

            border:1px solid #000;

        }

        th{

            background:#eaeaea;

        }

        th,td{

            padding:8px;

            text-align:left;

        }

        h2{

            text-align:center;

        }

    </style>

</head>

<body>

<h2>

LAPORAN SINKRONISASI NODE

</h2>

<table>

    <thead>

        <tr>

            <th>No</th>
            <th>Node</th>
            <th>Gudang</th>
            <th>Status</th>
            <th>Last Sync</th>

        </tr>

    </thead>

    <tbody>

    @foreach($sinkronisasi as $item)

        <tr>

            <td>{{ $loop->iteration }}</td>

            <td>{{ $item->node }}</td>

            <td>{{ $item->gudang->nama_gudang ?? '-' }}</td>

            <td>{{ $item->status }}</td>

            <td>{{ $item->waktu_sync }}</td>

        </tr>

    @endforeach

    </tbody>

</table>

</body>

</html>