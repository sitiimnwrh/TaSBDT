@extends('layouts.app')

@section('content')

<h2 class="mb-4">Master Data Supplier</h2>

<div class="d-flex justify-content-between mb-3">

    <a href="{{ route('supplier.create') }}" class="btn btn-primary">
        + Tambah Supplier
    </a>

    <form action="{{ route('supplier.index') }}" method="GET">

        <div class="input-group">

            <input
                type="text"
                name="keyword"
                class="form-control"
                placeholder="Cari kode atau nama supplier..."
                value="{{ request('keyword') }}">

            <button class="btn btn-primary">
                Cari
            </button>

            <a href="{{ route('supplier.index') }}"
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
                        <th>Kode Supplier</th>
                        <th>Nama Supplier</th>
                        <th>Alamat</th>
                        <th>Telepon</th>
                        <th>Email</th>
                        <th width="180">Aksi</th>

                    </tr>

                </thead>

                <tbody>

                @forelse($supplier as $item)

                    <tr>

                        <td>
                            {{ ($supplier->currentPage()-1) * $supplier->perPage() + $loop->iteration }}
                        </td>

                        <td>{{ $item->kode_supplier }}</td>

                        <td>{{ $item->nama_supplier }}</td>

                        <td>{{ $item->alamat }}</td>

                        <td>{{ $item->telepon }}</td>

                        <td>{{ $item->email }}</td>

                        <td>

                            <a href="{{ route('supplier.edit',$item->id) }}"
                               class="btn btn-warning btn-sm">

                                Edit

                            </a>

                            <form
                                action="{{ route('supplier.destroy',$item->id) }}"
                                method="POST"
                                class="d-inline"
                                onsubmit="return confirm('Yakin ingin menghapus supplier?')">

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

                        <td colspan="7" class="text-center">

                            Belum ada data supplier.

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

        <div class="mt-3">

            {{ $supplier->links() }}

        </div>

    </div>

</div>

@endsection