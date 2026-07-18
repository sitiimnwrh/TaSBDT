@extends('layouts.app')

@section('content')

<h2>Edit Barang Keluar</h2>

<hr>

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('barang-keluar.update', $barangKeluar->id) }}" method="POST">

    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Kode Transaksi</label>
        <input
            type="text"
            name="kode_transaksi"
            class="form-control"
            value="{{ old('kode_transaksi', $barangKeluar->kode_transaksi) }}"
            required>
    </div>

    <div class="mb-3">
        <label>Tanggal</label>
        <input
            type="date"
            name="tanggal"
            class="form-control"
            value="{{ old('tanggal', $barangKeluar->tanggal) }}"
            required>
    </div>

    <div class="mb-3">
        <label>Barang</label>

        <select
            name="barang_id"
            class="form-select"
            required>

            @foreach($barang as $b)

                <option
                    value="{{ $b->id }}"
                    {{ old('barang_id', $barangKeluar->barang_id) == $b->id ? 'selected' : '' }}>

                    {{ $b->kode_barang }}
                    -
                    {{ $b->nama_barang }}
                    (Stok : {{ $b->stok }})

                </option>

            @endforeach

        </select>

    </div>

    <div class="mb-3">
        <label>Gudang</label>

        <select
            name="gudang_id"
            class="form-select"
            required>

            @foreach($gudang as $g)

                <option
                    value="{{ $g->id }}"
                    {{ old('gudang_id', $barangKeluar->gudang_id) == $g->id ? 'selected' : '' }}>

                    {{ $g->kode_gudang }}
                    -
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
            value="{{ old('jumlah', $barangKeluar->jumlah) }}"
            min="1"
            required>

    </div>

    <div class="mb-3">
        <label>Tujuan</label>

        <input
            type="text"
            name="tujuan"
            class="form-control"
            value="{{ old('tujuan', $barangKeluar->tujuan) }}"
            required>

    </div>

    <div class="mb-3">
        <label>Keterangan</label>

        <textarea
            name="keterangan"
            class="form-control"
            rows="3">{{ old('keterangan', $barangKeluar->keterangan) }}</textarea>

    </div>

    <button type="submit" class="btn btn-success">

        Update

    </button>

    <a href="{{ route('barang-keluar.index') }}"
       class="btn btn-secondary">

        Kembali

    </a>

</form>

@endsection