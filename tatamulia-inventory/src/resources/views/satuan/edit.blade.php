@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <h2>Edit Satuan</h2>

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

    <form action="{{ route('satuan.update',$satuan->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">

            <label>Kode Satuan</label>

            <input
                type="text"
                name="kode_satuan"
                class="form-control"
                value="{{ old('kode_satuan',$satuan->kode_satuan) }}">

        </div>

        <div class="mb-3">

            <label>Nama Satuan</label>

            <input
                type="text"
                name="nama_satuan"
                class="form-control"
                value="{{ old('nama_satuan',$satuan->nama_satuan) }}">

        </div>

        <div class="mb-3">

            <label>Keterangan</label>

            <textarea
                name="keterangan"
                class="form-control"
                rows="4">{{ old('keterangan',$satuan->keterangan) }}</textarea>

        </div>

        <button class="btn btn-success">

            Update

        </button>

        <a href="{{ route('satuan.index') }}"
           class="btn btn-secondary">

            Kembali

        </a>

    </form>

</div>

@endsection