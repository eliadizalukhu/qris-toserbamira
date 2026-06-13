<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SRC Toserba Mira - Halaman Transaksi</title>
    <!-- Menggunakan Bootstrap 5 untuk kemudahan desain kotak-kotak -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .navbar-src { background-color: #d32f2f; color: white; }
        .produk-card { cursor: pointer; transition: 0.2s; border-radius: 8px; }
        .produk-card:hover { transform: scale(1.02); box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .sidebar-keranjang { background-color: white; min-height: 100vh; border-left: 2px solid #dee2e6; }
    </style>
</head>
<body>

<!-- HEADER NAVBAR (Gambar 4.5) -->
<nav class="navbar navbar-src shadow-sm mb-4">
    <div class="container-fluid d-flex justify-content-between">
        <span class="navbar-brand mb-0 h1 text-white"><strong>SRC</strong> Toserba Mira - Halaman Transaksi</span>
        <span class="text-white">
            <div class="d-flex align-items-center gap-3">
            <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-light fw-bold px-3 py-1.5 rounded-3 text-decoration-none d-flex align-items-center gap-1">
                Kembali ke Dashboard
            </a>
        </span>
    </div>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">
        <!-- SEKSI KIRI: DAFTAR PRODUK (Gambar 4.5) -->
        <div class="col-md-8 px-4">
            <h5 class="fw-bold text-secondary mb-1">Pilih Produk</h5>
            <p class="text-muted small mb-3">Klik pada item produk untuk menambahkannya ke nota belanja keranjang</p>
            
            <!-- Input Cari Produk -->
            <div class="mb-4">
                <input type="text" id="cariProduk" class="form-control" placeholder="Cari nama produk...">
            </div>

            <!-- Grid Kotak-Kotak Produk -->
            <div class="row row-cols-1 row-cols-md-3 g-3" id="daftarProduk">
                @foreach($produk as $item)
                <div class="col item-produk" data-nama="{{ strtolower($item->nama_produk) }}">
                    <div class="card h-100 produk-card p-3" onclick="tambahKeKeranjang('{{ $item->id }}', '{{ $item->nama_produk }}', {{ $item->harga }}, {{ $item->stok }})">
                        <div class="card-body p-0">
                            <h6 class="card-title fw-bold text-dark mb-1">{{ $item->nama_produk }}</h6>
                            <p class="card-text text-muted small mb-2">Stok = <span id="stok-id-{{ $item->id }}">{{ $item->stok }}</span></p>
                            <h5 class="text-danger fw-bold mb-0">Rp {{ number_format($item->harga, 0, ',', '.') }}</h5>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- SEKSI KANAN: KERANJANG BELANJA (Gambar 4.5) -->
        <div class="col-md-4 sidebar-keranjang p-4 d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
                    <h5 class="fw-bold text-dark mb-0">🛒 Keranjang Belanja</h5>
                    <!-- ID Transaksi sekarang akan diisi otomatis lewat JavaScript di bawah -->
                    <span class="text-danger fw-bold small" id="tampilkanNoInvoice">ID: Menghitung...</span>
                </div>

                <!-- Wadah List Rincian Belanjaan (Gambar 3.8 & Gambar 4.5) -->
                <form id="formTransaksi" action="{{ route('transaksi.checkout') }}" method="POST">
                    @csrf
                    <div id="kontenKeranjang" style="max-height: 400px; overflow-y: auto;">
                        <p class="text-muted text-center my-5" id="keranjangKosong">Keranjang Kosong. Pilih Produk di sebelah kiri</p>
                    </div>
                </form>
            </div>

            <!-- Bagian Bawah: Total & Tombol Aksi -->
            <div class="border-top pt-3 bg-white">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="fw-bold text-secondary">Total Belanjaan</span>
                    <h4 class="fw-bold text-danger mb-0" id="tampilanTotal">Rp 0</h4>
                </div>
                
                <div class="row g-2">
                    <div class="col-6">
                        <button type="button" class="btn btn-outline-secondary w-100 py-2" onclick="kosongkanKeranjang()">🗑️ Kosongkan</button>
                    </div>
                    <div class="col-6">
                        <button type="button" class="btn btn-danger w-100 py-2 fw-bold" onclick="submitTransaksi()">Proses Bayar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ========================================================== -->
<!-- JAVASCRIPT LOGIKA DI LAYAR (Memproses & Menghitung Total)   -->
<!-- ========================================================== -->
<script>
    // 1. OTOMATISASI ID TRANSAKSI SAAT HALAMAN DIBUKA (Gambar 4.5)
    // Membuat format nota seperti: TRX-20260603-XXXX
    const sekarang = new Date();
    const tanggalFormat = sekarang.getFullYear() + String(sekarang.getMonth() + 1).padStart(2, '0') + String(sekarang.getDate()).padStart(2, '0');
    const acak = Math.floor(1000 + Math.random() * 9000);
    const nomorInvoiceOtomatis = `TRX-${tanggalFormat}-${acak}`;

    // Tampilkan langsung ke layar kanan atas (Gambar 4.5)
    document.getElementById('tampilkanNoInvoice').innerText = 'ID: ' + nomorInvoiceOtomatis;

    // Tampung keranjang belanja
    let keranjang = {};

    // 2. FUNGSI TAMBAH KE KERANJANG
    function tambahKeKeranjang(id, nama, harga, stokMaks) {
        let stokSekarang = parseInt(document.getElementById(`stok-id-${id}`).innerText);
        if (stokSekarang <= 0) {
            alert("Maaf, stok barang habis!");
            return;
        }
        
        document.getElementById(`stok-id-${id}`).innerText = stokSekarang - 1;

        if (keranjang[id]) {
            keranjang[id].jumlah += 1;
            keranjang[id].subtotal = keranjang[id].jumlah * harga;
        } else {
            keranjang[id] = {
                nama: nama,
                harga: harga,
                jumlah: 1,
                subtotal: harga
            };
        }
        perbaruiTampilanKeranjang();
    }

    // 3. FUNGSI RENDERING & FORMAT RUPIAH
    function perbaruiTampilanKeranjang() {
        let wadah = document.getElementById('kontenKeranjang');
        let keranjangKosong = document.getElementById('keranjangKosong');
        let tampilanTotal = document.getElementById('tampilanTotal');
        
        wadah.innerHTML = '';
        let totalSemua = 0;
        let adaIsi = false;

        for (let id in keranjang) {
            adaIsi = true;
            let item = keranjang[id];
            totalSemua += item.subtotal;

            wadah.innerHTML += `
                <div class="card mb-2 shadow-sm p-2 border-0 bg-light">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <strong class="text-dark d-block">${item.nama}</strong>
                            <small class="text-muted">${item.jumlah} x Rp ${item.harga.toLocaleString('id-ID')}</small>
                        </div>
                        <span class="fw-bold text-dark">Rp ${item.subtotal.toLocaleString('id-ID')}</span>
                    </div>
                    <input type="hidden" name="items[${id}][id_produk]" value="${id}">
                    <input type="hidden" name="items[${id}][jumlah_beli]" value="${item.jumlah}">
                </div>
            `;
        }

        // Tambahkan input hidden untuk melempar nomor invoice otomatis ke controller saat submit
        wadah.innerHTML += `<input type="hidden" name="invoice_id" value="${nomorInvoiceOtomatis}">`;

        if (!adaIsi) {
            if (keranjangKosong) wadah.appendChild(keranjangKosong);
            tampilanTotal.innerText = 'Rp 0';
        } else {
            tampilanTotal.innerText = 'Rp ' + totalSemua.toLocaleString('id-ID');
        }
    }

    function kosongkanKeranjang() {
        window.location.reload();
    }
    

    function submitTransaksi() {
        if (Object.keys(keranjang).length === 0) {
            alert("Keranjang masih kosong! Silakan pilih produk terlebih dahulu.");
            return;
        }
        document.getElementById('formTransaksi').submit();
    }
    
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>