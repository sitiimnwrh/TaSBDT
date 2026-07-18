@extends('layouts.app')

@section('content')

<h2 class="mb-4">Tambah Gudang</h2>

@if($errors->any())

<div class="alert alert-danger">

    <ul class="mb-0">

        @foreach($errors->all() as $error)

            <li>{{ $error }}</li>

        @endforeach

    </ul>

</div>

@endif

<form action="{{ route('gudang.store') }}" method="POST">

    @csrf

    <div class="mb-3">

        <label class="form-label">Kode Gudang</label>

        <input
            type="text"
            name="kode_gudang"
            class="form-control"
            value="{{ old('kode_gudang') }}"
            required>

    </div>

    <div class="mb-3">

        <label class="form-label">Nama Gudang</label>

        <input
            type="text"
            name="nama_gudang"
            class="form-control"
            value="{{ old('nama_gudang') }}"
            required>

    </div>

    <div class="mb-3">

        <label class="form-label">Kota</label>

        <input
            type="text"
            name="kota"
            class="form-control"
            value="{{ old('kota') }}"
            required>

    </div>

    <div class="mb-3">

        <label class="form-label">Alamat</label>

        <textarea
            name="alamat"
            rows="3"
            class="form-control"
            required>{{ old('alamat') }}</textarea>

    </div>

    <button type="submit" class="btn btn-success">

        Simpan

    </button>

    <a href="{{ route('gudang.index') }}"
       class="btn btn-secondary">

        Kembali

    </a>

</form>

@endsection