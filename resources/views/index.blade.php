@extends('app')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm p-4 bg-white">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold">👥 Kelola Pengguna Sistem</h4>
            <a href="{{ route('create') }}" class="btn btn-primary btn-sm">+ Tambah Akun Baru</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover table-bordered text-center">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Lengkap</th>
                        <th>Email Login</th>
                        <th>No HP Kasir</th>
                        <th>Alamat Rumah</th>
                        <th>Hak Akses (Role)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $index => $u)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="text-start">{{ $u->name }}</td>
                        <td class="text-start">{{ $u->email }}</td>
                        <td>{{ $u->no_hp ?? '-' }}</td> {{-- Jika admin, otomatis strip (-) --}}
                        <td class="text-start">{{ $u->alamat ?? '-' }}</td> {{-- Jika admin, otomatis strip (-) --}}
                        <td>
                            <span class="badge {{ $u->role == 'admin' ? 'bg-danger' : 'bg-success' }}">
                                {{ strtoupper($u->role) }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection