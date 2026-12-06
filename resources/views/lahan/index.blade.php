@extends('layouts.app')
@section('title', 'Data Lahan')
@section('page-title', 'Manajemen Lahan Pertanian')
@section('content')
<div class="card card-outline card-success mb-4">
    <div class="card-header"><h3 class="card-title">Tambah Lahan</h3></div>
    <form action="{{ route('lahan.store') }}" method="POST">
        @csrf
        <div class="card-body row">
            <div class="form-group col-md-3">
                <label>Petani</label>
                <select name="petani_id" class="form-control" required>
                    <option value="">-- Pilih Petani --</option>
                    @foreach($petaniList as $pt) <option value="{{ $pt->id }}">{{ $pt->nama_petani }}</option> @endforeach
                </select>
            </div>
            <div class="form-group col-md-4"><label>Lokasi Lahan</label><input type="text" name="lokasi" class="form-control" required></div>
            <div class="form-group col-md-2"><label>Luas (Ha)</label><input type="number" step="0.01" name="luas_hektar" class="form-control" required></div>
            <div class="form-group col-md-2"><label>Jenis Tanah</label><input type="text" name="jenis_tanah" class="form-control" placeholder="Aluvial"></div>
            <div class="form-group col-md-1 d-flex align-items-end"><button class="btn btn-success btn-block"><i class="fas fa-plus"></i></button></div>
        </div>
    </form>
</div>
<div class="card card-outline card-info">
    <div class="card-header"><h3 class="card-title">Daftar Lahan</h3></div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="thead-light"><tr><th>Lokasi</th><th>Petani Pemilik</th><th>Luas (Ha)</th><th>Jenis Tanah</th><th>Aksi</th></tr></thead>
            <tbody>
                @foreach($lahan as $l)
                <tr>
                    <td class="font-weight-bold">{{ $l->lokasi }}</td>
                    <td>{{ $l->petani->nama_petani }}</td>
                    <td>{{ $l->luas_hektar }} Ha</td>
                    <td>{{ $l->jenis_tanah ?? '-' }}</td>
                    <td>
                        <form action="{{ route('lahan.destroy', $l) }}" method="POST" onsubmit="return confirm('Hapus lahan?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-xs"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{ $lahan->links() }}
    </div>
</div>
@endsection
