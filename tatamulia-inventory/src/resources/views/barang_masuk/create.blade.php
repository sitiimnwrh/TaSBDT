@extends('layouts.app')

@section('content')

<h2>Tambah Barang Masuk</h2>

<hr>

@if($errors->any())

    <div class="alert alert-danger">

        <ul>

            @foreach($errors->all() as $error)

                <li>{{ $error }}</li>

            @endforeach

        </ul>

    </div>

@endif

<form action="{{ route('barang-masuk.store') }}" method="POST">

    @csrf

    <div class="mb-3">

        <label>Kode Transaksi</label>

        <input
            type="text"
            name="kode_transaksi"
            class="form-control"
            value="{{ old('kode_transaksi') }}">

    </div>

    <div class="mb-3">

        <label>Tanggal</label>

        <input
            type="date"
            name="tanggal"
            class="form-control"
            value="{{ old('tanggal', date('Y-m-d')) }}">

    </div>

    <div class="mb-3">

        <label>Barang</label>

        <select
            name="barang_id"
            class="form-select">

            <option value="">-- Pilih Barang --</option>

            @foreach($barang as $b)

                <option
                    value="{{ $b->id }}"
                    {{ old('barang_id') == $b->id ? 'selected' : '' }}>

                    {{ $b->kode_barang }} -
                    {{ $b->nama_barang }}

                </option>

            @endforeach

        </select>

    </div>

    <div class="mb-3">

        <label>Gudang</label>

        <select
            name="gudang_id"
            class="form-select">

            <option value="">-- Pilih Gudang --</option>

            @foreach($gudang as $g)

                <option
                    value="{{ $g->id }}"
                    {{ old('gudang_id') == $g->id ? 'selected' : '' }}>

                    {{ $g->kode_gudang }} -
                    {{ $g->nama_gudang }}

                </option>

            @endforeach

        </select>

    </div>

    <div class="mb-3">

        <label>Jumlah</label>

        <input
            type="number"
            name="jumlah"
            class="form-control"
            value="{{ old('jumlah') }}">

    </div>

    <div class="mb-3">

        <label>Harga Beli</label>

        <input
            type="number"
            name="harga_beli"
            class="form-control"
            value="{{ old('harga_beli') }}">

    </div>

    <div class="mb-3">

        <label>Keterangan</label>

        <textarea
            name="keterangan"
            class="form-control"
            rows="3">{{ old('keterangan') }}</textarea>

    </div>

    <button class="btn btn-success">

        Simpan

    </button>

    <a href="{{ route('barang-masuk.index') }}"
       class="btn btn-secondary">

        Kembali

    </a>

</form>

@endsection