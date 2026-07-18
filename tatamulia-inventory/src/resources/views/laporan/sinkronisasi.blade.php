@extends('layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between mb-3">

        <h3>Laporan Sinkronisasi Node</h3>

        <a href="{{ route('laporan.sinkronisasi.pdf') }}"
           class="btn btn-danger">

            Export PDF

        </a>

    </div>

    <div class="card shadow">

        <div class="card-body">

            <table class="table table-bordered table-striped">

                <thead class="table-dark">

                    <tr>

                        <th>No</th>
                        <th>Node</th>
                        <th>Gudang</th>
                        <th>Status</th>
                        <th>Last Sync</th>

                    </tr>

                </thead>

                <tbody>

                @forelse($sinkronisasi as $item)

                    <tr>

                        <td>
                            {{ $item->node }}
                        </td>
                        <td>
                            {{ $item->gudang->nama_gudang ?? '-' }}
                        </td>
                        <td>
                            {{ $item->status }}
                        </td>
                        <td>
                            {{ $item->waktu_sync }}
                        </td>

                            @if($item->status=="Online")

                                <span class="badge bg-success">

                                    Online

                                </span>

                            @elseif($item->status=="Offline")

                                <span class="badge bg-danger">

                                    Offline

                                </span>

                            @else

                                <span class="badge bg-warning">

                                    Sinkron

                                </span>

                            @endif

                        </td>

                        <td>{{ $item->waktu_sync }}</td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="5" class="text-center">

                            Belum ada data sinkronisasi.

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection