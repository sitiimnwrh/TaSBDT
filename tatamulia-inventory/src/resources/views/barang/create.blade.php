@extends('layouts.app')

@section('content')

<h2>Tambah Barang</h2>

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

<form action="{{ route('barang.store') }}" method="POST">

    @csrf

    <div class="mb-3">

        <label>Kode Barang</label>

        <input type="text"
               name="kode_barang"
               class="form-control"
               value="{{ old('kode_barang') }}">

    </div>

    <div class="mb-3">

        <label>Nama Barang</label>

        <input type="text"
               name="nama_barang"
               class="form-control"
               value="{{ old('nama_barang') }}">

    </div>

    <div class="mb-3">

        <label>Kategori</label>

        <select name="kategori_id" class="form-select">

            <option value="">-- Pilih Kategori --</option>

            @foreach($kategori as $item)

                <option value="{{ $item->id }}"
                    {{ old('kategori_id') == $item->id ? 'selected' : '' }}>

                    {{ $item->nama_kategori }}

                </option>

            @endforeach

        </select>

    </div>

    <div class="mb-3">

        <label>Satuan</label>

        <select name="satuan_id" class="form-select">

            <option value="">-- Pilih Satuan --</option>

            @foreach($satuan as $item)

                <option value="{{ $item->id }}"
                    {{ old('satuan_id') == $item->id ? 'selected' : '' }}>

                    {{ $item->nama_satuan }}

                </option>

            @endforeach

        </select>

    </div>

    <div class="mb-3">

        <label>Supplier</label>

        <select name="supplier_id" class="form-select">

            <option value="">-- Pilih Supplier --</option>

            @foreach($supplier as $item)

                <option value="{{ $item->id }}"
                    {{ old('supplier_id') == $item->id ? 'selected' : '' }}>

                    {{ $item->nama_supplier }}

                </option>

            @endforeach

        </select>

    </div>

    <!-- TAMBAHAN GUDANG -->

    <div class="mb-3">

        <label>Gudang</label>

        <select name="gudang_id" class="form-select">

            <option value="">-- Pilih Gudang --</option>

            @foreach($gudang as $item)

                <option value="{{ $item->id }}"
                    {{ old('gudang_id') == $item->id ? 'selected' : '' }}>

                    {{ $item->kode_gudang }} - {{ $item->nama_gudang }}

                </option>

            @endforeach

        </select>

    </div>

    <div class="mb-3">

        <label>Stok</label>

        <input type="number"
               name="stok"
               class="form-control"
               value="{{ old('stok',0) }}">

    </div>

    <div class="mb-3">

        <label>Harga Beli</label>

        <input type="number"
               name="harga_beli"
               class="form-control"
               value="{{ old('harga_beli') }}">

    </div>

    <div class="mb-3">

        <label>Harga Jual</label>

        <input type="number"
               name="harga_jual"
               class="form-control"
               value="{{ old('harga_jual') }}">

    </div>

    <div class="mb-3">

        <label>Keterangan</label>

        <textarea name="keterangan"
                  rows="4"
                  class="form-control">{{ old('keterangan') }}</textarea>

    </div>

    <button class="btn btn-success">

        Simpan

    </button>

    <a href="{{ route('barang.index') }}"
       class="btn btn-secondary">

        Kembali

    </a>

</form>

@endsection