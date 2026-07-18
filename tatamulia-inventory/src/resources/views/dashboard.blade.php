@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <h2 class="mb-4">
        Dashboard Sistem Persediaan Barang
    </h2>

    <!-- Statistik -->
    <div class="row">

        <div class="col-md-3 mb-4">

            <div class="card bg-primary text-white shadow">

                <div class="card-body text-center">

                    <h5>Total Barang</h5>

                    <h2>{{ $totalBarang }}</h2>

                </div>

            </div>

        </div>

        <div class="col-md-3 mb-4">

            <div class="card bg-success text-white shadow">

                <div class="card-body text-center">

                    <h5>Total Gudang</h5>

                    <h2>{{ $totalGudang }}</h2>

                </div>

            </div>

        </div>

        <div class="col-md-3 mb-4">

            <div class="card bg-warning text-dark shadow">

                <div class="card-body text-center">

                    <h5>Total Supplier</h5>

                    <h2>{{ $totalSupplier }}</h2>

                </div>

            </div>

        </div>

        <div class="col-md-3 mb-4">

            <div class="card bg-info text-white shadow">

                <div class="card-body text-center">

                    <h5>Total Kategori</h5>

                    <h2>{{ $totalKategori }}</h2>

                </div>

            </div>

        </div>

    </div>

    <!-- Statistik Transaksi -->

    <div class="row">

        <div class="col-md-4 mb-4">

            <div class="card border-success shadow">

                <div class="card-body text-center">

                    <h5>Barang Masuk</h5>

                    <h2 class="text-success">

                        {{ $barangMasuk }}

                    </h2>

                </div>

            </div>

        </div>

        <div class="col-md-4 mb-4">

            <div class="card border-danger shadow">

                <div class="card-body text-center">

                    <h5>Barang Keluar</h5>

                    <h2 class="text-danger">

                        {{ $barangKeluar }}

                    </h2>

                </div>

            </div>

        </div>

        <div class="col-md-4 mb-4">

            <div class="card border-warning shadow">

                <div class="card-body text-center">

                    <h5>Mutasi Barang</h5>

                    <h2 class="text-warning">

                        {{ $mutasiBarang }}

                    </h2>

                </div>

            </div>

        </div>

    </div>
        <div class="mb-3">

        <form action="{{ route('sinkronisasi.simulasi') }}" method="POST">

            @csrf

            <button class="btn btn-primary">

                🔄 Sinkronkan Semua Node

            </button>

        </form>

        @if(session('success'))

        <div class="alert alert-success">

        {{ session('success') }}

        </div>

        @endif

</div>
    <!-- Grafik Barang Masuk & Barang Keluar -->

    <div class="row">

        <div class="col-lg-6 mb-4">

            <div class="card shadow">

                <div class="card-header bg-success text-white">

                    Grafik Barang Masuk

                </div>

                <div class="card-body">

                    <div style="height:280px">

                        <canvas id="chartMasuk"></canvas>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-lg-6 mb-4">

            <div class="card shadow">

                <div class="card-header bg-danger text-white">

                    Grafik Barang Keluar

                </div>

                <div class="card-body">

                    <div style="height:280px">

                        <canvas id="chartKeluar"></canvas>

                    </div>

                </div>

            </div>

        </div>

    </div>
        <!-- Grafik Mutasi & Stok Gudang -->

    <div class="row">

        <div class="col-lg-6 mb-4">

            <div class="card shadow">

                <div class="card-header bg-warning text-dark">

                    Grafik Mutasi Barang

                </div>

                <div class="card-body">

                    <div style="height:280px">

                        <canvas id="chartMutasi"></canvas>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-lg-6 mb-4">

            <div class="card shadow">

                <div class="card-header bg-primary text-white">

                    Grafik Total Stok per Gudang

                </div>

                <div class="card-body">

                    <div style="height:280px">

                        <canvas id="chartGudang"></canvas>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- Grafik Kategori & Supplier -->

    <div class="row">

        <div class="col-lg-6 mb-4">

            <div class="card shadow">

                <div class="card-header bg-info text-white">

                    Barang per Kategori

                </div>

                <div class="card-body">

                    <div style="height:280px">

                        <canvas id="chartKategori"></canvas>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-lg-6 mb-4">

            <div class="card shadow">

                <div class="card-header bg-secondary text-white">

                    Barang per Supplier

                </div>

                <div class="card-body">

                    <div style="height:280px">

                        <canvas id="chartSupplier"></canvas>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- Barang Stok Menipis -->

    <div class="card shadow">

        <div class="card-header bg-danger text-white">

            Barang Dengan Stok Menipis

        </div>

        <div class="card-body">

            <table class="table table-bordered table-hover">

                <thead class="table-light">

                    <tr>

                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th>Gudang</th>
                        <th>Kategori</th>
                        <th>Supplier</th>
                        <th>Stok</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($stokMenipis as $item)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $item->kode_barang }}</td>

                            <td>{{ $item->nama_barang }}</td>

                            <td>{{ $item->gudang->nama_gudang }}</td>

                            <td>{{ $item->kategori->nama_kategori }}</td>

                            <td>{{ $item->supplier->nama_supplier }}</td>

                            <td>

                                <span class="badge bg-danger">

                                    {{ $item->stok }}

                                </span>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="7" class="text-center">

                                Tidak ada barang dengan stok menipis.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

