@extends('layouts.app')
@section('title', 'Pengiriman Logistik')
@section('page-title', 'Manajemen Pengiriman & Tracking Logistik')
@section('content')
<div class="card card-outline card-primary mb-4">
    <div class="card-header"><h3 class="card-title">Jadwalkan Pengiriman Baru</h3></div>
    <form action="{{ route('pengiriman.store') }}" method="POST">
        @csrf
        <div class="card-body row">
            <div class="form-group col-md-4"><label>Pesanan Siap Kirim</label>
                <select name="pesanan_id" class="form-control" required>
                    <option value="">-- Pilih Pesanan --</option>
                    @foreach($pesananSiapKirim as $ps)<option value="{{ $ps->id }}">#{{ $ps->id }} - {{ $ps->distributor->nama_distributor }} ({{ $ps->panen->produk->nama_produk }})</option>@endforeach
                </select>
            </div>
            <div class="form-group col-md-3"><label>Nama Kurir</label><input type="text" name="nama_kurir" class="form-control" required></div>
            <div class="form-group col-md-2"><label>Plat Kendaraan</label><input type="text" name="plat_kendaraan" class="form-control" placeholder="BA 1234 XX"></div>
            <div class="form-group col-md-2"><label>Tgl Kirim</label><input type="date" name="tanggal_kirim" class="form-control" value="{{ date('Y-m-d') }}" required></div>
            <div class="form-group col-md-1 d-flex align-items-end"><button class="btn btn-primary btn-block"><i class="fas fa-truck"></i></button></div>
            <div class="col-12">
                <div class="form-check">
                    <input type="checkbox" name="kirim_wa" value="1" class="form-check-input" id="waKirim" checked>
                    <label class="form-check-label text-success" for="waKirim"><i class="fab fa-whatsapp"></i> Kirim notifikasi pengiriman WA Fonnte</label>
                </div>
            </div>
        </div>
    </form>
</div>
<div class="card card-outline card-info">
    <div class="card-header"><h3 class="card-title">Daftar Pengiriman</h3></div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="thead-light"><tr><th>Pesanan</th><th>Kurir & Armada</th><th>Tgl Kirim</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @foreach($pengiriman as $k)
                <tr>
                    <td class="font-weight-bold">#{{ $k->pesanan_id }} - {{ $k->pesanan->distributor->nama_distributor }}<br><small class="text-muted">{{ $k->pesanan->panen->produk->nama_produk }}</small></td>
                    <td>{{ $k->nama_kurir }} ({{ $k->plat_kendaraan ?? '-' }})</td>
                    <td>{{ $k->tanggal_kirim->format('d/m/Y') }}</td>
                    <td><span class="badge {{ $k->status_kirim === 'tiba' ? 'badge-success' : 'badge-warning' }} text-uppercase">{{ str_replace('_', ' ', $k->status_kirim) }}</span></td>
                    <td>
                        @if($k->status_kirim !== 'tiba')
                        <form action="{{ route('pengiriman.status', $k) }}" method="POST">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status_kirim" value="tiba">
                            <button class="btn btn-success btn-xs"><i class="fab fa-whatsapp"></i> Tandai Tiba + WA</button>
                        </form>
                        @else
                        <span class="text-success text-sm">Tiba {{ $k->tanggal_tiba?->format('d/m/Y') }}</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{ $pengiriman->links() }}
    </div>
</div>
@endsection
