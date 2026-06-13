@extends('app')

@section('content')
<div class="container d-flex justify-content-center my-4">
    <div class="card p-4 shadow-sm border-0 bg-white" style="max-width: 420px; width: 100%; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
        
        <div class="text-center mb-3">
            <h6 class="fw-bold mb-1 text-dark" style="letter-spacing: 0.5px;">SRC Toserba Mira</h6>
            <small class="text-muted d-block">Nota Digital: {{ $trx->no_invoice }}</small>
        </div>

        <div class="p-3 bg-light rounded mb-3" style="border: 1px solid #f0f0f0;">
            <small class="fw-bold text-muted d-block mb-2" style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px;">Rincian Belanja Pelanggan</small>
            
            <div class="mb-2" style="max-height: 150px; overflow-y: auto;">
                @if(isset($list_belanja) && count($list_belanja) > 0)
                    @foreach($list_belanja as $barang)
                    <div class="d-flex justify-content-between align-items-center mb-1" style="font-size: 13px;">
                        <span class="text-secondary">{{ $barang->nama_produk }} (x{{ $barang->jumlah_beli }})</span>
                        <span class="text-dark fw-medium">Rp {{ number_format($barang->subtotal, 0, ',', '.') }}</span>
                    </div>
                    @endforeach
                @else
                    <div class="d-flex justify-content-between align-items-center mb-1" style="font-size: 13px;">
                        <span class="text-secondary">Barang xxxxxx</span>
                        <span class="text-dark fw-medium">Rp 0</span>
                    </div>
                @endif
            </div>

            <hr class="my-2" style="border-top: 1px dashed #dfdfdf;">

            <div class="d-flex justify-content-between align-items-center" style="font-size: 14px;">
                <span class="fw-bold text-secondary">Total tagihan</span>
                <span class="fw-bold text-dark fs-5">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="text-center my-3">
            <p class="text-muted mb-3" style="font-size: 12px; letter-spacing: 0.2px;">Silakan Scan Code QRIS di bawah ini</p>
            
            <div class="p-2 border rounded bg-white d-inline-block shadow-sm mb-2" style="width: 180px; height: 180px;">
                <img src="{{ asset('images/qris toserba mira.jpg') }}" alt="QRIS Toserba Mira" class="img-fluid w-100 h-100">
            </div>

            <div class="d-flex align-items-center justify-content-center text-muted gap-1 mt-2" style="font-size: 11px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-shield-check text-success" viewBox="0 0 16 16">
                    <path d="M5.338 1.59a61 61 0 0 0-2.837.856.48.48 0 0 0-.328.39c-.554 4.157.726 7.19 2.253 9.188a10.7 10.7 0 0 0 2.287 2.233c.346.244.652.244.998 0A10.7 10.7 0 0 0 11.5 12.023c1.526-1.999 2.807-5.031 2.253-9.188a.48.48 0 0 0-.328-.39c-.651-.213-1.75-.56-2.837-.855C9.552 1.29 8.531 1.067 8 1.067c-.53 0-1.552.223-2.662.524zM5.072.56C6.157.265 7.31 0 8 0s1.843.265 2.928.56c1.11.3 2.229.655 2.887.87a1.54 1.54 0 0 1 1.044 1.262c.596 4.477-.787 7.795-2.465 9.99a11.77 11.77 0 0 1-2.517 2.453 1.935 1.935 0 0 1-2.154 0 11.734 11.734 0 0 1-2.517-2.453C1.228 10.013-.154 6.696.442 2.218A1.54 1.54 0 0 1 1.486 1.05c.658-.214 1.778-.569 2.887-.87z"/>
                    <path d="M10.854 5.854a.5.5 0 0 0-.708-.708L7.5 7.793 6.354 6.646a.5.5 0 1 0-.708.708l1.5 1.5a.5.5 0 0 0 .708 0z"/>
                </svg>
                <span>Metode Pembayaran aman dan Otomatis</span>
            </div>
        </div>

        <div class="row g-2 mt-2">
            <div class="col-6">
                <form action="{{ route('konfirmasi', $trx->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-light btn-sm w-100 fw-semibold text-success py-2" style="font-size: 12px; border: 1px solid #e2e8f0; background-color: #f8fafc;">
                        Sukses (Lunas)
                    </button>
                </form>
            </div>
            <div class="col-6">
                <a href="{{ route('transaksi.gagal') }}" class="btn btn-light btn-sm w-100 fw-semibold text-success py-2" style="font-size: 12px; border: 1px solid #e2e8f0; background-color: #f8fafc;">
                    Gagal
                </a>
            </div>
        </div>

    </div>
</div>
@endsection