<div class="row mt-4">

    <div class="col-12">

        <div class="card shadow">

            <div class="card-header bg-dark text-white">

                Monitoring Distribusi Data Antar Node

            </div>

            <div class="card-body">

                <table class="table table-bordered table-striped">

                    <thead class="table-light">

                        <tr>

                            <th>Node</th>
                            <th>Gudang</th>
                            <th>Jumlah Barang</th>
                            <th>Total Stok</th>
                            <th>Status</th>
                            <th>Sinkronisasi Terakhir</th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($monitoringNode as $node)

                        <tr>

                            <td>{{ $node['node'] }}</td>

                            <td>{{ $node['nama_gudang'] }}</td>

                            <td>{{ $node['jumlah_barang'] }}</td>

                            <td>{{ $node['total_stok'] }}</td>

                            <td>

                                <span class="badge bg-success">

                                    🟢 {{ $node['status'] }}

                                </span>

                            </td>

                            <td>

                                {{ $node['sinkron'] }}

                            </td>

                        </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<div class="row mt-4">

    <div class="col-12">

        <div class="card shadow">

            <div class="card-header bg-primary text-white">

                Riwayat Sinkronisasi Antar Node

            </div>

            <div class="card-body">

                <table class="table table-striped table-bordered">

                    <thead class="table-dark">

                        <tr>

                            <th>No</th>

                            <th>Node Asal</th>

                            <th>Node Tujuan</th>

                            <th>Aktivitas</th>

                            <th>Status</th>

                            <th>Waktu</th>

                        </tr>

                    </thead>

                    <tbody>

                    @foreach($riwayatSinkronisasi as $item)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $item->node_asal }}</td>

                            <td>{{ $item->node_tujuan }}</td>

                            <td>{{ $item->aktivitas }}</td>

                            <td>

                                <span class="badge bg-success">

                                    {{ $item->status }}

                                </span>

                            </td>

                            <td>

                                {{ $item->waktu->format('d-m-Y H:i') }}

                            </td>

                        </tr>

                    @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>
<div class="row mt-4">

    <div class="col-md-12">

        <div class="card shadow">

            <div class="card-header bg-dark text-white">

                Grafik Aktivitas Sinkronisasi

            </div>

            <div class="card-body">

                <div style="height:350px">

                    <canvas id="chartSinkronisasi"></canvas>

                </div>

            </div>

        </div>

    </div>

