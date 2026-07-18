<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">

    <title>Laporan Master Barang</title>

    <style>

        body{
            font-family: DejaVu Sans, sans-serif;
            font-size:12px;
        }

        h2{
            text-align:center;
            margin-bottom:5px;
        }

        p{
            text-align:center;
            margin-top:0;
            margin-bottom:20px;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        table th,
        table td{
            border:1px solid #000;
            padding:6px;
            font-size:11px;
        }

        table th{
            background:#eeeeee;
            text-align:center;
        }

        td{
            vertical-align:middle;
        }

    </style>

</head>

<body>

<h2>LAPORAN MASTER BARANG</h2>

<p>
    Sistem Persediaan Barang
</p>

<table>

    <thead>

        <tr>

            <th>No</th>
            <th>Gudang</th>
            <th>Kode Barang</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Satuan</th>
            <th>Supplier</th>
            <th>Stok</th>
            <th>Harga Beli</th>
            <th>Harga Jual</th>

        </tr>

    </thead>

    <tbody>

    @foreach($barang as $item)

        <tr>

            <td align="center">
                {{ $loop->iteration }}
            </td>

            <td>
                {{ $item->gudang->nama_gudang }}
            </td>

            <td>
                {{ $item->kode_barang }}
            </td>

            <td>
                {{ $item->nama_barang }}
            </td>

            <td>
                {{ $item->kategori->nama_kategori }}
            </td>

            <td align="center">
                {{ $item->satuan->nama_satuan }}
            </td>

            <td>
                {{ $item->supplier->nama_supplier }}
            </td>

            <td align="center">
                {{ $item->stok }}
            </td>

            <td align="right">
                Rp {{ number_format($item->harga_beli,0,',','.') }}
            </td>

            <td align="right">
                Rp {{ number_format($item->harga_jual,0,',','.') }}
            </td>

        </tr>

    @endforeach

    </tbody>

</table>

<br><br>

<table style="border:none; width:100%;">

    <tr style="border:none;">

        <td style="border:none;"></td>

        <td style="border:none; text-align:center; width:220px;">

            {{ date('d F Y') }}

            <br><br><br><br><br>

            ______________________

        </td>

    </tr>

</table>

</body>

</html>