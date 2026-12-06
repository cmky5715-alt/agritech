@extends('layouts.app')
@section('title', 'Hasil Panen')
@section('page-title', 'Pencatatan Hasil Panen & Notifikasi WA Petani')
@section('content')
<div class="card card-outline card-success mb-4">
    <div class="card-header"><h3 class="card-title">Catat Hasil Panen Baru</h3></div>
    <form action="{{ route('panen.store') }}" method="POST">
        @csrf
        <div class="card-body row">
            <div class="form-group col-md-3"><label>Lahan</label>
                <select name="lahan_id" class="form-control" required>@foreach($lahanList as $l)<option value="{{ $l->id }}">{{ $l->lokasi }} - {{ $l->petani->nama_petani }}</option>@endforeach</select>
            </div>
            <div class="form-group col-md-2"><label>Komoditas</label>
                <select name="produk_id" class="form-control" required>@foreach($produkList as $pr)<option value="{{ $pr->id }}">{{ $pr->nama_produk }}</option>@endforeach</select>
            </div>
            <div class="form-group col-md-2"><label>Tanggal Panen</label><input type="date" name="tanggal_panen" class="form-control" value="{{ date('Y-m-d') }}" required></div>
            <div class="form-group col-md-1"><label>Jumlah</label><input type="number" step="0.1" name="jumlah" class="form-control" required></div>
            <div class="form-group col-md-2"><label>Harga/Satuan</label><input type="number" name="harga_per_satuan" class="form-control" required></div>
            <div class="form-group col-md-1"><label>Grade</label><select name="kualitas" class="form-control"><option value="A">A</option><option value="B">B</option><option value="C">C</option></select></div>
            <div class="form-group col-md-1 d-flex align-items-end"><button class="btn btn-success btn-block"><i class="fas fa-save"></i></button></div>
            <div class="col-12">
                <div class="form-check">
                    <input type="checkbox" name="kirim_wa" value="1" class="form-check-input" id="waPanen" checked>
                    <label class="form-check-label text-success" for="waPanen"><i class="fab fa-whatsapp"></i> Kirim notifikasi WhatsApp Fonnte otomatis ke Petani</label>
                </div>
            </div>
        </div>
    </form>
</div>
<div class="card card-outline card-info">
    <div class="card-header"><h3 class="card-title">Daftar Hasil Panen</h3></div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="thead-light"><tr><th>Tanggal</th><th>Komoditas</th><th>Petani & Lahan</th><th>Stok</th><th>Harga</th><th>Grade</th><th>Aksi</th></tr></thead>
            <tbody>
                @foreach($panen as $p)
                <tr>
                    <td>{{ $p->tanggal_panen->format('d/m/Y') }}</td>
                    <td class="font-weight-bold">{{ $p->produk->nama_produk }}</td>
                    <td>{{ $p->lahan->petani->nama_petani }}<br><small class="text-muted">{{ $p->lahan->lokasi }}</small></td>
                    <td>{{ number_format($p->jumlah,0,',','.') }} {{ $p->produk->satuan }}</td>
                    <td>Rp {{ number_format($p->harga_per_satuan,0,',','.') }}</td>
                    <td><span class="badge badge-success">{{ $p->kualitas }}</span></td>
                    <td>
                        <form action="{{ route('panen.kirim-wa', $p) }}" method="POST" class="d-inline">@csrf<button class="btn btn-success btn-xs" title="Kirim WA Fonnte"><i class="fab fa-whatsapp"></i> WA</button></form>
                        <form action="{{ route('panen.destroy', $p) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus panen?')">@csrf @method('DELETE')<button class="btn btn-danger btn-xs"><i class="fas fa-trash"></i></button></form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{ $panen->links() }}
    </div>
</div>
@endsection
