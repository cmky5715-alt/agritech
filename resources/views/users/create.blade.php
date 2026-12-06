@extends('layouts.app')
@section('title', 'Tambah User')
@section('page-title', 'Tambah User Baru')
@section('content')
<div class="card card-outline card-success">
    <form action="{{ route('users.store') }}" method="POST">
        @csrf
        <div class="card-body">
            <div class="form-group"><label>Nama Lengkap</label><input type="text" name="name" class="form-control" value="{{ old('name') }}" required></div>
            <div class="form-group"><label>Email</label><input type="email" name="email" class="form-control" value="{{ old('email') }}" required></div>
            <div class="form-group">
                <label>Role</label>
                <select name="role" class="form-control" required>
                    @foreach(['admin', 'manajer', 'petani', 'distributor', 'kurir'] as $r)
                        <option value="{{ $r }}">{{ ucfirst($r) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="row">
                <div class="col-md-6 form-group"><label>Password</label><input type="password" name="password" class="form-control" required></div>
                <div class="col-md-6 form-group"><label>Konfirmasi Password</label><input type="password" name="password_confirmation" class="form-control" required></div>
            </div>
            <div class="form-check"><input type="checkbox" name="is_active" value="1" class="form-check-input" id="act" checked><label class="form-check-label" for="act">Akun Aktif</label></div>
        </div>
        <div class="card-footer">
            <button class="btn btn-success"><i class="fas fa-save mr-1"></i> Simpan</button>
            <a href="{{ route('users.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection
