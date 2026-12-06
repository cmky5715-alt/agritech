@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard Pertanian & Rantai Pasok')

@section('content')
<div class="row">
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ $stats['total_petani'] }}</h3>
                <p>Petani ({{ number_format($stats['total_luas_hektar'], 2) }} Ha)</p>
            </div>
            <div class="icon"><i class="fas fa-users"></i></div>
            <a href="{{ route('petani.index') }}" class="small-box-footer">Detail Petani <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ number_format($stats['total_panen_kg'], 0, ',', '.') }} <sup style="font-size:16px">kg</sup></h3>
                <p>Total Volume Panen</p>
            </div>
            <div class="icon"><i class="fas fa-tractor"></i></div>
            <a href="{{ route('panen.index') }}" class="small-box-footer">Data Panen <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>Rp {{ number_format($stats['total_omzet'] / 1000000, 1, ',', '.') }} Jt</h3>
                <p>Omzet ({{ $stats['total_pesanan'] }} Pesanan)</p>
            </div>
            <div class="icon"><i class="fas fa-shopping-cart"></i></div>
            <a href="{{ route('pesanan.index') }}" class="small-box-footer">Transaksi <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-primary">
            <div class="inner">
                <h3>{{ $stats['pengiriman_aktif'] }}</h3>
                <p>Pengiriman Aktif (Pupuk: {{ number_format($stats['stok_pupuk_kg']) }} kg)</p>
            </div>
            <div class="icon"><i class="fas fa-truck"></i></div>
            <a href="{{ route('pengiriman.index') }}" class="small-box-footer">Logistik <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card card-outline card-success">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-tractor mr-1"></i> Hasil Panen Terbaru</h3>
                <div class="card-tools"><a href="{{ route('panen.index') }}" class="btn btn-tool btn-sm">Lihat Semua</a></div>
            </div>
            <div class="card-body p-0 table-responsive">
                <table class="table table-striped table-sm mb-0">
                    <thead><tr><th>Tanggal</th><th>Komoditas</th><th>Petani</th><th>Jumlah</th><th>Grade</th></tr></thead>
                    <tbody>
                        @forelse($panenTerbaru as $p)
                        <tr>
                            <td>{{ $p->tanggal_panen->format('d/m/Y') }}</td>
                            <td class="font-weight-bold">{{ $p->produk->nama_produk }}</td>
                            <td>{{ $p->lahan->petani->nama_petani }}</td>
                            <td>{{ number_format($p->jumlah, 0, ',', '.') }} {{ $p->produk->satuan }}</td>
                            <td><span class="badge badge-success">{{ $p->kualitas }}</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted py-3">Belum ada data panen.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-truck mr-1"></i> Pesanan & Rantai Pasok Terbaru</h3>
                <div class="card-tools"><a href="{{ route('pesanan.index') }}" class="btn btn-tool btn-sm">Lihat Semua</a></div>
            </div>
            <div class="card-body p-0 table-responsive">
                <table class="table table-striped table-sm mb-0">
                    <thead><tr><th>ID</th><th>Distributor</th><th>Produk</th><th>Total</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($pesananTerbaru as $o)
                        <tr>
                            <td>#{{ $o->id }}</td>
                            <td class="font-weight-bold">{{ $o->distributor->nama_distributor }}</td>
                            <td>{{ $o->panen->produk->nama_produk }}</td>
                            <td>Rp {{ number_format($o->total_harga, 0, ',', '.') }}</td>
                            <td><span class="badge badge-info text-uppercase">{{ $o->status }}</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted py-3">Belum ada pesanan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
