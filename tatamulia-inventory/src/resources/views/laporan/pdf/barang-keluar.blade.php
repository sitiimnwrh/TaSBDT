<!DOCTYPE html>
<html>

<head>

<meta charset="utf-8">

<title>Laporan Barang Keluar</title>

<style>

body{
    font-family: DejaVu Sans,sans-serif;
    font-size:12px;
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
}

h2{
    text-align:center;
}

</style>

</head>

<body>

<h2>LAPORAN BARANG KELUAR</h2>

<table>

<thead>

<tr>

<th>No</th>
<th>Kode</th>
<th>Tanggal</th>
<th>Gudang</th>
<th>Barang</th>
<th>Jumlah</th>
<th>Tujuan</th>

</tr>

</thead>

<tbody>

@foreach($barangKeluar as $item)

<tr>

<td align="center">{{ $loop->iteration }}</td>

<td>{{ $item->kode_transaksi }}</td>

<td>{{ $item->tanggal }}</td>

<td>{{ $item->gudang->nama_gudang }}</td>

<td>{{ $item->barang->nama_barang }}</td>

<td align="center">{{ $item->jumlah }}</td>

<td>{{ $item->tujuan }}</td>

</tr>

@endforeach

</tbody>

</table>

</body>

</html>