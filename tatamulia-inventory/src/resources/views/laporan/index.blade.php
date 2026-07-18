@extends('layouts.app')

@section('content')

<div class="container">

    <h2 class="mb-4">
        Laporan Sistem Persediaan
    </h2>

    <div class="row g-4">

        <!-- Barang -->
        <div class="col-md-3">

            <div class="card shadow-sm h-100">

                <div class="card-body">

                    <h5>Master Barang</h5>

                    <p>
                        Daftar seluruh barang pada setiap gudang.
                    </p>

                    <a href="{{ route('laporan.barang') }}"
                       class="btn btn-primary">

                        Lihat Laporan

                    </a>

                </div>

            </div>

        </div>

        <!-- Barang Masuk -->
        <div class="col-md-3">

            <div class="card shadow-sm h-100">

                <div class="card-body">

                    <h5>Barang Masuk</h5>

                    <p>
                        Laporan transaksi barang masuk.
                    </p>

                    <a href="{{ route('laporan.barang-masuk') }}"
                       class="btn btn-success">

                        Lihat Laporan

                    </a>

                </div>

            </div>

        </div>

        <!-- Barang Keluar -->
        <div class="col-md-3">

            <div class="card shadow-sm h-100">

                <div class="card-body">

                    <h5>Barang Keluar</h5>

                    <p>
                        Laporan transaksi barang keluar.
                    </p>

                    <a href="{{ route('laporan.barang-keluar') }}"
                       class="btn btn-danger">

                        Lihat Laporan

                    </a>

                </div>

            </div>

        </div>

        <!-- Mutasi Barang -->
        <div class="col-md-3">

            <div class="card shadow-sm h-100">

                <div class="card-body">

                    <h5>Mutasi Barang</h5>

                    <p>
                        Laporan mutasi barang antar gudang.
                    </p>

                    <a href="{{ route('laporan.mutasi') }}"
                       class="btn btn-warning">

                        Lihat Laporan

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection