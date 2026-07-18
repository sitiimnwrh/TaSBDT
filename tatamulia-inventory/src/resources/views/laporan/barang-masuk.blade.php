@extends('layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <h2>Laporan Barang Masuk</h2>

        <a href="{{ route('laporan.barangMasuk.pdf') }}"
           target="_blank"
           class="btn btn-danger">

            Export PDF

        </a>

    </div>

    <div class="card">

        <div class="card-body">

            <table class="table table-bordered table-striped">

                <thead class="table-dark">

                    <tr>

                        <th>No</th>
                        <th>Kode Transaksi</th>
                        <th>Tanggal</th>
                        <th>Gudang</th>
                        <th>Barang</th>
                        <th>Jumlah</th>
                        <th>Harga Beli</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($barangMasuk as $item)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $item->kode_transaksi }}</td>

                            <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}</td>

                            <td>{{ $item->gudang->nama_gudang }}</td>

                            <td>{{ $item->barang->nama_barang }}</td>

                            <td>{{ $item->jumlah }}</td>

                            <td>
                                Rp {{ number_format($item->harga_beli,0,',','.') }}
                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="7" class="text-center">

                                Tidak ada data barang masuk.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <div class="mt-3">

        <a href="{{ route('laporan.index') }}"
           class="btn btn-secondary">

            Kembali

        </a>

    </div>

</div>

@endsection