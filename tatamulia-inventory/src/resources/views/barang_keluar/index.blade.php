@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <div class="d-flex justify-content-between mb-3">

        <h2>Transaksi Barang Keluar</h2>

        <a href="{{ route('barang-keluar.create') }}"
           class="btn btn-primary">

            + Tambah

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
                <th>Kode</th>
                <th>Tanggal</th>
                <th>Barang</th>
                <th>Jumlah</th>
                <th>Tujuan</th>
                <th>Keterangan</th>
                <th>Aksi</th>

            </tr>

        </thead>

        <tbody>

        @forelse($barangKeluar as $item)

            <tr>

                <td>{{ $loop->iteration }}</td>

                <td>{{ $item->kode_transaksi }}</td>

                <td>{{ $item->tanggal }}</td>

                <td>{{ $item->barang->nama_barang }}</td>

                <td>{{ $item->jumlah }}</td>

                <td>{{ $item->tujuan }}</td>

                <td>{{ $item->keterangan }}</td>

                <td>

                    <a href="{{ route('barang-keluar.edit',$item->id) }}"
                       class="btn btn-warning btn-sm">

                        Edit

                    </a>

                    <form action="{{ route('barang-keluar.destroy',$item->id) }}"
                          method="POST"
                          class="d-inline">

                        @csrf
                        @method('DELETE')

                        <button
                            class="btn btn-danger btn-sm"
                            onclick="return confirm('Yakin ingin menghapus?')">

                            Hapus

                        </button>

                    </form>

                </td>

            </tr>

        @empty

            <tr>

                <td colspan="8" class="text-center">

                    Belum ada transaksi.

                </td>

            </tr>

        @endforelse

        </tbody>

    </table>

</div>

@endsection