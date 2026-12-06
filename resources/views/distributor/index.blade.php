@extends('layouts.app')
@section('title', 'Distributor')
@section('page-title', 'Manajemen Mitra Distributor')
@section('content')
<div class="card card-outline card-success mb-4">
    <div class="card-header"><h3 class="card-title">Tambah Distributor</h3></div>
    <form action="{{ route('distributor.store') }}" method="POST">
        @csrf
        <div class="card-body row">
            <div class="form-group col-md-3"><label>Nama Distributor</label><input type="text" name="nama_distributor" class="form-control" required></div>
            <div class="form-group col-md-2"><label>No. HP (WA)</label><input type="text" name="no_hp" class="form-control" required></div>
            <div class="form-group col-md-3"><label>Jenis Usaha</label><input type="text" name="jenis_usaha" class="form-control" placeholder="Grosir / Retail"></div>
            <div class="form-group col-md-3"><label>Alamat</label><input type="text" name="alamat" class="form-control" required></div>
            <div class="form-group col-md-1 d-flex align-items-end"><button class="btn btn-success btn-block"><i class="fas fa-plus"></i></button></div>
        </div>
    </form>
</div>
<div class="card card-outline card-info">
    <div class="card-header"><h3 class="card-title">Daftar Distributor</h3></div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="thead-light"><tr><th>Nama</th><th>No. HP</th><th>Jenis Usaha</th><th>Alamat</th><th>Pesanan</th><th>Aksi</th></tr></thead>
            <tbody>
                @foreach($distributor as $d)
                <tr>
                    <td class="font-weight-bold">{{ $d->nama_distributor }}</td>
                    <td>{{ $d->no_hp }}</td>
                    <td>{{ $d->jenis_usaha ?? '-' }}</td>
                    <td>{{ $d->alamat }}</td>
                    <td><span class="badge badge-primary">{{ $d->pesanan_count }}</span></td>
                    <td><form action="{{ route('distributor.destroy', $d) }}" method="POST" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="btn btn-danger btn-xs"><i class="fas fa-trash"></i></button></form></td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{ $distributor->links() }}
    </div>
</div>
@endsection
