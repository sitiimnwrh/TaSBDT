@extends('layouts.app')

@section('content')

<h3 class="mb-4">
    Monitoring Distribusi Data
</h3>

<div class="card shadow">

    <div class="card-header bg-primary text-white">

        Status Node Gudang

    </div>

    <div class="card-body">

        <table class="table table-bordered table-striped">

            <thead class="table-dark">

            <tr>

                <th>Node</th>
                <th>Gudang</th>
                <th>Total Barang</th>
                <th>Total Stok</th>
                <th>Status</th>
                <th>Sinkronisasi</th>

            </tr>

            </thead>

            <tbody>

            @foreach($nodes as $index=>$node)

            <tr>

                <td>

                    Node-{{ str_pad($index+1,2,'0',STR_PAD_LEFT) }}

                </td>

                <td>

                    {{ $node->nama_gudang }}

                </td>

                <td>

                    {{ $node->barangs->count() }}

                </td>

                <td>

                    {{ $node->barangs->sum('stok') }}

                </td>

                <td>

                    <span class="badge bg-success">

                        Online

                    </span>

                </td>

                <td>

                    {{ now()->format('d-m-Y H:i:s') }}

                </td>

            </tr>

            @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection