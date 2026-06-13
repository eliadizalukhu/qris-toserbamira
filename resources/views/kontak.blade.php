@extends('app') @section('content')
<div class="container-fluid p-4">
    <div class="row">
        <div class="col-12 col-md-8 mx-auto">
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white text-start">
                <div class="d-flex align-items-center border-bottom pb-3 mb-4">
                    <div class="bg-danger text-white rounded-3 p-2.5 me-3 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                        <span class="fs-4">📞</span>
                    </div>
                    <div>
                        <h4 class="fw-bold text-dark mb-0">Informasi Kontak & Toko</h4>
                        <p class="text-muted small mb-0">Detail operasional dan bantuan teknis sistem SRC Toserba Mira</p>
                    </div>
                </div>

                <div class="row g-4">
                    <div class="col-md-6">
                        <h6 class="fw-bold text-secondary mb-3">📍 Lokasi & Operasional Toko</h6>
                        <div class="mb-3">
                            <label class="text-muted small d-block mb-1">Nama Usaha</label>
                            <span class="fw-bold text-dark text-sm">SRC Toserba Mira</span>
                        </div>
                        <div class="mb-3">
                            <label class="text-muted small d-block mb-1">Alamat Lengkap</label>
                            <span class="text-dark small d-block">Jl. Raya Cibolang Cisaat-Sukabumi No.RT 29a, RW.07, Cibatu, Kec. Cisaat, Kabupaten Sukabumi</span>
                        </div>
                        <div class="mb-3">
                            <label class="text-muted small d-block mb-1">Jam Operasional Kasir</label>
                            <span class="text-dark small d-block fw-semibold">Setiap Hari (07:00 - 22:00 WIB)</span>
                        </div>
                    </div>

                    <div class="col-md-6 border-start ps-md-4">
                        <h6 class="fw-bold text-secondary mb-3">🛠️ Bantuan Sistem & Developer</h6>
                        <p class="text-muted small">Jika terjadi kendala pada sistem integrasi pembayaran QRIS atau sinkronisasi stok, silakan hubungi saluran di bawah ini:</p>
                        
                        <div class="d-flex align-items-center mb-3">
                            <span class="fs-4 me-2">💬</span>
                            <div>
                                <label class="text-muted d-block" style="font-size: 11px;">WhatsApp Developer</label>
                                <a href="https://wa.me/6281234567890" target="_blank" class="text-danger fw-bold text-decoration-none small">+082114836068</a>
                            </div>
                        </div>

                        <div class="d-flex align-items-center">
                            <span class="fs-4 me-2">✉️</span>
                            <div>
                                <label class="text-muted d-block" style="font-size: 11px;">Email Dukungan</label>
                                <span class="text-dark fw-semibold small">support@tosserbamira.com</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection