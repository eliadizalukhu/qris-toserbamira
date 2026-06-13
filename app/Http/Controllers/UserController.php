<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB; // Wajib dipanggil untuk manipulasi dua tabel

class UserController extends Controller
{
    // 1. Menampilkan Tabel Kelola Pengguna di Navigasi (Menggabungkan tabel users & kasir)
    public function index()
    {
        $users = DB::table('users')
            ->leftJoin('kasir', 'users.id', '=', 'kasir.user_id')
            ->select('users.*', 'kasir.no_hp', 'kasir.alamat')
            ->get();

        return view('index', compact('users'));
    }

    // 2. Membuka Halaman Form Tambah Pengguna
    public function create()
    {
        return view('create');
    }

    // 3. Memproses Simpan Data secara Dinamis ke Dua Tabel
    public function store(Request $request)
    {
        // Validasi input form
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'no_hp' => 'nullable|string|max:15',
            'alamat' => 'nullable|string',
        ]);

        // Menggunakan DB Transaction agar penyimpanan data aman dan sinkron
        DB::transaction(function () use ($request) {
            
            // Simpan data utama (untuk login) ke tabel 'users'
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password), // Password otomatis dienkripsi
                'role' => 'kasir', // Otomatis dikunci sebagai role kasir agar admin aman
            ]);

            // Simpan data profil tambahan ke tabel baru 'kasir'
            DB::table('kasir')->insert([
                'user_id' => $user->id, // Mengambil ID dari user yang baru dibuat di atas
                'no_hp' => $request->no_hp,
                'alamat' => $request->alamat,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        // Kembali ke halaman utama Kelola Pengguna dengan notifikasi sukses
        return redirect()->route('index')->with('success', 'Akun Kasir & Profil Baru Berhasil Disimpan!');
    }
}
