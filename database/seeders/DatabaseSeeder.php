<?php

namespace Database\Seeders;

use App\Models\Buku;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Users
        $admin = User::firstOrCreate(
            ['email' => 'admin@bacapedia.id'],
            [
                'user_id' => 'ADM-001',
                'nama' => 'Administrator Bacapedia',
                'password' => Hash::make('password123'),
                'role' => 'Admin',
            ]
        );

        $anggota = User::firstOrCreate(
            ['email' => 'anggota@bacapedia.id'],
            [
                'user_id' => 'ANG-001',
                'nama' => 'Budi Santoso',
                'password' => Hash::make('password123'),
                'role' => 'Anggota',
            ]
        );

        // 2. Seed 5 Kategori
        $kategoriProg = Kategori::firstOrCreate(['nama_kategori' => 'Pemrograman']);
        $kategoriFiksi = Kategori::firstOrCreate(['nama_kategori' => 'Fiksi & Sastra']);
        $kategoriSains = Kategori::firstOrCreate(['nama_kategori' => 'Sains & Teknologi']);
        $kategoriBisnis = Kategori::firstOrCreate(['nama_kategori' => 'Bisnis & Manajemen']);
        $kategoriSejarah = Kategori::firstOrCreate(['nama_kategori' => 'Sejarah & Kebudayaan']);

        // 3. Seed 5 Buku
        Buku::firstOrCreate(
            ['buku_id' => 'BK-001'],
            [
                'judul' => 'Belajar Backend Laravel 10',
                'penulis' => 'Taylor Otwell',
                'penerbit' => 'Bacapedia Press',
                'kategori_id' => $kategoriProg->id,
                'stok' => 5,
                'tahun_terbit' => 2023,
            ]
        );

        Buku::firstOrCreate(
            ['buku_id' => 'BK-002'],
            [
                'judul' => 'Laskar Pelangi',
                'penulis' => 'Andrea Hirata',
                'penerbit' => 'Bentang Pustaka',
                'kategori_id' => $kategoriFiksi->id,
                'stok' => 3,
                'tahun_terbit' => 2005,
            ]
        );

        Buku::firstOrCreate(
            ['buku_id' => 'BK-003'],
            [
                'judul' => 'Pengantar Kecerdasan Buatan',
                'penulis' => 'Prof. Dr. Alan Turing',
                'penerbit' => 'Informatika',
                'kategori_id' => $kategoriSains->id,
                'stok' => 4,
                'tahun_terbit' => 2022,
            ]
        );

        Buku::firstOrCreate(
            ['buku_id' => 'BK-004'],
            [
                'judul' => 'Strategi Bisnis & Digital Marketing',
                'penulis' => 'Philip Kotler',
                'penerbit' => 'Gramedia Utama',
                'kategori_id' => $kategoriBisnis->id,
                'stok' => 6,
                'tahun_terbit' => 2024,
            ]
        );

        Buku::firstOrCreate(
            ['buku_id' => 'BK-005'],
            [
                'judul' => 'Sejarah Nusantara & Peradaban Dunia',
                'penulis' => 'Prof. Slamet Muljana',
                'penerbit' => 'Balai Pustaka',
                'kategori_id' => $kategoriSejarah->id,
                'stok' => 2,
                'tahun_terbit' => 2021,
            ]
        );
    }
}
