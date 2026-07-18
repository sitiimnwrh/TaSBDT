@extends('layouts.app')

@section('content')

<h2 class="mb-4">Master Data Gudang</h2>

<div class="d-flex justify-content-between align-items-center mb-3">

    <a href="{{ route('gudang.create') }}" class="btn btn-primary">
        + Tambah Gudang
    </a>

    <form action="{{ route('gudang.index') }}" method="GET">

        <div class="input-group">

            <input
                type="text"
                name="keyword"
                class="form-control"
                placeholder="Cari kode, nama, kota..."
                value="{{ request('keyword') }}">

            <button class="btn btn-primary">
                Cari
            </button>

            <a href="{{ route('gudang.index') }}"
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

        <table class="table table-bordered table-striped">

            <thead class="table-dark">

                <tr>

                    <th width="60">No</th>
                    <th>Kode Gudang</th>
                    <th>Nama Gudang</th>
                    <th>Kota</th>
                    <th>Alamat</th>
                    <th width="170">Aksi</th>

                </tr>

            </thead>

            <tbody>

            @forelse($gudang as $item)

                <tr>

                    <td>

                        {{ ($gudang->currentPage()-1) * $gudang->perPage() + $loop->iteration }}

                    </td>

                    <td>{{ $item->kode_gudang }}</td>

                    <td>{{ $item->nama_gudang }}</td>

                    <td>{{ $item->kota }}</td>

                    <td>{{ $item->alamat }}</td>

                    <td>

                        <a href="{{ route('gudang.edit',$item->id) }}"
                           class="btn btn-warning btn-sm">

                            Edit

                        </a>

                        <form
                            action="{{ route('gudang.destroy',$item->id) }}"
                            method="POST"
                            class="d-inline">

                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin ingin menghapus data gudang?')">

                                Hapus

                            </button>

                        </form>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="6" class="text-center">

                        Belum ada data gudang.

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

        <div class="mt-3">

            {{ $gudang->links() }}

        </div>

    </div>

</div>

@endsection