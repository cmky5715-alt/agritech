@extends('layouts.app')
@section('title', 'WhatsApp Fonnte')
@section('page-title', 'WhatsApp Gateway (Fonnte API)')
@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card card-outline card-success">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title"><i class="fab fa-whatsapp text-success mr-1"></i> Kirim Pesan Manual</h3>
                <span class="badge {{ $isConfigured ? 'badge-success' : 'badge-warning' }} ml-auto">{{ $isConfigured ? 'Token Aktif' : 'Mode Simulasi' }}</span>
            </div>
            <form action="{{ route('whatsapp.send') }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label>Pilih Kontak Cepat</label>
                        <select class="form-control" onchange="document.getElementById('targetHp').value=this.value">
                            <option value="">-- Pilih Petani / Distributor --</option>
                            <optgroup label="Petani">@foreach($petani as $p)<option value="{{ $p->no_hp }}">{{ $p->nama_petani }} ({{ $p->no_hp }})</option>@endforeach</optgroup>
                            <optgroup label="Distributor">@foreach($distributor as $d)<option value="{{ $d->no_hp }}">{{ $d->nama_distributor }} ({{ $d->no_hp }})</option>@endforeach</optgroup>
                        </select>
                    </div>
                    <div class="form-group"><label>Nomor WhatsApp Tujuan</label><input type="text" id="targetHp" name="target" class="form-control" placeholder="0812xxxxxxxx" required></div>
                    <div class="form-group"><label>Pesan</label><textarea name="message" class="form-control" rows="5" required placeholder="Tulis pesan informasi panen, harga, atau jadwal pengiriman..."></textarea></div>
                    <button class="btn btn-success btn-block"><i class="fas fa-paper-plane mr-1"></i> Kirim via Fonnte</button>
                </div>
            </form>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card card-outline card-info">
            <div class="card-header"><h3 class="card-title">Notifikasi Otomatis Aktif</h3></div>
            <div class="card-body">
                <ul class="list-group list-group-flush mb-3">
                    <li class="list-group-item"><i class="fas fa-check-circle text-success mr-2"></i><strong>Panen Baru:</strong> Kirim rincian panen & estimasi nilai ke HP Petani.</li>
                    <li class="list-group-item"><i class="fas fa-check-circle text-success mr-2"></i><strong>Pesanan Baru:</strong> Kirim tagihan & detail pesanan ke Distributor.</li>
                    <li class="list-group-item"><i class="fas fa-check-circle text-success mr-2"></i><strong>Pembayaran Lunas:</strong> Kirim bukti verifikasi lunas ke Distributor.</li>
                    <li class="list-group-item"><i class="fas fa-check-circle text-success mr-2"></i><strong>Update Pengiriman:</strong> Kirim info kurir, plat, & status tiba.</li>
                </ul>
                <div class="callout callout-info mb-0 text-sm">
                    <strong>Pengaturan .env:</strong><br>
                    <code>FONNTE_TOKEN=isi_token_fonnte_anda</code><br>
                    <code>FONNTE_URL=https://api.fonnte.com/send</code>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
