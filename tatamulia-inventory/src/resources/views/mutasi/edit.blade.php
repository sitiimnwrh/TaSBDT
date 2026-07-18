@extends('layouts.app')

@section('content')

<h2>Edit Mutasi Barang</h2>

<hr>

@if(session('error'))
<div class="alert alert-danger">
    {{ session('error') }}
</div>
@endif

@if($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('mutasi-barang.update', $mutasi->id) }}" method="POST">

    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Kode Mutasi</label>
        <input
            type="text"
            name="kode_mutasi"
            class="form-control"
            value="{{ old('kode_mutasi', $mutasi->kode_mutasi) }}">
    </div>

    <div class="mb-3">
        <label>Tanggal</label>
        <input
            type="date"
            name="tanggal"
            class="form-control"
            value="{{ old('tanggal', $mutasi->tanggal) }}">
    </div>

    <div class="mb-3">
        <label>Barang</label>

        <select name="barang_id" class="form-select">

            @foreach($barang as $b)

                <option
                    value="{{ $b->id }}"
                    {{ old('barang_id', $mutasi->barang_id) == $b->id ? 'selected' : '' }}>

                    {{ $b->kode_barang }}
                    -
                    {{ $b->nama_barang }}

                </option>

            @endforeach

        </select>

    </div>

    <div class="mb-3">

        <label>Gudang Asal</label>

        <select
            name="gudang_asal"
            class="form-select">

            @foreach($gudang as $g)

                <option
                    value="{{ $g->id }}"
                    {{ old('gudang_asal', $mutasi->gudang_asal) == $g->id ? 'selected' : '' }}>

                    {{ $g->nama_gudang }}

                </option>

            @endforeach

        </select>

    </div>

    <div class="mb-3">

        <label>Gudang Tujuan</label>

        <select
            name="gudang_tujuan"
            class="form-select">

            @foreach($gudang as $g)

                <option
                    value="{{ $g->id }}"
                    {{ old('gudang_tujuan', $mutasi->gudang_tujuan) == $g->id ? 'selected' : '' }}>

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
            value="{{ old('jumlah', $mutasi->jumlah) }}">

    </div>

    <div class="mb-3">

        <label>Keterangan</label>

        <textarea
            name="keterangan"
            rows="3"
            class="form-control">{{ old('keterangan', $mutasi->keterangan) }}</textarea>

    </div>

    <button class="btn btn-success">
        Update
    </button>

    <a href="{{ route('mutasi-barang.index') }}"
       class="btn btn-secondary">
        Kembali
    </a>

</form>

@endsection