</div>
<div class="card shadow mt-4">

    <div class="card-header bg-dark text-white">

        Monitoring Sinkronisasi Node

    </div>

    <div class="card-body">

        <table class="table table-bordered">

            <thead>

                <tr>

                    <th>Node</th>
                    <th>Gudang</th>
                    <th>Status</th>
                    <th>Last Sync</th>

                </tr>

            </thead>

            <tbody>

            @foreach($monitoringNode as $item)

            <tr>

                <td>{{ $item['node'] }}</td>

                <td>{{ $item['nama_gudang'] }}</td>

                <td>{{ $item['jumlah_barang'] }}</td>

                <td>{{ $item['total_stok'] }}</td>

                <td>

                    @if($item['status']=='Online')
                        <span class="badge bg-success">Online</span>
                    @else
                        <span class="badge bg-danger">Offline</span>
                    @endif

                </td>

                <td>{{ $item['sinkron'] }}</td>

            </tr>

            @endforeach

            </tbody>

        </table>

    </div>

</div>

<div class="row mt-4">

    <div class="col-md-3">

        <div class="card bg-dark text-white shadow">

            <div class="card-body text-center">

                <h6>Total Node</h6>

                <h2>{{ $totalNode }}</h2>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card bg-success text-white shadow">

            <div class="card-body text-center">

                <h6>Node Online</h6>

                <h2>{{ $nodeOnline }}</h2>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card bg-danger text-white shadow">

            <div class="card-body text-center">

                <h6>Node Offline</h6>

                <h2>{{ $nodeOffline }}</h2>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card bg-warning shadow">

            <div class="card-body text-center">

                <h6>Node Sinkron</h6>

                <h2>{{ $nodeSinkron }}</h2>

            </div>

        </div>

    </div>

</div>

<div class="row mb-4">

    <div class="col-md-12">

        <div class="alert alert-info">

            <strong>Last Synchronization :</strong>

            @if($lastSync)

                {{ $lastSync->node }}

                -

                {{ $lastSync->waktu_sync }}

            @else

                Belum ada sinkronisasi.

            @endif

        </div>

    </div>

<div class="row mt-4">

    <div class="col-md-6">

        <div class="card shadow">

            <div class="card-header bg-primary text-white">
                Status Node
            </div>

            <div class="card-body">

                <div style="height:280px;">
                    <canvas id="chartNode"></canvas>
                </div>

            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const bulan = ["Jan","Feb","Mar","Apr","Mei","Jun","Jul","Ags","Sep","Okt","Nov","Des"];

/* ==========================================
   GRAFIK BARANG MASUK
========================================== */

const labelMasuk = [];
const dataMasuk = [];

@foreach($grafikMasuk as $item)
labelMasuk.push(bulan[{{ $item->bulan }}-1]);
dataMasuk.push({{ $item->total }});
@endforeach

new Chart(document.getElementById('chartMasuk'),{
    type:'bar',
    data:{
        labels:labelMasuk,
        datasets:[{
            label:'Barang Masuk',
            data:dataMasuk,
            backgroundColor:'#198754'
        }]
    },
    options:{
        responsive:true,
        maintainAspectRatio:false,
        scales:{
            y:{
                beginAtZero:true
            }
        }
    }
});


/* ==========================================
   GRAFIK BARANG KELUAR
========================================== */

const labelKeluar = [];
const dataKeluar = [];

@foreach($grafikKeluar as $item)
labelKeluar.push(bulan[{{ $item->bulan }}-1]);
dataKeluar.push({{ $item->total }});
@endforeach

new Chart(document.getElementById('chartKeluar'),{
    type:'bar',
    data:{
        labels:labelKeluar,
        datasets:[{
            label:'Barang Keluar',
            data:dataKeluar,
            backgroundColor:'#dc3545',
            fill:true,
            tension:0.4
        }]
    },
    options:{
        responsive:true,
        maintainAspectRatio:false,
        scales:{
            y:{
                beginAtZero:true
            }
        }
    }
});


/* ==========================================
   GRAFIK MUTASI
========================================== */

const labelMutasi = [];
const dataMutasi = [];

@foreach($grafikMutasi as $item)
labelMutasi.push(bulan[{{ $item->bulan }}-1]);
dataMutasi.push({{ $item->total }});
@endforeach

