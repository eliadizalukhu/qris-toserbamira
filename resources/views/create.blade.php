@extends('app')

@section('content')
<div class="container mt-4" style="max-width: 600px;">
    <div class="card shadow-sm p-4 bg-white">
        <h5 class="fw-bold mb-3">📝 Tambah Akun Baru</h5>
        <hr>

        @if ($errors->any())
            <div class="alert alert-danger p-2">
                <ul class="mb-0 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('user.store') }}" method="POST">
            @csrf {{-- Token Keamanan Kritis Laravel --}}

            <div class="mb-3">
                <label class="form-label fw-bold">Nama Lengkap</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Masukkan nama user baru" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Alamat Email Login</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="contoh: kasirmira@gmail.com" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Password Akun</label>
                <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Konfirmasi Ulang Password</label>
                <input type="password" name="password_confirmation" class="form-control" placeholder="Ketik kembali password di atas" required>
            </div>

            <hr>
            <div class="mb-3 bg-light p-2 rounded">
                <small class="text-muted d-block mb-2">* Informasi Profil Tambahan</small>
                
                <div class="mb-2">
                    <label class="form-label fw-bold">Nomor HP</label>
                    <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp') }}" placeholder="0822xxxxxxx">
                </div>

                <div>
                    <label class="form-label fw-bold">Alamat Rumah</label>
                    <textarea name="alamat" class="form-control" rows="3" placeholder="Masukkan alamat lengkap rumah">{{ old('alamat') }}</textarea>
                </div>
            </div>

            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-success">Simpan & Daftarkan</button>
            </div>
        </form>
    </div>
</div>
@endsection