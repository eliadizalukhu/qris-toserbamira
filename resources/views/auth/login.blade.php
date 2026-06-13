<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - SRC Toserba Mira</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body { background-color: #b43a3a; } .login-card { max-width: 400px; margin-top: 100px; border-radius: 12px; }</style>
</head>
<body>
<div class="container d-flex justify-content-center">
    <div class="card login-card shadow p-4 w-100">
        <h3 class="text-center text-danger mb-1 fw-bold">SRC Toserba Mira</h3>
        <p class="text-center text-muted small mb-4">Sistem Informasi Pembayaran QRIS</p>
        
        @if($errors->has('error'))
            <div class="alert alert-danger text-center p-2 small">{{ $errors->first('error') }}</div>
        @endif

        <form action="{{ url('/login') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label text-muted small">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder=".........." required autocomplete="off">
            </div>
            <div class="mb-4">
                <label class="form-label text-muted small">Password</label>
                <input type="password" name="password" class="form-control" placeholder=".........." required>
            </div>
            <button type="submit" class="btn btn-danger w-100 py-2 shadow-sm">Masuk Sistem</button>
        </form>
    </div>
</div>
</body>
</html>