new Chart(document.getElementById('chartMutasi'),{
    type:'bar',
    data:{
        labels:labelMutasi,
        datasets:[{
            label:'Mutasi Barang',
            data:dataMutasi,
            backgroundColor:'#ffc107'
        }]
    },
    options:{
        responsive:true,
        maintainAspectRatio:false,
        scales:{
            y:{
                beginAtZero:true
            }
        }
    }
});


/* ==========================================
   GRAFIK STOK GUDANG
========================================== */

const gudang = [];
const stok = [];

@foreach($stokGudang as $item)
gudang.push("{{ $item->nama_gudang }}");
stok.push({{ $item->barangs->sum('stok') }});
@endforeach

new Chart(document.getElementById('chartGudang'),{
    type:'bar',
    data:{
        labels:gudang,
        datasets:[{
            label:'Total Stok',
            data:stok,
            backgroundColor:[
                '#0d6efd',
                '#198754',
                '#ffc107',
                '#dc3545',
                '#6610f2',
                '#20c997'
            ]
        }]
    },
    options:{
        responsive:true,
        maintainAspectRatio:false,
        scales:{
            y:{
                beginAtZero:true
            }
        }
    }
});


/* ==========================================
   GRAFIK KATEGORI
========================================== */

const kategori = [];
const jumlahKategori = [];

@foreach($grafikKategori as $item)
kategori.push("{{ $item->nama_kategori }}");
jumlahKategori.push({{ $item->barangs_count }});
@endforeach

new Chart(document.getElementById('chartKategori'),{
    type:'pie',
    data:{
        labels:kategori,
        datasets:[{
            data:jumlahKategori,
            backgroundColor:[
                '#0d6efd',
                '#198754',
                '#ffc107',
                '#dc3545',
                '#6610f2',
                '#20c997',
                '#fd7e14'
            ]
        }]
    },
    options:{
        responsive:true,
        maintainAspectRatio:false
    }
});


/* ==========================================
   GRAFIK SUPPLIER
========================================== */

const supplier = [];
const jumlahSupplier = [];

@foreach($grafikSupplier as $item)
supplier.push("{{ $item->nama_supplier }}");
jumlahSupplier.push({{ $item->barangs_count }});
@endforeach

new Chart(document.getElementById('chartSupplier'),{
    type:'doughnut',
    data:{
        labels:supplier,
        datasets:[{
            data:jumlahSupplier,
            backgroundColor:[
                '#198754',
                '#0d6efd',
                '#ffc107',
                '#dc3545',
                '#6610f2',
                '#20c997',
                '#fd7e14'
            ]
        }]
    },
    options:{
        responsive:true,
        maintainAspectRatio:false
    }
});

new Chart(document.getElementById('chartNode'), {
    type: 'doughnut',

    data: {
        labels: ['Online','Offline','Sinkron'],
        datasets: [{
            data: [
                {{ $nodeOnline }},
                {{ $nodeOffline }},
                {{ $nodeSinkron }}
            ],
            backgroundColor: [
                '#198754',
                '#dc3545',
                '#ffc107'
            ]
        }]
    },

    options:{
        responsive:true,
        maintainAspectRatio:false
    }

});

// ==========================================
// Grafik Aktivitas Sinkronisasi
// ==========================================

let nodeSinkron = [];
let totalSinkron = [];

@foreach($grafikSinkronisasi as $item)

nodeSinkron.push("{{ $item->node_asal }}");
totalSinkron.push({{ $item->total }});

@endforeach

new Chart(document.getElementById('chartSinkronisasi'),{

    type:'bar',

    data:{

        labels:nodeSinkron,

        datasets:[{

            label:'Jumlah Sinkronisasi',

            data:totalSinkron,

            backgroundColor:[
                '#198754',
                '#0d6efd',
                '#ffc107',
                '#dc3545',
                '#6610f2',
                '#20c997'
            ]

        }]

    },

    options:{

        responsive:true,

        maintainAspectRatio:false,

        scales:{

            y:{

                beginAtZero:true

            }

        }

    }

});
</script>

@endsection
