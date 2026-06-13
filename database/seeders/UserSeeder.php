<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            'name' => 'Pemilik SRC Toserba Mira',
            'email' => 'admin@gmail.com', // Digunakan untuk login alternatif di Laravel
            'password' => Hash::make('admin123'),
        ]);
    }
}
