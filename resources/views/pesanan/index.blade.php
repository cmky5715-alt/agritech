@extends('layouts.app')
@section('title', 'Pesanan & Pembayaran')
@section('page-title', 'Transaksi Pesanan & Pembayaran')
@section('content')
<div class="card card-outline card-success mb-4">
    <div class="card-header"><h3 class="card-title">Buat Pesanan Distributor</h3></div>
    <form action="{{ route('pesanan.store') }}" method="POST">
        @csrf
        <div class="card-body row">
            <div class="form-group col-md-3"><label>Distributor</label>
                <select name="distributor_id" class="form-control" required>@foreach($distributorList as $d)<option value="{{ $d->id }}">{{ $d->nama_distributor }}</option>@endforeach</select>
            </div>
            <div class="form-group col-md-3"><label>Stok Panen</label>
                <select name="panen_id" class="form-control" required>@foreach($panenList as $p)<option value="{{ $p->id }}">{{ $p->produk->nama_produk }} (Stok: {{ $p->jumlah }} @ Rp {{ number_format($p->harga_per_satuan,0,',','.') }})</option>@endforeach</select>
            </div>
            <div class="form-group col-md-2"><label>Tanggal</label><input type="date" name="tanggal_pesan" class="form-control" value="{{ date('Y-m-d') }}" required></div>
            <div class="form-group col-md-1"><label>Jumlah</label><input type="number" step="0.1" name="jumlah_pesan" class="form-control" required></div>
            <div class="form-group col-md-2"><label>Metode Bayar</label>
                <select name="metode_pembayaran" class="form-control"><option value="Transfer Bank">Transfer Bank</option><option value="QRIS">QRIS</option><option value="COD">COD</option></select>
            </div>
            <div class="form-group col-md-1 d-flex align-items-end"><button class="btn btn-success btn-block"><i class="fas fa-plus"></i></button></div>
            <div class="col-12">
                <div class="form-check">
                    <input type="checkbox" name="kirim_wa" value="1" class="form-check-input" id="waOrder" checked>
                    <label class="form-check-label text-success" for="waOrder"><i class="fab fa-whatsapp"></i> Kirim konfirmasi & tagihan WA Fonnte ke Distributor</label>
                </div>
            </div>
        </div>
    </form>
</div>
<div class="card card-outline card-info">
    <div class="card-header"><h3 class="card-title">Daftar Pesanan & Status Pembayaran</h3></div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="thead-light"><tr><th>ID</th><th>Tanggal</th><th>Distributor</th><th>Produk</th><th>Total</th><th>Status</th><th>Pembayaran</th></tr></thead>
            <tbody>
                @foreach($pesanan as $o)
                <tr>
                    <td>#{{ $o->id }}</td>
                    <td>{{ $o->tanggal_pesan->format('d/m/Y') }}</td>
                    <td class="font-weight-bold">{{ $o->distributor->nama_distributor }}</td>
                    <td>{{ $o->panen->produk->nama_produk }} ({{ $o->jumlah_pesan }} {{ $o->panen->produk->satuan }})</td>
                    <td class="font-weight-bold">Rp {{ number_format($o->total_harga,0,',','.') }}</td>
                    <td><span class="badge badge-info text-uppercase">{{ $o->status }}</span></td>
                    <td>
                        @if($o->pembayaran && $o->pembayaran->status_bayar === 'lunas')
                            <span class="badge badge-success"><i class="fas fa-check"></i> LUNAS</span>
                        @elseif($o->pembayaran)
                            <form action="{{ route('pembayaran.lunas', $o->pembayaran) }}" method="POST">@csrf<button class="btn btn-warning btn-xs"><i class="fab fa-whatsapp"></i> Verifikasi Lunas + WA</button></form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{ $pesanan->links() }}
    </div>
</div>
@endsection
