<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SRC Toserba Mira - Hubungi Kami</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        .navbar-src { background-color: #d32f2f; }
        .card-kontak { border: none; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

<nav class="navbar navbar-src shadow-sm mb-5 py-3 text-white">
    <div class="container d-flex justify-content-between align-items-center">
        <span class="navbar-brand mb-0 h1 text-white fs-5">
            <strong>SRC</strong> Toserba Mira — Informasi Kontak
        </span>
        <a href="{{ url('/') }}" class="btn btn-sm text-white fw-bold px-3 py-2 rounded-3 text-decoration-none" style="background-color: rgba(209, 5, 5, 0.2); border: 1px solid white;">
        ← Kembali ke Beranda
        </a>
    </div>
</nav>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-12 col-md-8">
            
            <div class="card card-kontak p-4 p-md-5 bg-white">
                <div class="d-flex align-items-center border-bottom pb-4 mb-4">
                    <div class="bg-danger text-white rounded-3 p-2 me-3 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px; font-size: 20px;">
                        📞
                    </div>
                    <div>
                        <h4 class="fw-bold text-dark mb-1">Hubungi Toserba Mira</h4>
                        <p class="text-muted small mb-0">Saluran informasi alamat operasional fisik toko dan layanan pelanggan retail</p>
                    </div>
                </div>

                <div class="row g-4">
                    <div class="col-md-6">
                        <h6 class="fw-bold text-secondary text-uppercase mb-3" style="font-size: 12px;">📍 Lokasi Toko</h6>
                        <div class="mb-3">
                            <label class="text-muted small d-block mb-1">Nama Usaha</label>
                            <span class="fw-bold text-dark">SRC Toserba Mira</span>
                        </div>
                        <div class="mb-3">
                            <label class="text-muted small d-block mb-1">Alamat Lengkap</label>
                            <span class="text-dark small d-block lh-base">Jl. Raya Cibolang Cisaat-Sukabumi No.RT 29a, RW.07, Cibatu, Kec. Cisaat, Kabupaten Sukabumi</span>
                        </div>
                        <div>
                            <label class="text-muted small d-block mb-1">Jam Kerja Operasional</label>
                            <span class="badge bg-success-subtle text-success fw-semibold px-2 py-1.5" style="font-size: 11px;">
                                Setiap Hari (07:00 - 22:00 WIB)
                            </span>
                        </div>
                    </div>

                    <div class="col-md-6 border-start ps-md-4">
                        <h6 class="fw-bold text-secondary text-uppercase mb-3" style="font-size: 12px;">💬 Hubungan & Bantuan</h6>
                        <p class="text-muted small lh-base mb-3">Jika Anda mengalami masalah mengenai konfirmasi nominal pembayaran QRIS ataupun kendala nota belanja, silakan hubungi kami:</p>
                        
                        <div class="d-flex align-items-center mb-3">
                            <div class="fs-4 me-3">💬</div>
                            <div>
                                <label class="text-muted d-block" style="font-size: 11px;">WhatsApp Hubungan Toko</label>
                                <a href="https://wa.me/+082114836068" target="_blank" class="text-danger fw-bold text-decoration-none small">
                                    +082114836068
                                </a>
                            </div>
                        </div>

                        <div class="d-flex align-items-center">
                            <div class="fs-4 me-3">✉️</div>
                            <div>
                                <label class="text-muted d-block" style="font-size: 11px;">Email Korespondensi</label>
                                <span class="text-dark fw-semibold small">support@tosserbamira.com</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>