@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <div class="d-flex justify-content-between mb-3">

        <h2>Master Data Kategori</h2>

        <a href="{{ route('kategori.create') }}"
           class="btn btn-primary">

            + Tambah

        </a>

    </div>

    @if(session('success'))

        <div class="alert alert-success">

            {{ session('success') }}

        </div>

    @endif
        <form action="{{ route('kategori.index') }}" method="GET" class="row mb-3">

            <div class="col-md-5">

                <input
                    type="text"
                    name="keyword"
                    class="form-control"
                    placeholder="Cari kode atau nama kategori..."
                    value="{{ request('keyword') }}">

            </div>

            <div class="col-md-3">

                <button class="btn btn-primary">
                    Cari
                </button>

                <a href="{{ route('kategori.index') }}"
                    class="btn btn-secondary">

                    Reset

                </a>

            </div>

        </form>

        <table class="table table-bordered table-hover">

            <thead class="table-primary">

                <tr>

                    <th width="60">No</th>
                    <th>Kode</th>
                    <th>Nama Kategori</th>
                    <th>Keterangan</th>
                    <th width="180" class="text-center">Aksi</th>

                </tr>

            </thead>

            <tbody>

            @forelse($kategori as $item)

                <tr>

                    <td class="text-center">
                        {{ ($kategori->currentPage()-1) * $kategori->perPage() + $loop->iteration }}
                    </td>

                    <td>{{ $item->kode_kategori }}</td>

                    <td>{{ $item->nama_kategori }}</td>

                    <td>{{ $item->keterangan }}</td>

                    <td class="text-center">

                        <a href="{{ route('kategori.edit',$item->id) }}"
                           class="btn btn-warning btn-sm">

                            Edit

                        </a>

                        <form action="{{ route('kategori.destroy',$item->id) }}"
                              method="POST"
                              class="d-inline"
                              onsubmit="return confirm('Yakin ingin menghapus data ini?')">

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

                    <td colspan="5" class="text-center">

                        Belum ada data kategori.

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

        <div class="d-flex justify-content-end">

            {{ $kategori->links() }}

        </div>

    </div>

</div>

@endsection