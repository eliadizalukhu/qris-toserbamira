<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi Gagal - SRC Toserba Mira</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        body {
            background-color: #f8fafc;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        }
        .box-container { 
            max-width: 400px; 
            margin: 60px auto; 
            background: #ffffff; 
            padding: 30px 25px; 
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        } 
        .badge-status {
            border: 1px solid #fca5a5;
            color: #ef4444;
            background-color: #fff5f5;
            padding: 6px 24px;
            font-size: 14px;
            font-weight: 500;
            display: inline-block;
        }
        .border-bantuan {
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 18px;
            text-align: left;
        }
        .btn-coba-lagi {
            background-color: #dbdbdb;
            color: #334155;
            font-weight: 600;
            border: none;
            padding: 10px;
            font-size: 14px;
            transition: all 0.2s ease;
        }
        .btn-coba-lagi:hover {
            background-color: #cbd5e1;
            color: #1e293b;
        }
        .text-header-sub {
            color: #64748b;
            font-size: 13px;
        }
    </style>
</head>
<body>

<div class="box-container shadow-sm">
    <div class="text-center mb-4">
        <h5 class="fw-bold text-dark mb-1" style="letter-spacing: 0.3px;">Bantuan Pelanggan</h5>
        <p class="text-header-sub mb-0">SRC Toserba Mira - Solusi kendala Transaksi</p>
    </div>

    <div class="text-center my-4">
        <div class="mb-2">
            <i class="bi bi-exclamation-triangle-fill text-warning" style="font-size: 70px;"></i>
        </div>
        <h5 class="fw-bold text-dark mb-3" style="letter-spacing: 0.2px;">Pembayaran Gagal</h5>
        
        <div class="badge-status rounded-1 mb-3">
            Status : Transaksi gagal
        </div>
    </div>

    <div class="border-bantuan mb-4">
        <span class="fw-bold text-danger d-block mb-3" style="font-size: 12px; letter-spacing: 0.5px;">
            BUTUH BANTUAN ? HUBUNGI KONTAK TOKO
        </span>
        
        <div class="d-flex align-items-center mb-3">
            <i class="bi bi-whatsapp text-success me-3" style="font-size: 22px;"></i>
            <span class="text-secondary fw-semibold" style="font-size: 13.5px;">082114836068 (Pemilik Toko)</span>
        </div>
        
        <div class="d-flex align-items-center">
            <i class="bi bi-geo-alt-fill text-danger me-3" style="font-size: 22px;"></i>
            <span class="text-secondary fw-semibold" style="font-size: 13.5px;">SRC Toserba Mira, Sukabumi</span>
        </div>
    </div>

    <div class="mt-2">
        <a href="{{ route('transaksi') }}" class="btn btn-coba-lagi w-100 rounded-1 text-center shadow-sm">
            Coba Transaksi Lagi
        </a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>