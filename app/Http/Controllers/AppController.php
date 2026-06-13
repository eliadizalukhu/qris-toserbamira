<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AppController extends Controller
{
    // ====== DASHBOARD ======
    public function dashboard() {
        $grafik = DB::table('transaksis')->where('status_pembayaran', 'Sukses')->orderBy('id', 'desc')->limit(7)->get();
        $labels = [];
        $data_penjualan = [];
        foreach($grafik as $g) {
            $labels[] = date('d M H:i', strtotime($g->created_at));
            $data_penjualan[] = $g->total_harga;
        }
        return view('auth.dashboard', [
            'labels' => array_reverse($labels),
            'data' => array_reverse($data_penjualan)
        ]);
    }

    // ====== KELOLA PRODUK ======
    public function produk() {
        $produk = DB::table('produks')->orderBy('id', 'desc')->get();
        return view('produk', compact('produk'));
    }

    public function storeProduk(Request $request) {
        DB::table('produks')->insert([
            'nama_produk' => $request->nama_produk,
            'harga' => $request->harga,
            'stok' => $request->stok,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        return redirect()->back();
    }

    public function destroyProduk($id) {
        DB::table('produks')->where('id', $id)->delete();
        return redirect()->back();
    }
    // Mengedit data produk berdasarkan ID
    public function edit($id) {
        $produk = \DB::table('produks')->where('id', $id)->first();
        return view('edit', compact('produk'));
    }
    public function update(Request $request, $id){
    $request->validate([
        'nama_produk' => 'required',
        'harga'       => 'required|numeric',
        'stok'        => 'required|numeric',
    ]);

    \DB::table('produks')->where('id', $id)->update([
        'nama_produk' => $request->nama_produk,
        'harga'       => $request->harga,
        'stok'        => $request->stok,
        'updated_at'  => now(),
    ]);

    return redirect('/produk')->with('success', 'Produk berhasil diupdate!');
    }

    // ====== TRANSAKSI & QRIS ======
    public function transaksi() {
        $produk = DB::table('produks')->where('stok', '>', 0)->orderBy('nama_produk', 'asc')->get();
        return view('transaksi', compact('produk'));
    }

    public function checkout(Request $request) {
    // 1. Validasi untuk memastikan keranjang ada isinya
    if (!$request->has('items')) {
        return redirect()->back()->with('error', 'Keranjang masih kosong!');
    }

    $invoice = "INV-" . time(); // Membuat nomor nota otomatis
    $totalBayar = 0;

    // Hitung total bayar murni dari item yang dikirim oleh form transaksi
    foreach ($request->items as $item) {
        $produkData = DB::table('produks')->where('id', $item['id_produk'])->first();
        if ($produkData) {
            $totalBayar += $produkData->harga * $item['jumlah_beli'];
        }
    }

    // Gunakan DB::transaction agar jika salah satu simpanan error, database tidak berantakan
    DB::transaction(function () use ($invoice, $totalBayar, $request) {
        
        // A. SIMPAN KE TABEL TRANSAKSI (Sesuai Class Diagram)
        $idTransaksi = DB::table('transaksis')->insertGetId([
            'no_invoice'        => $invoice, // KUNCI PERBAIKAN: Kita isi field no_invoice dengan data nomor invoice
            'tgl_transaksi'     => now(),
            'total_harga'       => $totalBayar,
            'status_pembayaran' => 'Belum Lunas', // Status awal sebelum scan QRIS
            'qris_payload_url'  => 'https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=' . $invoice, // QR Dinamis sementara
            'created_at'        => now(),
            'updated_at'        => now()
        ]);

        // B. LOOPING UNTUK SIMPAN KE DETAIL TRANSAKSI & POTONG STOK
        foreach ($request->items as $item) {
            $produkData = DB::table('produks')->where('id', $item['id_produk'])->first();
            
            if ($produkData) {
                $subtotal = $produkData->harga * $item['jumlah_beli'];

                // Simpan ke Tabel Detail_Transaksi (Sesuai Class Diagram)
                DB::table('detail_transaksis')->insert([
                    'id_transaksi' => $invoice,
                    'id_produk'    => $item['id_produk'],
                    'jumlah_beli'  => $item['jumlah_beli'],
                    'subtotal'     => $subtotal,
                    'created_at'   => now(),
                    'updated_at'   => now()
                ]);

                // POTONG STOK PRODUK DI DASHBOARD SECARA OTOMATIS
                DB::table('produks')
                    ->where('id', $item['id_produk'])
                    ->decrement('stok', $item['jumlah_beli']);
            }
        }
    });

    // Setelah sukses menyimpan ke DB, lempar pelanggan langsung ke rute pembayaran membawa nomor nota
    return redirect()->route('bayar', ['id_transaksi' => $invoice]);
}

    public function bayar($id) {
        // 1. Ambil data transaksi utama berdasarkan nomor invoice
        $trx = DB::table('transaksis')->where('no_invoice', $id)->first();
        
        if (!$trx) {
            abort(404, "Invoice tidak ditemukan!");
        }

        // 2. KUNCI PERBAIKAN: Menggunakan tanda titik (.) untuk relasi tabel dan kolom
        $list_belanja = DB::table('detail_transaksis')
            ->join('produks', 'detail_transaksis.id_produk', '=', 'produks.id')
            ->where('detail_transaksis.id_transaksi', $id)
            ->select('produks.nama_produk', 'detail_transaksis.jumlah_beli', 'detail_transaksis.subtotal')
            ->get();

        $payload_qris = "00020101021226330014ID.CO.QRIS.WWW02041234512345203001152026112520301155204531153033605802ID5917SRC TOSERBA MIRA6008SUKABUMI61054315262070703A016304A1B2";
        
        // 3. Kembalikan view 'bayar' dengan menyertakan variabel list_belanja
        return view('bayar', compact('trx', 'payload_qris', 'list_belanja'));
    }

    public function konfirmasi($id) {
        DB::table('transaksis')->where('id', $id)->update(['status_pembayaran' => 'Sukses', 'updated_at' => now()]);
        return redirect()->route('struk', $id);
    }

    public function struk($id) {
        // 1. Cari data berdasarkan ID auto-increment ATAU berdasarkan string no_invoice
        $trx = DB::table('transaksis')
            ->where('id', $id)
            ->orWhere('no_invoice', $id)
            ->first();
        
        // JIKA DATA TIDAK DITEMUKAN: Tampilkan halaman 404 agar tidak menghasilkan error "on null"
        if (!$trx) {
            abort(404, "Maaf, transaksi dengan ID atau Invoice: " . $id . " tidak ditemukan di database!");
        }

        // 2. Ambil list detail barang belanjaan yang berelasi
        // Catatan: Jika di tabel detail_transaksis kolom penghubungnya menyimpan string 'INV-xxxx', 
        // maka gunakan $trx->no_invoice. Jika menyimpan angka ID, gunakan $trx->id.
        $list_belanja = DB::table('detail_transaksis')
            ->join('produks', 'detail_transaksis.id_produk', '=', 'produks.id')
            ->where('detail_transaksis.id_transaksi', $trx->id) 
            ->orWhere('detail_transaksis.id_transaksi', $trx->no_invoice)
            ->select('produks.nama_produk', 'detail_transaksis.jumlah_beli', 'detail_transaksis.subtotal')
            ->get();

        // 3. Lempar data ke view struk.blade.php
        return view('struk', compact('trx', 'list_belanja'));
        
    }
    public function transaksiGagal() {
        return view('gagal');
    }
    // ====== LAPORAN PENJUALAN ======
    public function laporan() {
        // 1. Ambil data semua transaksi
        $laporan = DB::table('transaksis')
            ->orderBy('id', 'desc')
            ->get();

        // 2. Ambil detail produk untuk masing-masing transaksi (Disesuaikan dengan fungsi struk)
        foreach ($laporan as $key => $value) {
            $value->detail_produk = DB::table('detail_transaksis')
                ->join('produks', 'detail_transaksis.id_produk', '=', 'produks.id')
                ->where('detail_transaksis.id_transaksi', $value->id)
                ->orWhere('detail_transaksis.id_transaksi', $value->no_invoice)
                ->select('produks.nama_produk', 'detail_transaksis.jumlah_beli as jumlah', 'detail_transaksis.subtotal')
                ->get();
        }

        // 3. Hitung total pendapatan bersih
        $grand_total_pendapatan = DB::table('transaksis')->sum('total_harga');

        // 4. Lempar data ke view laporan.blade.php
        return view('laporan', compact('laporan', 'grand_total_pendapatan'));
    }
    public function beranda() {
        return view('beranda');
    }

    // 2. Proses Pencarian Nomor Invoice oleh Pelanggan
    public function prosesCek(Request $request) 
    {
        // 1. Validasi input nomor invoice dari modal
        $request->validate([
            'no_invoice' => 'required'
        ]);

        $no_invoice = $request->no_invoice;

        // 2. Cari data transaksi utama berdasarkan nomor invoice
        $trx = DB::table('transaksis')->where('no_invoice', $no_invoice)->first();

        // Jika tidak ditemukan, kembalikan dengan pesan error ke modal
        if (!$trx) {
            return redirect()->back()->with('error', 'Nomor Invoice tidak ditemukan. Periksa kembali penulisan Anda!');
        }

        // 3. Ambil rincian barang yang dibeli (sesuai nama kolom jumlah_beli di databasemu)
        $list_belanja = DB::table('detail_transaksis')
            ->join('produks', 'detail_transaksis.id_produk', '=', 'produks.id')
            ->where('detail_transaksis.id_transaksi', $trx->id)
            ->orWhere('detail_transaksis.id_transaksi', $trx->no_invoice)
            ->select('produks.nama_produk', 'detail_transaksis.jumlah_beli', 'detail_transaksis.subtotal')
            ->get();

        // 4. Kembalikan ke halaman beranda dengan membawa data transaksi ($trx) & list belanja
        return view('beranda', compact('trx', 'list_belanja'));

    }

    // 3. Halaman Cetak / Download PDF Struk Belanja
    public function unduhPdf($no_invoice) {
        $trx = DB::table('transaksis')->where('no_invoice', $no_invoice)->first();
        
        $list_belanja = DB::table('detail_transaksis')
            ->join('produks', 'detail_transaksis.id_produk', '=', 'produks.id')
            ->where('detail_transaksis.id_transaksi', $trx->id)
            ->orWhere('detail_transaksis.id_transaksi', $trx->no_invoice)
            ->select('produks.nama_produk', 'detail_transaksis.jumlah_beli', 'detail_transaksis.subtotal')
            ->get();

        return view('pdfcetak', compact('trx', 'list_belanja'));
    }
    public function kontak()
    {
    return view('kontak');
    }
    public function kontakPelanggan()
{
    return view('kontak_pelanggan');
}
}