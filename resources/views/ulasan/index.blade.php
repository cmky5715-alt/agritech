@extends('layouts.app')
@section('title', 'Ulasan Produk')
@section('page-title', 'Ulasan & Rating Kualitas Produk')
@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card card-outline card-success">
            <div class="card-header"><h3 class="card-title">Tambah Ulasan</h3></div>
            <form action="{{ route('ulasan.store') }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="form-group"><label>Produk</label><select name="produk_id" class="form-control" required>@foreach($produkList as $pr)<option value="{{ $pr->id }}">{{ $pr->nama_produk }}</option>@endforeach</select></div>
                    <div class="form-group"><label>Distributor</label><select name="distributor_id" class="form-control" required>@foreach($distributorList as $d)<option value="{{ $d->id }}">{{ $d->nama_distributor }}</option>@endforeach</select></div>
                    <div class="form-group"><label>Rating</label><select name="rating" class="form-control"><option value="5">5 - Sangat Baik</option><option value="4">4 - Baik</option><option value="3">3 - Cukup</option><option value="2">2 - Kurang</option><option value="1">1 - Buruk</option></select></div>
                    <div class="form-group"><label>Komentar</label><textarea name="komentar" class="form-control" rows="3"></textarea></div>
                    <button class="btn btn-success btn-block">Simpan Ulasan</button>
                </div>
            </form>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card card-outline card-info">
            <div class="card-header"><h3 class="card-title">Daftar Ulasan Kualitas</h3></div>
            <div class="card-body">
                @foreach($ulasan as $u)
                <div class="callout callout-success">
                    <div class="d-flex justify-content-between">
                        <strong>{{ $u->produk->nama_produk }}</strong>
                        <span class="text-warning">{!! str_repeat('<i class="fas fa-star"></i>', $u->rating) !!}</span>
                    </div>
                    <small class="text-muted">Oleh: {{ $u->distributor->nama_distributor }}</small>
                    <p class="mb-0 mt-1">{{ $u->komentar }}</p>
                </div>
                @endforeach
                {{ $ulasan->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
