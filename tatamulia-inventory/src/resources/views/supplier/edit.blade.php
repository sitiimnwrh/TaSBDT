@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <h2>Edit Supplier</h2>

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

    <form action="{{ route('supplier.update',$supplier->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">

            <label>Kode Supplier</label>

            <input
                type="text"
                name="kode_supplier"
                class="form-control"
                value="{{ old('kode_supplier',$supplier->kode_supplier) }}">

        </div>

        <div class="mb-3">

            <label>Nama Supplier</label>

            <input
                type="text"
                name="nama_supplier"
                class="form-control"
                value="{{ old('nama_supplier',$supplier->nama_supplier) }}">

        </div>

        <div class="mb-3">

            <label>Alamat</label>

            <textarea
                name="alamat"
                class="form-control"
                rows="3">{{ old('alamat',$supplier->alamat) }}</textarea>

        </div>

        <div class="mb-3">

            <label>Telepon</label>

            <input
                type="text"
                name="telepon"
                class="form-control"
                value="{{ old('telepon',$supplier->telepon) }}">

        </div>

        <div class="mb-3">

            <label>Email</label>

            <input
                type="email"
                name="email"
                class="form-control"
                value="{{ old('email',$supplier->email) }}">

        </div>

        <button class="btn btn-success">

            Update

        </button>

        <a href="{{ route('supplier.index') }}"
           class="btn btn-secondary">

            Kembali

        </a>

    </form>

</div>

@endsection