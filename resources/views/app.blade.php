<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SRC Toserba Mira - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #ffffff;
            color: #000000;
            font-family: Arial, sans-serif;
        }
        .sidebar {
            min-height: 100vh;
            padding: 15px 10px;
            border-right: 1px solid #e0e0e0;
        }
        /* Kotak Judul Toko Utama - Merah SRC */
        .brand-box {
            background-color: #dc3545;
            color: #ffffff;
            font-size: 1.2rem;
            padding: 12px;
            text-align: center;
            font-weight: bold;
            margin-bottom: 25px;
            border-radius: 4px;
            display: inline-block;
            width: 100%;
        }
        .menu-title {
            font-size: 0.85rem;
            color: #999999;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 20px;
            font-weight: bold;
        }
        /* Style Navigasi Menu Samping Berikon */
        .nav-link-custom {
            color: #333333;
            text-decoration: none;
            display: flex;
            align-items: center;
            padding: 12px 15px;
            margin-bottom: 8px;
            font-size: 1rem;
            border-radius: 4px;
            transition: all 0.2s;
        }
        /* Warna Merah Saat Menu Disorot (Hover) */
        .nav-link-custom:hover {
            background-color: #f8d7da;
            color: #721c24;
        }
        /* Highlight Merah Tebal untuk Menu yang Sedang Aktif */
        .nav-link-custom.active {
            background-color: #dc3545;
            color: #ffffff;
            font-weight: bold;
        }
        /* Warna khusus ikon di dalam menu */
        .nav-link-custom i {
            margin-right: 15px;
            width: 20px;
            text-align: center;
            font-size: 1.1rem;
        }
        /* Aturan ikon jika menu sedang aktif jadi putih, jika tidak jadi merah */
        .nav-link-custom.active i {
            color: #ffffff;
        }
        .nav-link-custom:not(.active) i {
            color: #dc3545;
        }
        /* Tombol Keluar / Logout Merah */
        .logout-btn {
            background: none;
            border: none;
            color: #dc3545;
            padding: 12px 15px;
            font-size: 1rem;
            width: 100%;
            text-align: left;
            display: flex;
            align-items: center;
            font-weight: 500;
            border-radius: 4px;
        }
        .logout-btn i {
            margin-right: 15px;
            width: 20px;
            text-align: center;
        }
        .logout-btn:hover {
            background-color: #fff0f0;
        }
    </style>
</head>
<body>

    <div class="container-fluid">
        <div class="row">
            <div class="col-md-3 col-lg-3 sidebar">
                <div class="brand-box">
                    SRC Toserba Mira
                </div>
                
                <div class="menu-title">MENU UTAMA</div>
                
                <div class="nav flex-column">
                    <a href="{{ route('dashboard') }}" class="nav-link-custom {{ Request::routeIs('dashboard') ? 'active' : '' }}">
                        <i class="fa-solid fa-house"></i> Dashboard
                    </a>

                    <a href="{{ route('produk') }}" class="nav-link-custom {{ Request::routeIs('produk') ? 'active' : '' }}">
                        <i class="fa-solid fa-box-open"></i> Kelola Produk
                    </a>
                    
                    <a href="{{ route('transaksi') }}" class="nav-link-custom {{ Request::routeIs('transaksi') ? 'active' : '' }}">
                        <i class="fa-solid fa-cash-register"></i> Transaksi
                    </a>
                    
                    <a href="{{ route('laporan.penjualan') }}" class="nav-link-custom text-muted">
                        <i class="fa-solid fa-chart-line"></i> Laporan Penjualan
                    </a>
                    
                    <a href="{{route('kontak')}}" class="nav-link-custom text-muted">
                        <i class="fa-solid fa-phone"></i> Kontak
                    </a>
                    <a href="{{ route('index') }}" class="nav-link-custom {{ Request::is('user*') ? 'active' : '' }}">
                        <i class="fa-solid fa-users"></i> Kelola Pengguna
                    </a>
                    
                    <form action="{{ route('logout') }}" method="POST" class="mt-3" onsubmit="return confirm('Apakah Anda yakin ingin keluar dari sistem dashboard kasir?');">
                    @csrf
                    <button type="submit" class="logout-btn">
                        <i class="fa-solid fa-right-from-bracket"></i> Keluar (Logout)
                    </button>
                    </form>
                </div>
            </div>

            <div class="col-md-9 col-lg-9 pt-5 ps-5">
                @yield('content')
            </div>
        </div>
    </div>

</body>
</html>