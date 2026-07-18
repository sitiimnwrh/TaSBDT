<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <title>Laporan Mutasi Barang</title>

    <style>

        body{
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }

        h2{
            text-align: center;
            margin-bottom: 5px;
        }

        p{
            text-align: center;
            margin-top: 0;
            margin-bottom: 20px;
        }

        table{
            width: 100%;
            border-collapse: collapse;
        }

        table th,
        table td{
            border: 1px solid #000;
            padding: 6px;
            font-size: 11px;
        }

        table th{
            background-color: #eeeeee;
            text-align: center;
        }

        td{
            vertical-align: middle;
        }

        .text-center{
            text-align: center;
        }

    </style>

</head>

<body>

    <h2>LAPORAN MUTASI BARANG</h2>

    <p>
        Sistem Informasi Persediaan Barang
    </p>

    <table>

        <thead>

            <tr>

                <th>No</th>
                <th>Kode Mutasi</th>
                <th>Tanggal</th>
                <th>Barang</th>
                <th>Gudang Asal</th>
                <th>Gudang Tujuan</th>
                <th>Jumlah</th>
                <th>Keterangan</th>

            </tr>

        </thead>

        <tbody>

            @forelse($mutasi as $item)

                <tr>

                    <td class="text-center">

                        {{ $loop->iteration }}

                    </td>

                    <td>

                        {{ $item->kode_mutasi }}

                    </td>

                    <td>

                        {{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}

                    </td>

                    <td>

                        <strong>{{ $item->barang->kode_barang }}</strong>

                        <br>

                        {{ $item->barang->nama_barang }}

                    </td>

                    <td>

                        {{ $item->gudangAsal->nama_gudang }}

                    </td>

                    <td>

                        {{ $item->gudangTujuan->nama_gudang }}

                    </td>

                    <td class="text-center">

                        {{ $item->jumlah }}

                    </td>

                    <td>

                        {{ $item->keterangan ?? '-' }}

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="8" class="text-center">

                        Tidak ada data mutasi barang.

                    </td>

                </tr>

            @endforelse

        </tbody>

    </table>

    <br><br>

    <table style="border: none; width:100%;">

        <tr style="border: none;">

            <td style="border: none; text-align:right;">

                Jakarta, {{ date('d-m-Y') }}

                <br><br><br><br>

                _______________________

            </td>

        </tr>

    </table>

</body>

</html>