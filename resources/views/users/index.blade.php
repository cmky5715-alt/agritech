@extends('layouts.app')
@section('title', 'Manajemen User')
@section('page-title', 'Manajemen User & Hak Akses')

@section('content')
<div class="card card-outline card-success">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title">Daftar Akun Pengguna AgriTech</h3>
        <a href="{{ route('users.create') }}" class="btn btn-success btn-sm ml-auto"><i class="fas fa-plus mr-1"></i> Tambah User</a>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('users.index') }}" class="row mb-3">
            <div class="col-md-5 mb-2">
                <input type="text" name="search" class="form-control" placeholder="Cari nama atau email..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3 mb-2">
                <select name="role" class="form-control">
                    <option value="">Semua Role</option>
                    @foreach(['admin', 'manajer', 'petani', 'distributor', 'kurir'] as $r)
                        <option value="{{ $r }}" {{ request('role') === $r ? 'selected' : '' }}>{{ ucfirst($r) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 mb-2">
                <button class="btn btn-success"><i class="fas fa-search"></i> Cari</button>
                <a href="{{ route('users.index') }}" class="btn btn-secondary">Reset</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="thead-light">
                    <tr><th>No</th><th>Nama</th><th>Email</th><th>Role</th><th>Status</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse($users as $u)
                    <tr>
                        <td>{{ $users->firstItem() + $loop->index }}</td>
                        <td class="font-weight-bold">{{ $u->name }}</td>
                        <td>{{ $u->email }}</td>
                        <td><span class="badge badge-primary text-uppercase">{{ $u->role }}</span></td>
                        <td>
                            @if($u->is_active)<span class="badge badge-success">Aktif</span>@else<span class="badge badge-danger">Nonaktif</span>@endif
                        </td>
                        <td>
                            <a href="{{ route('users.edit', $u) }}" class="btn btn-warning btn-xs"><i class="fas fa-edit"></i> Edit</a>
                            <form action="{{ route('users.destroy', $u) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus user ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-xs"><i class="fas fa-trash"></i> Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted">Belum ada data user.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $users->links() }}
    </div>
</div>
@endsection
