@extends('layouts.app')

@section('content')

<h2>Tambah Barang Keluar</h2>

<hr>

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('barang-keluar.store') }}" method="POST">

    @csrf

    <div class="mb-3">
        <label class="form-label">Kode Transaksi</label>
        <input type="text"
               name="kode_transaksi"
               value="{{ old('kode_transaksi') }}"
               class="form-control"
               required>
    </div>

    <div class="mb-3">
        <label class="form-label">Tanggal</label>
        <input type="date"
               name="tanggal"
               value="{{ old('tanggal', date('Y-m-d')) }}"
               class="form-control"
               required>
    </div>

    <div class="mb-3">
        <label class="form-label">Barang</label>

        <select name="barang_id" class="form-select" required>

            <option value="">-- Pilih Barang --</option>

            @foreach($barang as $b)

                <option value="{{ $b->id }}"
                    {{ old('barang_id') == $b->id ? 'selected' : '' }}>

                    {{ $b->kode_barang }}
                    -
                    {{ $b->nama_barang }}
                    (Stok : {{ $b->stok }})

                </option>

            @endforeach

        </select>

    </div>

    <div class="mb-3">
        <label class="form-label">Gudang</label>

        <select name="gudang_id" class="form-select" required>

            <option value="">-- Pilih Gudang --</option>

            @foreach($gudang as $g)

                <option value="{{ $g->id }}"
                    {{ old('gudang_id') == $g->id ? 'selected' : '' }}>

                    {{ $g->kode_gudang }}
                    -
                    {{ $g->nama_gudang }}

                </option>

            @endforeach

        </select>

    </div>

    <div class="mb-3">
        <label class="form-label">Jumlah</label>
        <input type="number"
               name="jumlah"
               value="{{ old('jumlah') }}"
               class="form-control"
               min="1"
               required>
    </div>

    <div class="mb-3">
        <label class="form-label">Tujuan</label>
        <input type="text"
               name="tujuan"
               value="{{ old('tujuan') }}"
               class="form-control"
               required>
    </div>

    <div class="mb-3">
        <label class="form-label">Keterangan</label>

        <textarea
            name="keterangan"
            rows="3"
            class="form-control">{{ old('keterangan') }}</textarea>

    </div>

    <button type="submit" class="btn btn-success">
        Simpan
    </button>

    <a href="{{ route('barang-keluar.index') }}"
       class="btn btn-secondary">
        Kembali
    </a>

</form>

@endsection