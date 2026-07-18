@extends('layouts.app')

@section('content')

<h2 class="mb-4">Master Data Barang</h2>

<div class="d-flex justify-content-between mb-3">

    <a href="{{ route('barang.create') }}" class="btn btn-primary">
        + Tambah Barang
    </a>

    <form action="{{ route('barang.index') }}" method="GET">

        <div class="input-group">

            <input
                type="text"
                name="keyword"
                class="form-control"
                placeholder="Cari kode, nama, kategori, supplier, gudang..."
                value="{{ request('keyword') }}">

            <button class="btn btn-primary">

                Cari

            </button>

            <a href="{{ route('barang.index') }}"
               class="btn btn-secondary">

                Reset

            </a>

        </div>

    </form>

</div>

@if(session('success'))

<div class="alert alert-success">

    {{ session('success') }}

</div>

@endif

<div class="card shadow">

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-striped">

                <thead class="table-dark">

                    <tr>

                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Satuan</th>
                        <th>Supplier</th>
                        <th>Gudang</th>
                        <th>Stok</th>
                        <th>Harga Beli</th>
                        <th>Harga Jual</th>
                        <th width="180">Aksi</th>

                    </tr>

                </thead>

                <tbody>

                @forelse($barang as $item)

                    <tr>

                        <td>

                            {{ ($barang->currentPage()-1) * $barang->perPage() + $loop->iteration }}

                        </td>

                        <td>{{ $item->kode_barang }}</td>

                        <td>{{ $item->nama_barang }}</td>

                        <td>{{ $item->kategori->nama_kategori }}</td>

                        <td>{{ $item->satuan->nama_satuan }}</td>

                        <td>{{ $item->supplier->nama_supplier }}</td>

                        <td>{{ $item->gudang->nama_gudang }}</td>

                        <td>

                            <span class="badge bg-success">

                                {{ $item->stok }}

                            </span>

                        </td>

                        <td>

                            Rp {{ number_format($item->harga_beli,0,',','.') }}

                        </td>

                        <td>

                            Rp {{ number_format($item->harga_jual,0,',','.') }}

                        </td>

                        <td>

                            <a href="{{ route('barang.edit',$item->id) }}"
                               class="btn btn-warning btn-sm">

                                Edit

                            </a>

                            <form
                                action="{{ route('barang.destroy',$item->id) }}"
                                method="POST"
                                class="d-inline"
                                onsubmit="return confirm('Yakin ingin menghapus barang?')">

                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger btn-sm">

                                    Hapus

                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="11" class="text-center">

                            Belum ada data barang.

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

        <div class="mt-3">

            {{ $barang->links() }}

        </div>

    </div>

</div>

@endsection