<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan - SRC Toserba Mira</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8fafc; }
        .sidebar { background: white; min-height: 100vh; border-right: 1px solid #e2e8f0; }
        .nav-link { color: #475569; font-weight: 500; padding: 12px 20px; }
        .nav-link.active { background-color: #fbeee0; color: #c2410c; border-radius: 6px; }
        .card-summary { background: linear-gradient(135deg, #0ea5e9, #2563eb); color: white; border: none; }
        /* Style tambahan agar tampilan rincian item di dalam tabel mirip seperti di screenshot */
        .item-badge { background-color: #f8f9fa; border: 1px solid #e9ecef; border-radius: 6px; padding: 6px 12px; margin-bottom: 4px; display: flex; justify-content: space-between; align-items: center; max-width: 350px; }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 sidebar p-3 d-none d-md-block">
            <h6 class="text-uppercase text-muted fw-bold mb-4 small" style="letter-spacing: 1px;">MENU UTAMA</h6>
            <nav class="nav flex-column gap-1">
                <a class="nav-link" href="{{ route('dashboard') }}"><i class="bi bi-house-door me-2"></i> Dashboard</a>
                <a class="nav-link" href="#"><i class="bi bi-box-seam me-2"></i> Kelola Produk</a>
                <a class="nav-link" href="{{ route('transaksi') }}"><i class="bi bi-calculator me-2"></i> Transaksi</a>
                <a class="nav-link active" href="{{ route('laporan.penjualan') }}"><i class="bi bi-graph-up-arrow me-2"></i> Laporan Penjualan</a>
                <a class="nav-link" href="#"><i class="bi bi-telephone me-2"></i> Kontak</a>
                <hr class="text-muted">
                <a class="nav-link text-danger" href="#"><i class="bi bi-box-arrow-left me-2"></i> Keluar (Logout)</a>
            </nav>
        </div>

        <div class="col-md-10 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold text-dark mb-1">Laporan Penjualan Real-time</h4>
                    <p class="text-muted small mb-0">SRC Toserba Mira — Rekapitulasi detail transaksi otomatis</p>
                </div>
                <button onclick="window.print()" class="btn btn-outline-primary btn-sm"><i class="bi bi-printer me-2"></i> Cetak Laporan</button>
            </div>

            <div class="card card-summary p-4 shadow-sm mb-4">
                <span class="small text-white-50 text-uppercase fw-bold" style="letter-spacing: 0.5px;">TOTAL PENDAPATAN BERSIH</span>
                <h2 class="fw-bold mt-1 mb-0">Rp {{ number_format($grand_total_pendapatan, 0, ',', '.') }}</h2>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light text-secondary small fw-bold">
                                <tr>
                                    <th class="ps-4 py-3">NO. INVOICE</th>
                                    <th class="py-3">TANGGAL TRANSAKSI</th>
                                    <th class="py-3">RINCIAN PRODUK & JUMLAH</th>
                                    <th class="py-3">TOTAL BELANJA</th>
                                    <th class="text-center py-3">STATUS</th>
                                </tr>
                            </thead>
                            <tbody class="small">
                                @forelse($laporan as $row)
                                <tr>
                                    <td class="ps-4 fw-bold text-primary">{{ $row->no_invoice }}</td>
                                    
                                    <td class="text-muted">{{ date('d M Y, H:i', strtotime($row->tgl_transaksi)) }} WIB</td>
                                    
                                    <td>
                                        <div class="d-flex flex-column gap-1">
                                            @foreach($row->detail_produk as $item)
                                            <div class="item-badge">
                                                <span class="text-dark">
                                                    <i class="bi bi-check2 text-success me-1"></i> 
                                                    {{ $item->nama_produk }} <span class="text-muted small">x{{ $item->jumlah }}</span>
                                                </span>
                                                <span class="fw-semibold text-secondary ms-3">
                                                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                                </span>
                                            </div>
                                            @endforeach
                                        </div>
                                    </td>
                                    
                                    <td class="fw-bold text-dark">Rp {{ number_format($row->total_harga, 0, ',', '.') }}</td>
                                    
                                    <td class="text-center">
                                        <span class="badge bg-success-subtle text-success border border-success px-3 py-1.5 rounded-1">
                                            Sukses
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center p-5 text-muted">
                                        <i class="bi bi-folder-x d-block mb-2" style="font-size: 40px;"></i>
                                        Belum ada data transaksi penjualan yang tercatat.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>