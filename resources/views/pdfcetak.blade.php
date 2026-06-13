<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk_{{ $trx->no_invoice }}</title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; width: 290px; font-size: 12px; margin: 0 auto; padding: 10px; color: #000; }
        .text-center { text-align: center; }
        .border-dashed { border-top: 1px dashed #000; margin: 8px 0; }
        .flex-space { display: flex; justify-content: space-between; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>

    <div class="text-center no-print" style="margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 6px 15px; background: #be123c; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold;">
            Simpan ke PDF / Cetak
        </button>
    </div>

    <div class="text-center">
        <h3>SRC TOSERBA MIRA</h3>
        <p>Sukabumi, Jawa Barat</p>
        <p>Nota: {{ $trx->no_invoice }}</p>
        <p>{{ $trx->tgl_transaksi }}</p>
    </div>

    <div class="border-dashed"></div>

    <strong>ITEMS:</strong>
    @foreach($list_belanja as $item)
    <div class="flex-space" style="margin: 4px 0;">
        <span>{{ $item->nama_produk }} (x{{ $item->jumlah_beli }})</span>
        <span>{{ number_format($item->subtotal, 0, ',', '.') }}</span>
    </div>
    @endforeach

    <div class="border-dashed"></div>

    <div class="flex-space" style="font-weight: bold; font-size: 13px;">
        <span>TOTAL</span>
        <span>Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</span>
    </div>
    <div class="flex-space" style="margin-top: 4px;">
        <span>STATUS</span>
        <span>👉 {{ $trx->status_pembayaran }} 👈</span>
    </div>

    <div class="border-dashed"></div>
    <p class="text-center" style="font-size: 10px; margin-top: 15px;">Terima Kasih Telah Berbelanja!<br>SRC Toserba Mira</p>

    <script>
        // Otomatis memunculkan pilihan "Save as PDF" saat halaman ini dibuka
        window.onload = function() { window.print(); }
    </script>
</body>
</html>