@extends('layouts.app')
@section('title', 'Edit User')
@section('page-title', 'Edit Data User')
@section('content')
<div class="card card-outline card-warning">
    <form action="{{ route('users.update', $user) }}" method="POST">
        @csrf @method('PUT')
        <div class="card-body">
            <div class="form-group"><label>Nama Lengkap</label><input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required></div>
            <div class="form-group"><label>Email</label><input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required></div>
            <div class="form-group">
                <label>Role</label>
                <select name="role" class="form-control" required>
                    @foreach(['admin', 'manajer', 'petani', 'distributor', 'kurir'] as $r)
                        <option value="{{ $r }}" {{ $user->role === $r ? 'selected' : '' }}>{{ ucfirst($r) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="row">
                <div class="col-md-6 form-group"><label>Password Baru (Kosongkan jika tetap)</label><input type="password" name="password" class="form-control"></div>
                <div class="col-md-6 form-group"><label>Konfirmasi Password Baru</label><input type="password" name="password_confirmation" class="form-control"></div>
            </div>
            <div class="form-check"><input type="checkbox" name="is_active" value="1" class="form-check-input" id="act" {{ $user->is_active ? 'checked' : '' }}><label class="form-check-label" for="act">Akun Aktif</label></div>
        </div>
        <div class="card-footer">
            <button class="btn btn-warning"><i class="fas fa-save mr-1"></i> Perbarui</button>
            <a href="{{ route('users.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection
