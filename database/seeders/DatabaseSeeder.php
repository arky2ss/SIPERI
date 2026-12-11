<?php

namespace Database\Seeders;

use App\Models\Mua;
use App\Models\Paket;
use App\Models\Pelanggan;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@siperi.test'],
            [
                'name' => 'Admin SIPERI',
                'password' => 'admin123',
            ],
        );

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
