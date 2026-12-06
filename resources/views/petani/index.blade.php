@extends('layouts.app')
@section('title', 'Data Petani')
@section('page-title', 'Manajemen Data Petani')
@section('content')
<div class="card card-outline card-success mb-4">
    <div class="card-header"><h3 class="card-title">Tambah Petani Mitra</h3></div>
    <form action="{{ route('petani.store') }}" method="POST">
        @csrf
        <div class="card-body row">
            <div class="form-group col-md-3"><label>Nama Petani</label><input type="text" name="nama_petani" class="form-control" required></div>
            <div class="form-group col-md-2"><label>No. HP (WA)</label><input type="text" name="no_hp" class="form-control" placeholder="0812xxxx" required></div>
            <div class="form-group col-md-3"><label>Kelompok Tani</label><input type="text" name="kelompok_tani" class="form-control"></div>
            <div class="form-group col-md-3"><label>Alamat</label><input type="text" name="alamat" class="form-control" required></div>
            <div class="form-group col-md-1 d-flex align-items-end"><button class="btn btn-success btn-block"><i class="fas fa-plus"></i></button></div>
        </div>
    </form>
</div>
<div class="card card-outline card-info">
    <div class="card-header"><h3 class="card-title">Daftar Petani</h3></div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="thead-light"><tr><th>Nama</th><th>No. HP</th><th>Kelompok Tani</th><th>Alamat</th><th>Lahan</th><th>Aksi</th></tr></thead>
            <tbody>
                @foreach($petani as $p)
                <tr>
                    <td class="font-weight-bold">{{ $p->nama_petani }}</td>
                    <td>{{ $p->no_hp }}</td>
                    <td>{{ $p->kelompok_tani ?? '-' }}</td>
                    <td>{{ $p->alamat }}</td>
                    <td><span class="badge badge-info">{{ $p->lahan_count }} Lahan</span></td>
                    <td>
                        <form action="{{ route('petani.destroy', $p) }}" method="POST" onsubmit="return confirm('Hapus petani?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-xs"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{ $petani->links() }}
    </div>
</div>
@endsection
