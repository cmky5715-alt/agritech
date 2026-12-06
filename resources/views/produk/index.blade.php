@extends('layouts.app')
@section('title', 'Komoditas Produk')
@section('page-title', 'Data Produk / Komoditas Pertanian')
@section('content')
<div class="card card-outline card-success mb-4">
    <div class="card-header"><h3 class="card-title">Tambah Komoditas</h3></div>
    <form action="{{ route('produk.store') }}" method="POST">
        @csrf
        <div class="card-body row">
            <div class="form-group col-md-5"><label>Nama Produk</label><input type="text" name="nama_produk" class="form-control" required></div>
            <div class="form-group col-md-4"><label>Kategori</label><input type="text" name="kategori" class="form-control" placeholder="Pangan Pokok / Hortikultura" required></div>
            <div class="form-group col-md-2"><label>Satuan</label><input type="text" name="satuan" class="form-control" value="kg" required></div>
            <div class="form-group col-md-1 d-flex align-items-end"><button class="btn btn-success btn-block"><i class="fas fa-plus"></i></button></div>
        </div>
    </form>
</div>
<div class="card card-outline card-info">
    <div class="card-header"><h3 class="card-title">Daftar Komoditas</h3></div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="thead-light"><tr><th>Nama Produk</th><th>Kategori</th><th>Satuan</th><th>Rating</th><th>Aksi</th></tr></thead>
            <tbody>
                @foreach($produk as $pr)
                <tr>
                    <td class="font-weight-bold">{{ $pr->nama_produk }}</td>
                    <td><span class="badge badge-success">{{ $pr->kategori }}</span></td>
                    <td>{{ $pr->satuan }}</td>
                    <td><i class="fas fa-star text-warning"></i> {{ number_format($pr->ulasan_avg_rating ?? 0, 1) }}</td>
                    <td>
                        <form action="{{ route('produk.destroy', $pr) }}" method="POST" onsubmit="return confirm('Hapus produk?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-xs"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{ $produk->links() }}
    </div>
</div>
@endsection
