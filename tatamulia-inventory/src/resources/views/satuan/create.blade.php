@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <h2>Tambah Satuan</h2>

    <hr>

    @if($errors->any())
        <div class="alert alert-danger">

            <ul class="mb-0">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>
    @endif

    <form action="{{ route('satuan.store') }}" method="POST">

        @csrf

        <div class="mb-3">

            <label class="form-label">Kode Satuan</label>

            <input
                type="text"
                name="kode_satuan"
                class="form-control"
                value="{{ old('kode_satuan') }}"
                required>

        </div>

        <div class="mb-3">

            <label class="form-label">Nama Satuan</label>

            <input
                type="text"
                name="nama_satuan"
                class="form-control"
                value="{{ old('nama_satuan') }}"
                required>

        </div>

        <div class="mb-3">

            <label class="form-label">Keterangan</label>

            <textarea
                name="keterangan"
                class="form-control"
                rows="4">{{ old('keterangan') }}</textarea>

        </div>

        <button type="submit" class="btn btn-success">
            Simpan
        </button>

        <a href="{{ route('satuan.index') }}"
           class="btn btn-secondary">

            Kembali

        </a>

    </form>

</div>

@endsection