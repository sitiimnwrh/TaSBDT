@extends('layouts.master')

@section('content')

<div class="card">

    <div class="card-header">

        <h4 class="mb-0">Tambah Data Kategori</h4>

    </div>

    <div class="card-body">

        @if ($errors->any())

            <div class="alert alert-danger">

                <ul class="mb-0">

                    @foreach ($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif

        <form action="{{ route('kategori.store') }}" method="POST">

            @csrf

            <div class="mb-3">

                <label class="form-label">
                    Kode Kategori
                </label>

                <input
                    type="text"
                    name="kode_kategori"
                    class="form-control"
                    value="{{ old('kode_kategori') }}"
                    placeholder="Contoh : KTG001"
                    required>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Nama Kategori
                </label>

                <input
                    type="text"
                    name="nama_kategori"
                    class="form-control"
                    value="{{ old('nama_kategori') }}"
                    placeholder="Masukkan nama kategori"
                    required>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Keterangan
                </label>

                <textarea
                    name="keterangan"
                    rows="4"
                    class="form-control"
                    placeholder="Masukkan keterangan">{{ old('keterangan') }}</textarea>

            </div>

            <button type="submit" class="btn btn-success">

                Simpan

            </button>

            <a href="{{ route('kategori.index') }}"
               class="btn btn-secondary">

                Kembali

            </a>

        </form>

    </div>

</div>

@endsection