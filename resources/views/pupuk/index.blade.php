@extends('layouts.app')
@section('title', 'Pupuk & Pemupukan')
@section('page-title', 'Gudang Pupuk & Riwayat Pemupukan')
@section('content')
<div class="row">
    <div class="col-md-5">
        <div class="card card-outline card-success">
            <div class="card-header"><h3 class="card-title">Tambah Stok Pupuk</h3></div>
            <form action="{{ route('pupuk.store') }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="form-group"><label>Nama Pupuk</label><input type="text" name="nama_pupuk" class="form-control" required></div>
                    <div class="form-group"><label>Jenis Pupuk</label><input type="text" name="jenis_pupuk" class="form-control" placeholder="Organik / Anorganik" required></div>
                    <div class="row">
                        <div class="col-6 form-group"><label>Stok (kg)</label><input type="number" name="stok_kg" class="form-control" required></div>
                        <div class="col-6 form-group"><label>Harga/kg</label><input type="number" name="harga_per_kg" class="form-control" required></div>
                    </div>
                    <button class="btn btn-success btn-block">Simpan Pupuk</button>
                </div>
            </form>
        </div>
        <div class="card card-outline card-primary">
            <div class="card-header"><h3 class="card-title">Catat Pemupukan Lahan</h3></div>
            <form action="{{ route('pemupukan.store') }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="form-group"><label>Lahan</label>
                        <select name="lahan_id" class="form-control" required>
                            @foreach($lahanList as $l) <option value="{{ $l->id }}">{{ $l->lokasi }} ({{ $l->petani->nama_petani }})</option> @endforeach
                        </select>
                    </div>
                    <div class="form-group"><label>Pupuk</label>
                        <select name="pupuk_id" class="form-control" required>
                            @foreach($pupuk as $pk) <option value="{{ $pk->id }}">{{ $pk->nama_pupuk }} (Stok: {{ $pk->stok_kg }} kg)</option> @endforeach
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-6 form-group"><label>Tanggal</label><input type="date" name="tanggal_pemupukan" class="form-control" value="{{ date('Y-m-d') }}" required></div>
                        <div class="col-6 form-group"><label>Jumlah (kg)</label><input type="number" name="jumlah_kg" class="form-control" required></div>
                    </div>
                    <div class="form-group"><label>Catatan</label><input type="text" name="catatan" class="form-control"></div>
                    <button class="btn btn-primary btn-block">Simpan Pemupukan</button>
                </div>
            </form>
        </div>
    </div>
    <div class="col-md-7">
        <div class="card card-outline card-info">
            <div class="card-header"><h3 class="card-title">Stok Pupuk Tersedia</h3></div>
            <div class="card-body p-0 table-responsive">
                <table class="table table-sm table-striped mb-0">
                    <thead><tr><th>Nama</th><th>Jenis</th><th>Stok</th><th>Harga/kg</th></tr></thead>
                    <tbody>
                        @foreach($pupuk as $pk)
                        <tr><td class="font-weight-bold">{{ $pk->nama_pupuk }}</td><td>{{ $pk->jenis_pupuk }}</td><td><span class="badge badge-info">{{ number_format($pk->stok_kg) }} kg</span></td><td>Rp {{ number_format($pk->harga_per_kg,0,',','.') }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card card-outline card-secondary">
            <div class="card-header"><h3 class="card-title">Riwayat Pemupukan</h3></div>
            <div class="card-body table-responsive">
                <table class="table table-sm table-bordered">
                    <thead><tr><th>Tanggal</th><th>Lahan</th><th>Pupuk</th><th>Jumlah</th></tr></thead>
                    <tbody>
                        @foreach($pemupukan as $pm)
                        <tr><td>{{ $pm->tanggal_pemupukan->format('d/m/Y') }}</td><td>{{ $pm->lahan->lokasi }}</td><td>{{ $pm->pupuk->nama_pupuk }}</td><td>{{ $pm->jumlah_kg }} kg</td></tr>
                        @endforeach
                    </tbody>
                </table>
                {{ $pemupukan->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
