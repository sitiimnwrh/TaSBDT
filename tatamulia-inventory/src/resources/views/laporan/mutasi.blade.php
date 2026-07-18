@extends('layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2>Laporan Mutasi Barang</h2>

        <div>

            <a href="{{ route('laporan.index') }}"
               class="btn btn-secondary">

                ← Kembali

            </a>

            <a href="{{ route('laporan.mutasi.pdf') }}"
               class="btn btn-danger">

                Export PDF

            </a>

        </div>

    </div>

    <div class="card shadow">

        <div class="card-body">

            <table class="table table-bordered table-striped">

                <thead class="table-dark">

                    <tr>

                        <th width="60">No</th>
                        <th>Kode Mutasi</th>
                        <th>Tanggal</th>
                        <th>Barang</th>
                        <th>Gudang Asal</th>
                        <th>Gudang Tujuan</th>
                        <th width="90">Jumlah</th>
                        <th>Keterangan</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($mutasi as $item)

                        <tr>

                            <td class="text-center">

                                {{ $loop->iteration }}

                            </td>

                            <td>

                                {{ $item->kode_mutasi }}

                            </td>

                            <td>

                                {{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}

                            </td>

                            <td>

                                <strong>{{ $item->barang->kode_barang }}</strong>

                                <br>

                                {{ $item->barang->nama_barang }}

                            </td>

                            <td>

                                {{ $item->gudangAsal->nama_gudang }}

                            </td>

                            <td>

                                {{ $item->gudangTujuan->nama_gudang }}

                            </td>

                            <td class="text-center">

                                {{ $item->jumlah }}

                            </td>

                            <td>

                                {{ $item->keterangan ?? '-' }}

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="8" class="text-center text-muted">

                                Belum ada data mutasi barang.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection