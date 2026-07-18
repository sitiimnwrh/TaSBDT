@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <h2>Master Data Satuan</h2>

        <a href="{{ route('satuan.create') }}" class="btn btn-primary">
            + Tambah Satuan
        </a>

    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('satuan.index') }}" method="GET" class="row mb-3">

        <div class="col-md-4">

            <input
                type="text"
                name="keyword"
                class="form-control"
                placeholder="Cari kode atau nama satuan..."
                value="{{ request('keyword') }}">

        </div>

        <div class="col-md-3">

            <button class="btn btn-primary">
                Cari
            </button>

            <a href="{{ route('satuan.index') }}"
               class="btn btn-secondary">

                Reset

            </a>

        </div>

    </form>

    <table class="table table-bordered table-striped">

        <thead class="table-dark">

            <tr>

                <th width="60">No</th>
                <th>Kode</th>
                <th>Nama Satuan</th>
                <th>Keterangan</th>
                <th width="180">Aksi</th>

            </tr>

        </thead>

        <tbody>

        @forelse($satuan as $item)

            <tr>

                <td>
                    {{ ($satuan->currentPage()-1) * $satuan->perPage() + $loop->iteration }}
                </td>

                <td>{{ $item->kode_satuan }}</td>

                <td>{{ $item->nama_satuan }}</td>

                <td>{{ $item->keterangan }}</td>

                <td>

                    <a href="{{ route('satuan.edit',$item->id) }}"
                       class="btn btn-warning btn-sm">

                        Edit

                    </a>

                    <form
                        action="{{ route('satuan.destroy',$item->id) }}"
                        method="POST"
                        class="d-inline"
                        onsubmit="return confirm('Yakin ingin menghapus data?')">

                        @csrf
                        @method('DELETE')

                        <button
                            class="btn btn-danger btn-sm">

                            Hapus

                        </button>

                    </form>

                </td>

            </tr>

        @empty

            <tr>

                <td colspan="5" class="text-center">

                    Belum ada data satuan.

                </td>

            </tr>

        @endforelse

        </tbody>

    </table>

    {{ $satuan->links() }}

</div>

@endsection