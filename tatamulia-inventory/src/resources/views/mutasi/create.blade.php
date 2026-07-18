@extends('layouts.app')

@section('content')

<h2>Tambah Mutasi Barang</h2>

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

<form action="{{ route('mutasi-barang.store') }}" method="POST">

    @csrf

    <div class="mb-3">
        <label>Kode Mutasi</label>
        <input type="text"
               name="kode_mutasi"
               class="form-control"
               value="{{ old('kode_mutasi') }}">
    </div>

    <div class="mb-3">
        <label>Tanggal</label>
        <input type="date"
               name="tanggal"
               class="form-control"
               value="{{ old('tanggal', date('Y-m-d')) }}">
    </div>

    <div class="mb-3">
        <label>Barang</label>

        <select name="barang_id" class="form-select">

            <option value="">-- Pilih Barang --</option>

            @foreach($barang as $item)

                <option value="{{ $item->id }}"
                    {{ old('barang_id') == $item->id ? 'selected' : '' }}>

                    {{ $item->kode_barang }}
                    -
                    {{ $item->nama_barang }}
                    ({{ $item->gudang->nama_gudang }})
                    - Stok : {{ $item->stok }}

                </option>

            @endforeach

        </select>

    </div>

    <div class="mb-3">

        <label>Gudang Asal</label>

        <select name="gudang_asal" class="form-select">

            <option value="">-- Pilih Gudang Asal --</option>

            @foreach($gudang as $g)

                <option value="{{ $g->id }}"
                    {{ old('gudang_asal') == $g->id ? 'selected' : '' }}>

                    {{ $g->nama_gudang }}

                </option>

            @endforeach

        </select>

    </div>

    <div class="mb-3">

        <label>Gudang Tujuan</label>

        <select name="gudang_tujuan" class="form-select">

            <option value="">-- Pilih Gudang Tujuan --</option>

            @foreach($gudang as $g)

                <option value="{{ $g->id }}"
                    {{ old('gudang_tujuan') == $g->id ? 'selected' : '' }}>

                    {{ $g->nama_gudang }}

                </option>

            @endforeach

        </select>

    </div>

    <div class="mb-3">

        <label>Jumlah</label>

        <input type="number"
               name="jumlah"
               class="form-control"
               value="{{ old('jumlah') }}"
               min="1">

    </div>

    <div class="mb-3">

        <label>Keterangan</label>

        <textarea
            name="keterangan"
            rows="3"
            class="form-control">{{ old('keterangan') }}</textarea>

    </div>

    <button class="btn btn-success">

        Simpan

    </button>

    <a href="{{ route('mutasi-barang.index') }}"
       class="btn btn-secondary">

        Kembali

    </a>

</form>

@endsection