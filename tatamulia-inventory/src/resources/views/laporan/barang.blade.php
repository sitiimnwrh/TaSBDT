@extends('layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <h2>Laporan Master Barang</h2>

        <a href="{{ route('laporan.barang.pdf') }}"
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
                        <th>Gudang</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Supplier</th>
                        <th>Stok</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($barang as $item)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $item->gudang->nama_gudang }}</td>

                            <td>{{ $item->kode_barang }}</td>

                            <td>{{ $item->nama_barang }}</td>

                            <td>{{ $item->kategori->nama_kategori }}</td>

                            <td>{{ $item->supplier->nama_supplier }}</td>

                            <td>{{ $item->stok }}</td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="7" class="text-center">

                                Tidak ada data barang.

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