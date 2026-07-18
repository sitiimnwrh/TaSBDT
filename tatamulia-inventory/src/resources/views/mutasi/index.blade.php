@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">

    <h2>Mutasi Barang Antar Gudang</h2>

    <a href="{{ route('mutasi-barang.create') }}"
       class="btn btn-primary">

        + Mutasi Barang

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
            <th>Kode Mutasi</th>
            <th>Tanggal</th>
            <th>Barang</th>
            <th>Gudang Asal</th>
            <th>Gudang Tujuan</th>
            <th>Jumlah</th>
            <th>Keterangan</th>
            <th width="170">Aksi</th>

        </tr>

    </thead>

    <tbody>

    @forelse($mutasi as $item)

        <tr>

            <td>
                {{ ($mutasi->currentPage()-1) * $mutasi->perPage() + $loop->iteration }}
            </td>

            <td>{{ $item->kode_mutasi }}</td>

            <td>{{ $item->tanggal }}</td>

            <td>
                {{ $item->barang->kode_barang }}
                -
                {{ $item->barang->nama_barang }}
            </td>

            <td>
                {{ $item->gudangAsal->nama_gudang }}
            </td>

            <td>
                {{ $item->gudangTujuan->nama_gudang }}
            </td>

            <td>{{ $item->jumlah }}</td>

            <td>{{ $item->keterangan }}</td>

            <td>

                <a href="{{ route('mutasi-barang.edit', $item->id) }}"
                   class="btn btn-warning btn-sm">

                    Edit

                </a>

                <form
                    action="{{ route('mutasi-barang.destroy', $item->id) }}"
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

                Belum ada data mutasi.

            </td>

        </tr>

    @endforelse

    </tbody>

</table>

{{ $mutasi->links() }}

@endsection