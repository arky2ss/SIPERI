<?php

namespace Database\Seeders;

use App\Models\Mua;
use App\Models\Paket;
use App\Models\Pelanggan;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

// DatabaseSeeder mengisi data awal (data contoh/siap pakai) ke database:
// satu akun Admin, tiga paket rias, tiga akun MUA, dan satu akun Pelanggan
// contoh. Jalankan dengan perintah: php artisan db:seed (setelah migrate).
// Untuk mengulang dari nol: php artisan migrate:fresh --seed menghapus semua
// tabel, membuat ulang, lalu menjalankan seeder ini.
// Semua data dibuat dengan updateOrCreate: Laravel mencari baris berdasarkan
// kunci di array pertama (email atau nama_paket); kalau sudah ada datanya
// diperbarui, kalau belum ada dibuat baru. Jadi seeder ini aman dijalankan
// berkali-kali tanpa membuat data dobel.
class DatabaseSeeder extends Seeder
{
    // WithoutModelEvents: event model (misalnya observer) tidak dipicu selama
    // seeding, supaya pengisian data awal berjalan apa adanya.
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    // run() adalah method yang dijalankan php artisan db:seed. Urutan isinya:
    // Admin dulu, lalu paket, MUA, dan terakhir pelanggan contoh.
    public function run(): void
    {
        // Akun Admin disimpan di tabel users (model User). Password yang
        // ditulis teks biasa di sini otomatis di-hash oleh cast 'hashed'
        // pada model User sebelum masuk database.
        User::updateOrCreate(
            ['email' => 'admin@siperi.test'],
            [
                'name' => 'Admin SIPERI',
                'password' => 'admin123',
            ],
        );

        // Tiga paket contoh dengan harga bertingkat, semuanya berstatus
        // 'Aktif' sehingga langsung bisa dipilih pelanggan. Kolom is_favorit
        // tidak diisi di sini, jadi memakai default false dari migration.
        Paket::updateOrCreate(
            ['nama_paket' => 'Paket 1'],
            [
                'deskripsi' => 'Rias Pengantin Standar',
                'detail' => 'Termasuk makeup oleh MUA pilihan, touch up saat acara, dan konsultasi gaya rias.',
                'harga' => 750000,
                'status' => 'Aktif',
            ],
        );

        Paket::updateOrCreate(
            ['nama_paket' => 'Paket 2'],
            [
                'deskripsi' => 'Rias & Tata Rambut / Hijab',
                'detail' => 'Makeup lengkap oleh MUA pilihan, penataan rambut/hijab stylist, dan sewa aksesoris.',
                'harga' => 1500000,
                'status' => 'Aktif',
            ],
        );

        Paket::updateOrCreate(
            ['nama_paket' => 'Paket Komplit'],
            [
                'deskripsi' => 'Semua Kebutuhan Resepsi',
                'detail' => 'Rias lengkap pengantin & orang tua, gaun pengantin, tata rias hijab/hairdo, serta dekorasi panggung.',
                'harga' => 3500000,
                'status' => 'Aktif',
            ],
        );

        // Tiga akun MUA contoh dengan spesialisasi berbeda, semuanya
        // berstatus 'Tersedia'. Password-nya di-hash otomatis oleh cast
        // 'hashed' pada model Mua.
        Mua::updateOrCreate(
            ['email' => 'mua@siperi.test'],
            [
                'nama_mua' => 'MUA Sarah',
                'password' => 'mua123',
                'spesialisasi' => 'Natural Glam & Hijab Bride',
                'pengalaman' => '5 Tahun',
                'kontak' => '081234567890',
                'status' => 'Tersedia',
            ],
        );

        Mua::updateOrCreate(
            ['email' => 'bella@siperi.test'],
            [
                'nama_mua' => 'MUA Bella',
                'password' => 'mua123',
                'spesialisasi' => 'Adat Jawa, Sunda & Tradisional',
                'pengalaman' => '7 Tahun',
                'kontak' => '081234567892',
                'status' => 'Tersedia',
            ],
        );

        Mua::updateOrCreate(
            ['email' => 'cindy@siperi.test'],
            [
                'nama_mua' => 'MUA Cindy',
                'password' => 'mua123',
                'spesialisasi' => 'Modern Western & Soft Glow',
                'pengalaman' => '4 Tahun',
                'kontak' => '081234567893',
                'status' => 'Tersedia',
            ],
        );

        // Satu akun pelanggan contoh untuk mencoba login dan membuat pesanan;
        // password-nya di-hash otomatis oleh cast 'hashed' model Pelanggan.
        Pelanggan::updateOrCreate(
            ['email' => 'pelanggan@siperi.test'],
            [
                'nama_lengkap' => 'Pelanggan SIPERI',
                'no_hp' => '081234567891',
                'password' => 'pelanggan123',
            ],
        );
    }
}
