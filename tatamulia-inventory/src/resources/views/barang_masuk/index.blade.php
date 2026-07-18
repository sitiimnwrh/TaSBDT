@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">

    <h2>Transaksi Barang Masuk</h2>

    <a href="{{ route('barang-masuk.create') }}"
       class="btn btn-primary">

        + Barang Masuk

    </a>

</div>

@if(session('success'))

    <div class="alert alert-success">

        {{ session('success') }}

    </div>

@endif

<table class="table table-bordered table-striped">

    <thead class="table-dark">

        <tr>

            <th>No</th>
            <th>Kode Transaksi</th>
            <th>Tanggal</th>
            <th>Barang</th>
            <th>Gudang</th>
            <th>Jumlah</th>
            <th>Harga Beli</th>
            <th>Keterangan</th>
            <th width="180">Aksi</th>

        </tr>

    </thead>

    <tbody>

    @forelse($barangMasuk as $item)

        <tr>

            <td>
                {{ ($barangMasuk->currentPage()-1) * $barangMasuk->perPage() + $loop->iteration }}
            </td>

            <td>{{ $item->kode_transaksi }}</td>

            <td>{{ $item->tanggal }}</td>

            <td>{{ $item->barang->nama_barang }}</td>

            <td>{{ $item->gudang->nama_gudang }}</td>

            <td>{{ $item->jumlah }}</td>

            <td>Rp {{ number_format($item->harga_beli,0,',','.') }}</td>

            <td>{{ $item->keterangan }}</td>

            <td>

                <a href="{{ route('barang-masuk.edit',$item->id) }}"
                   class="btn btn-warning btn-sm">

                    Edit

                </a>

                <form
                    action="{{ route('barang-masuk.destroy',$item->id) }}"
                    method="POST"
                    class="d-inline"
                    onsubmit="return confirm('Yakin ingin menghapus data?')">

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

            <td colspan="9" class="text-center">

                Belum ada transaksi barang masuk.

            </td>

        </tr>

    @endforelse

    </tbody>

</table>

{{ $barangMasuk->links() }}

@endsection