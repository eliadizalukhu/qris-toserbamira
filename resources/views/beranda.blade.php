<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - SRC Toserba Mira</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 text-gray-800 font-sans min-h-screen flex flex-col justify-between">

    <nav class="bg-white border-b border-gray-200 fixed top-0 left-0 right-0 z-50 shadow-sm">
        <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">
            <div class="flex items-center space-x-2">
                <span class="bg-red-600 text-white font-black px-3 py-1 rounded-md text-sm tracking-wider shadow-sm">SRC</span>
                <span class="font-bold text-gray-800 text-base tracking-tight">Toserba Mira</span>
            </div>

            <div class="flex items-center space-x-2 sm:space-x-4">
                <a href="#tentang" class="text-xs sm:text-sm font-medium text-gray-600 hover:text-red-600 px-3 py-2 rounded-lg hover:bg-gray-50 transition-all">
                    Tentang Kami
                </a>
                <a href="#layaran" class="text-xs sm:text-sm font-medium text-gray-600 hover:text-red-600 px-3 py-2 rounded-lg hover:bg-gray-50 transition-all">
                    Layanan
                </a>
                <a href="{{ route('kontak.pelanggan') }}" class="text-xs sm:text-sm font-medium text-gray-600 hover:text-red-600 px-3 py-2 rounded-lg hover:bg-gray-50 transition-all">
                    Kontak
                </a>
                
                <button onclick="toggleModalCek()" class="text-xs sm:text-sm font-semibold text-white bg-red-600 hover:bg-red-700 px-3 py-2 rounded-xl shadow-sm transition-all flex items-center space-x-1">
                    <i class="fa-solid fa-magnifying-glass text-[10px]"></i>
                    <span>Cek Transaksi</span>
                </button>
                <a href="{{ route('login') }}" class="text-xs sm:text-sm font-bold bg-gray-900 hover:bg-gray-800 text-white px-4 py-2 rounded-xl shadow-sm transition-all">
                    Login
                </a>
                
            </div>
        </div>
    </nav>

    <main class="flex-grow pt-16">
        
        @if(session('error') || isset($trx))
            <script>
                window.onload = function() {
                    toggleModalCek();
                }
            </script>
        @endif

        <section class="max-w-4xl mx-auto px-6 py-16 text-center space-y-6 animate-fade-in">
            <h1 class="text-2xl sm:text-4xl font-black text-gray-900 tracking-tight leading-snug">
                Belanja Nyaman, Pembayaran Aman
            </h1>
            <p class="text-sm sm:text-base text-gray-400 max-w-2xl mx-auto leading-relaxed">
                SRC Toserba Mira hadir memenuhi kebutuhan harian Anda dengan kualitas pelayanan prima dan dukungan transaksi digital QRIS yang instan dan transparan.
            </p>
            <div class="pt-2 flex justify-center space-x-4">
                <a href="#layaran" class="inline-flex items-center justify-center px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs sm:text-sm font-bold rounded-xl transition-all">
                    <span>Lihat Layanan</span>
                    <i class="fa-solid fa-arrow-down ms-2 text-xs"></i>
                </a>
                <button onclick="toggleModalCek()" class="inline-flex items-center justify-center px-6 py-3 bg-red-600 hover:bg-red-700 text-white text-xs sm:text-sm font-bold rounded-xl shadow-lg shadow-red-100 transition-all transform hover:-translate-y-0.5">
                    <i class="fa-solid fa-qrcode me-2"></i>
                    <span>Masukkan No. Invoice</span>
                </button>
            </div>
        </section>

        <section class="bg-white border-y border-gray-100 py-16 px-6 shadow-sm" id="tentang">
            <div class="max-w-5xl mx-auto text-center space-y-3 mb-12">
                <h2 class="text-xl sm:text-2xl font-extrabold text-gray-900 tracking-tight">
                    Mengapa Harus Belanja di SRC Toserba Mira?
                </h2>
                <p class="text-xs sm:text-sm text-gray-500 max-w-xl mx-auto">
                    Kemudahan dan kenyamanan Anda adalah prioritas utama operasional retail kami.
                </p>
            </div>

            <div class="max-w-5xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8" id="layaran">
                
                <div class="bg-gray-50 border border-gray-200/60 rounded-2xl p-6 text-center space-y-4 hover:shadow-md transition-all">
                    <div class="w-12 h-12 bg-red-50 text-red-600 rounded-xl flex items-center justify-center mx-auto text-xl shadow-sm">
                        <i class="fa-solid fa-qrcode"></i>
                    </div>
                    <div class="space-y-1">
                        <h3 class="font-bold text-gray-800 text-sm">QRIS Dinamis Otomatis</h3>
                        <p class="text-xs text-gray-400 leading-relaxed">
                            Sistem secara otomatis memunculkan kode QR dinamis pada layar sesuai dengan jumlah nominal belanja Anda tanpa input manual.
                        </p>
                    </div>
                </div>

                <div class="bg-gray-50 border border-gray-200/60 rounded-2xl p-6 text-center space-y-4 hover:shadow-md transition-all">
                    <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-xl flex items-center justify-center mx-auto text-xl shadow-sm">
                        <i class="fa-solid fa-desktop"></i>
                    </div>
                    <div class="space-y-1">
                        <h3 class="font-bold text-gray-800 text-sm">Monitor Rincian Pelanggan</h3>
                        <p class="text-xs text-gray-400 leading-relaxed">
                            Pelanggan dapat melihat rincian nama barang, kuantitas, serta total harga belanja secara transparan melalui antarmuka layar khusus.
                        </p>
                    </div>
                </div>

                <div class="bg-gray-50 border border-gray-200/60 rounded-2xl p-6 text-center space-y-4 hover:shadow-md transition-all">
                    <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center mx-auto text-xl shadow-sm">
                        <i class="fa-solid fa-file-pdf"></i>
                    </div>
                    <div class="space-y-1">
                        <h3 class="font-bold text-gray-800 text-sm">Unduh Struk Mandiri</h3>
                        <p class="text-xs text-gray-400 leading-relaxed">
                            Setelah pembayaran terverifikasi sukses, Anda dapat langsung memindai dan mengunduh struk bukti transaksi digital format PDF ke ponsel pribadi.
                        </p>
                    </div>
                </div>

            </div>
        </section>
    </main>

    <div id="modalCek" class="fixed inset-0 z-50 hidden overflow-y-auto bg-gray-900/65 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-gray-100 space-y-5 animate-fade-in">
            
            <div class="flex justify-between items-center border-b border-gray-100 pb-3">
                <div class="flex items-center space-x-2 text-red-600">
                    <i class="fa-solid fa-receipt text-lg"></i>
                    <h3 class="text-base font-extrabold text-gray-900 tracking-tight">Pencarian Struk Belanja</h3>
                </div>
                <button onclick="toggleModalCek()" class="text-gray-400 hover:text-gray-600 p-1 bg-gray-50 rounded-lg">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>

            <form action="{{ route('pelanggan.proses') }}" method="POST" class="space-y-3">
                @csrf
                <label class="text-xs font-bold text-gray-500 uppercase tracking-wider block">Masukkan Kode/Nomor Invoice</label>
                <div class="flex space-x-2">
                    <input type="text" name="no_invoice" placeholder="Contoh: INV-1781082441" value="{{ request('no_invoice') }}" required
                           class="flex-grow px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-600 transition-all">
                    <button type="submit" class="bg-gray-900 hover:bg-gray-800 text-white font-bold text-xs px-5 rounded-xl transition-all shadow-sm">
                        Cari Nota
                    </button>
                </div>
            </form>

            @if(session('error'))
                <div class="bg-red-50 border border-red-100 text-red-600 text-xs p-3 rounded-xl flex items-center space-x-2">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if(isset($trx))
                <div class="bg-gray-50 border border-gray-200/60 rounded-2xl p-4 space-y-4 text-xs">
                    <div class="border-b border-gray-200/60 pb-2 space-y-1.5">
                        <div class="flex justify-between">
                            <span class="text-gray-400 font-medium">No. Invoice:</span>
                            <span class="font-bold text-gray-800">{{ $trx->no_invoice }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-400 font-medium">Tanggal:</span>
                            <span class="text-gray-700 font-medium">{{ $trx->tgl_transaksi }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-400 font-medium">Status Bayar:</span>
                            <span class="bg-emerald-100 text-emerald-700 font-bold px-2.5 py-0.5 rounded-full text-[10px]">
                                <i class="fa-solid fa-circle-check me-1"></i>{{ $trx->status_pembayaran }}
                            </span>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <span class="text-gray-500 font-bold uppercase tracking-wider text-[10px] block">Rincian Belanjaan</span>
                        <div class="max-h-32 overflow-y-auto space-y-1.5 pr-1">
                            @foreach($list_belanja as $item)
                                <div class="flex justify-between text-gray-700 bg-white p-2 rounded-lg border border-gray-100 shadow-2xs">
                                    <span>{{ $item->nama_produk }} <strong class="text-gray-400">x{{ $item->jumlah_beli }}</strong></span>
                                    <span class="font-semibold text-gray-800">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="border-t border-gray-200/60 pt-3 flex justify-between items-center">
                        <div>
                            <span class="text-[10px] text-gray-400 block font-medium">Total Pembayaran</span>
                            <span class="text-sm font-black text-red-600">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</span>
                        </div>
                        <a href="{{ route('pelanggan.pdf', $trx->no_invoice) }}" target="_blank"
                           class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-4 py-2.5 rounded-xl transition-all shadow-md shadow-emerald-50 inline-flex items-center space-x-1.5">
                            <i class="fa-solid fa-file-pdf"></i>
                            <span>Cetak PDF</span>
                        </a>
                    </div>
                </div>
            @endif

        </div>
    </div>

    <footer class="bg-gray-900 text-gray-400 text-xs py-6 border-t border-gray-800 text-center">
        <p>© {{ date('Y') }} SRC Toserba Mira. Sistem Informasi Pembayaran QRIS Terintegrasi.</p>
        <p class="text-gray-600 mt-1">Dikembangkan Menggunakan Metode Prototype — Universitas Nusa Putra.</p>
    </footer>

    <script>
        function toggleModalCek() {
            const modal = document.getElementById('modalCek');
            if (modal.classList.contains('hidden')) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            } else {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        }
    </script>

</body>
</html>