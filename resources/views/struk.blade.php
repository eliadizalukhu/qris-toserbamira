<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk_Digital_{{ $trx->no_invoice }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        body {
            background-color: #f8fafc;
        }
        .box { 
            max-width: 420px; 
            margin: 40px auto; 
            background: #ffffff; 
            padding: 30px 25px; 
            border-radius: 12px;
        } 
        .btn-unduh {
            background-color: #dbdbdb;
            color: #212529;
            font-weight: 600;
            border: none;
            padding: 12px;
            transition: all 0.2s ease;
        }
        .btn-unduh:hover {
            background-color: #c6c6c6;
            color: #000000;
        }
        .line-dashed {
            border-top: 1px dashed #dfdfdf;
            margin: 15px 0;
        }
        /* Pengaturan khusus saat dicetak / disimpan jadi PDF */
        @media print { 
            body {
                background-color: #ffffff;
            }
            .no-print { 
                display: none !important; 
            } 
            .box {
                box-shadow: none !important;
                border: none !important;
                margin: 0 auto;
                padding: 0;
                max-width: 100%;
            }
        }
    </style>
</head>
<body>

<div class="card box shadow-sm border border-light-subtle">
    <div class="text-center mb-3">
        <h5 class="fw-bold text-dark mb-1" style="letter-spacing: 0.3px;">SRC Toserba Mira</h5>
        <p class="text-muted small mb-0">Nota Digital : <span class="font-monospace text-secondary">{{ $trx->no_invoice }}</span></p>
        <small class="text-muted" style="font-size: 11px;">Waktu: {{ date('d M Y H:i', strtotime($trx->created_at ?? now())) }}</small>
    </div>

    <div class="text-center my-3">
        <div class="d-inline-flex align-items-center justify-content-center bg-light text-dark rounded-4 p-2 border border-2 border-dark mb-2" style="width: 65px; height: 65px;">
            <i class="bi bi-check-lg" style="font-size: 32px; -webkit-text-stroke: 1.5px;"></i>
        </div>
        <h6 class="fw-bold text-dark mb-1">Pembayaran Berhasil</h6>
        <span class="badge bg-dark text-white font-monospace" style="font-size: 10px; letter-spacing: 0.5px;">METODE: QRIS</span>
    </div>

    <div class="line-dashed"></div>

    <div class="mb-3">
        <small class="fw-bold text-secondary d-block mb-2" style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px;">Rincian Produk</small>
        
        @foreach($list_belanja as $barang)
        <div class="d-flex justify-content-between align-items-start mb-2" style="font-size: 13px;">
            <div style="max-width: 70%;">
                <span class="text-dark d-block fw-medium">{{ $barang->nama_produk }}</span>
                <small class="text-muted">Jumlah: {{ $barang->jumlah_beli }}x</small>
            </div>
            <span class="text-dark fw-semibold">Rp {{ number_format($barang->subtotal, 0, ',', '.') }}</span>
        </div>
        @endforeach
    </div>

    <div class="line-dashed"></div>

    <div class="d-flex justify-content-between align-items-center my-2">
        <span class="fw-bold text-secondary" style="font-size: 13px;">TOTAL BELANJA</span>
        <span class="fw-bold text-success fs-5">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</span>
    </div>

    <div class="line-dashed"></div>

    <div class="text-center px-2 mb-4">
        <p class="text-muted small mb-0" style="line-height: 1.5; font-size: 12px;">
            Terima kasih telah berbelanja di SRC Toserba Mira. Transaksi Anda telah tercatat sah dalam sistem.
        </p>
    </div>

    <div class="row g-2 no-print mt-2">
        <div class="col-12">
            <button onclick="window.print()" class="btn btn-unduh btn-sm w-100 rounded-3 text-center shadow-sm">
                <i class="bi bi-file-earmark-pdf me-1"></i> Unduh & Simpan Struk Digital (PDF)
            </button>
        </div>
        <div class="col-12 mt-2 text-center">
            <a href="{{ route('transaksi') }}" class="btn btn-link btn-sm text-secondary text-decoration-none w-100 py-1" style="font-size: 13px;">
                <i class="bi bi-arrow-left-short"></i> Kembali ke Menu Transaksi
            </a>
        </div>
    </div>
</div>

</body>
</html>