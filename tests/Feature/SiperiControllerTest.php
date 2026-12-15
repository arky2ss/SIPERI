<?php

namespace Tests\Feature;

use App\Models\Galeri;
use App\Models\LiburMua;
use App\Models\Mua;
use App\Models\Paket;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Models\PortofolioMua;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SiperiControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_semua_halaman_utama_dapat_diakses(): void
    {
        $routes = [
            'beranda',
            'pilih-mua',
            'atur-jadwal',
            'bayar_dp',
            'pesanan_saya',
            'pelunasan',
            'login_pelanggan',
            'register_pelanggan',
            'login_admin',
            'login_mua',
            'admin_dashboard',
            'mua_dashboard',
        ];

        foreach ($routes as $routeName) {
            $this->get(route($routeName))->assertOk();
        }
    }

    public function test_pelanggan_dapat_register_dan_login(): void
    {
        $this->post(route('pelanggan.register.submit'), [
            'name' => 'Rina Melati',
            'email' => 'rina@example.com',
            'phone' => '081234567890',
            'pswd' => 'rahasia123',
        ])->assertRedirect(route('login_pelanggan'));

        $this->assertDatabaseHas('pelanggan', [
            'email' => 'rina@example.com',
            'nama_lengkap' => 'Rina Melati',
        ]);

        $this->post(route('pelanggan.login.submit'), [
            'email' => 'rina@example.com',
            'pswd' => 'rahasia123',
        ])->assertRedirect(route('beranda'));

        $this->assertTrue(session()->has('pelanggan_id'));
    }

    public function test_admin_dapat_kelola_paket_dan_mua(): void
    {
        $this->post(route('paket.simpan'), [
            'nama_paket' => 'Paket 1',
            'deskripsi' => 'Rias Pengantin Standar',
            'detail' => 'Makeup + touch up',
            'harga' => 750000,
            'status' => 'Aktif',
        ])->assertRedirect();

        $paket = Paket::firstOrFail();
        $this->assertSame('Paket 1', $paket->nama_paket);

        $this->post(route('paket.update', $paket->id), [
            'nama_paket' => 'Paket 1 Revisi',
            'deskripsi' => 'Rias Pengantin Standar',
            'harga' => 800000,
            'status' => 'Aktif',
        ])->assertRedirect();

        $this->assertSame(800000, $paket->fresh()->harga);

        $this->post(route('mua.simpan'), [
            'nama_mua' => 'MUA Sarah',
            'email' => 'sarah@example.com',
            'password' => 'rahasia123',
            'spesialisasi' => 'Natural Glam',
            'pengalaman' => '5 Tahun',
            'kontak' => '081299887766',
            'status' => 'Tersedia',
        ])->assertRedirect();

        $this->assertDatabaseHas('mua', ['email' => 'sarah@example.com']);
    }

    public function test_alur_pemesanan_hingga_lunas_dan_libur_mua(): void
    {
        Storage::fake('public');

        $pelanggan = Pelanggan::create([
            'nama_lengkap' => 'Anisa Putri',
            'email' => 'anisa@example.com',
            'no_hp' => '08571234567',
            'password' => 'rahasia123',
        ]);

        $paket = Paket::create([
            'nama_paket' => 'Paket 1',
            'deskripsi' => 'Rias Standar',
            'harga' => 750000,
            'status' => 'Aktif',
        ]);

        $mua = Mua::create([
            'nama_mua' => 'MUA Sarah',
            'email' => 'sarah@example.com',
            'password' => 'rahasia123',
            'spesialisasi' => 'Natural Glam',
            'pengalaman' => '5 Tahun',
            'kontak' => '081299887766',
            'status' => 'Tersedia',
        ]);

        $this->post(route('pesanan.simpan'), [
            'pelanggan_id' => $pelanggan->id,
            'paket_id' => $paket->id,
            'mua_id' => $mua->id,
            'tanggal' => now()->addDays(5)->toDateString(),
            'jam' => '13.00-15.00',
            'lokasi' => 'Jl. Flamboyan No. 12',
            'catatan' => 'Natural peach',
        ])->assertRedirect();

        $pesanan = Pesanan::firstOrFail();
        $this->assertSame('menunggu_dp', $pesanan->status);
        $this->assertSame(225000, $pesanan->nominal_dp);
        $this->assertSame(525000, $pesanan->sisa_pelunasan);

        $this->post(route('pesanan.simpan_dp', $pesanan->id), [
            'bank_pengirim' => 'BCA / Anisa Putri',
            'bukti_dp' => UploadedFile::fake()->image('dp.jpg'),
        ])->assertRedirect(route('pesanan_saya'));

        $this->assertSame('menunggu_verifikasi_dp', $pesanan->fresh()->status);

        $this->post(route('admin.pesanan.konfirmasi', $pesanan->id))->assertRedirect();
        $this->assertSame('terkonfirmasi', $pesanan->fresh()->status);

        $this->post(route('mua.pesanan.selesai', $pesanan->id))->assertRedirect();
        $this->assertSame('layanan_selesai', $pesanan->fresh()->status);

        $this->post(route('pesanan.simpan_pelunasan', $pesanan->id), [
            'bank_pengirim' => 'BCA / Anisa Putri',
            'bukti_pelunasan' => UploadedFile::fake()->image('lunas.jpg'),
        ])->assertRedirect(route('pesanan_saya'));

        $this->assertSame('menunggu_verifikasi_pelunasan', $pesanan->fresh()->status);

        $this->post(route('admin.pesanan.konfirmasi', $pesanan->id))->assertRedirect();
        $this->assertSame('lunas', $pesanan->fresh()->status);

        $this->post(route('mua.libur.simpan'), [
            'mua_id' => $mua->id,
            'tgl_libur' => now()->addDays(10)->toDateString(),
            'alasan' => 'Acara Keluarga',
        ])->assertRedirect();

        $libur = LiburMua::firstOrFail();
        $this->get(route('mua.libur.hapus', $libur->id))->assertRedirect();
        $this->assertDatabaseCount('libur_mua', 0);
    }

    public function test_pilih_paket_beranda_mengarahkan_ke_login_jika_belum_masuk(): void
    {
        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee('href="'.route('login_pelanggan').'"', false)
            ->assertDontSee('href="'.route('pilih-mua').'"', false);

        $this->withSession(['pelanggan_id' => 1])
            ->get(route('beranda'))
            ->assertOk()
            ->assertSee(route('pilih-mua'), false);
    }

    public function test_akun_default_seeder_dapat_login(): void
    {
        $this->seed();

        $this->post(route('admin.login.submit'), [
            'email' => 'admin@siperi.test',
            'pswd' => 'admin123',
        ])->assertRedirect(route('admin_dashboard'));

        $this->post(route('mua.login.submit'), [
            'email' => 'mua@siperi.test',
            'pswd' => 'mua123',
        ])->assertRedirect(route('mua_dashboard'));

        $this->post(route('pelanggan.login.submit'), [
            'email' => 'pelanggan@siperi.test',
            'pswd' => 'pelanggan123',
        ])->assertRedirect(route('beranda'));
    }

    public function test_mua_dapat_menyimpan_hari_libur_menggunakan_session(): void
    {
        $this->seed();
        $mua = Mua::where('email', 'mua@siperi.test')->firstOrFail();

        $this->withSession(['mua_id' => $mua->id])
            ->post(route('mua.libur.simpan'), [
                'tgl_libur' => now()->addDays(5)->toDateString(),
                'alasan' => 'Acara Keluarga',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('libur_mua', [
            'mua_id' => $mua->id,
            'alasan' => 'Acara Keluarga',
        ]);
    }

    public function test_navbar_menampilkan_penanda_pelanggan_yang_login(): void
    {
        $this->seed();

        $this->post(route('pelanggan.login.submit'), [
            'email' => 'pelanggan@siperi.test',
            'pswd' => 'pelanggan123',
        ])->assertRedirect(route('beranda'));

        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee('Pelanggan SIPERI')
            ->assertSee('Pesanan Saya')
            ->assertSee('Keluar');
    }

    public function test_pilihan_paket_dan_mua_tampil_sesuai_di_atur_jadwal(): void
    {
        $this->seed();

        $paketKomplit = Paket::where('nama_paket', 'Paket Komplit')->firstOrFail();
        $muaBella = Mua::where('nama_mua', 'MUA Bella')->firstOrFail();

        $this->withSession(['pelanggan_id' => 1])
            ->get(route('pilih-mua', ['paket_id' => $paketKomplit->id]))
            ->assertOk()
            ->assertSee('MUA Bella')
            ->assertSee('MUA Cindy');

        $this->withSession(['pelanggan_id' => 1])
            ->get(route('atur-jadwal', ['paket_id' => $paketKomplit->id, 'mua_id' => $muaBella->id]))
            ->assertOk()
            ->assertSee('Paket Komplit')
            ->assertSee('MUA Bella')
            ->assertSee('Rp 3.500.000');
    }

    public function test_pelanggan_tidak_dapat_memesan_pada_tanggal_libur_mua(): void
    {
        $this->seed();

        $pelanggan = Pelanggan::firstOrFail();
        $paket = Paket::firstOrFail();
        $mua = Mua::firstOrFail();
        $tanggalLibur = now()->addDays(7)->toDateString();

        LiburMua::create([
            'mua_id' => $mua->id,
            'tanggal_libur' => $tanggalLibur,
            'alasan' => 'Cuti',
        ]);

        $this->withSession(['pelanggan_id' => $pelanggan->id])
            ->post(route('pesanan.simpan'), [
                'paket_id' => $paket->id,
                'mua_id' => $mua->id,
                'tanggal' => $tanggalLibur,
                'jam' => '08.00-10.00',
                'lokasi' => 'Jl. Melati No. 1',
            ])
            ->assertSessionHasErrors('tanggal');
    }

    public function test_tidak_bisa_memesan_di_hari_dan_jam_yang_sama(): void
    {
        $this->seed();

        $pelanggan1 = Pelanggan::firstOrFail();
        $pelanggan2 = Pelanggan::create([
            'nama_lengkap' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'no_hp' => '08123450000',
            'password' => 'rahasia123',
        ]);
        $paket = Paket::firstOrFail();
        $mua = Mua::firstOrFail();
        $tanggal = now()->addDays(8)->toDateString();

        $this->withSession(['pelanggan_id' => $pelanggan1->id])
            ->post(route('pesanan.simpan'), [
                'paket_id' => $paket->id,
                'mua_id' => $mua->id,
                'tanggal' => $tanggal,
                'jam' => '10.00-12.00',
                'lokasi' => 'Jl. Mawar No. 5',
            ])
            ->assertRedirect();

        $this->withSession(['pelanggan_id' => $pelanggan2->id])
            ->post(route('pesanan.simpan'), [
                'paket_id' => $paket->id,
                'mua_id' => $mua->id,
                'tanggal' => $tanggal,
                'jam' => '10.00-12.00',
                'lokasi' => 'Jl. Anggrek No. 9',
            ])
            ->assertSessionHasErrors('jam');

        $this->assertDatabaseCount('pesanan', 1);
    }

    public function test_admin_dapat_menolak_pembayaran_dengan_alasan_dan_tampil_di_pelanggan(): void
    {
        $this->seed();

        $pelanggan = Pelanggan::firstOrFail();
        $paket = Paket::firstOrFail();
        $mua = Mua::firstOrFail();

        $pesanan = Pesanan::create([
            'no_pesanan' => '#ORD-TOLAK-01',
            'pelanggan_id' => $pelanggan->id,
            'paket_id' => $paket->id,
            'mua_id' => $mua->id,
            'tanggal_acara' => now()->addDays(9)->toDateString(),
            'jam_sesi' => '13.00-15.00',
            'lokasi_acara' => 'Jl. Kenanga No. 3',
            'total_biaya' => $paket->harga,
            'nominal_dp' => (int) round($paket->harga * 0.3),
            'sisa_pelunasan' => $paket->harga - (int) round($paket->harga * 0.3),
            'status' => 'menunggu_verifikasi_dp',
        ]);

        $this->post(route('admin.pesanan.tolak', $pesanan->id), [
            'alasan_penolakan' => 'Nominal transfer DP tidak sesuai.',
        ])->assertRedirect();

        $this->assertDatabaseHas('pesanan', [
            'id' => $pesanan->id,
            'status' => 'ditolak',
            'alasan_penolakan' => 'Nominal transfer DP tidak sesuai.',
        ]);

        $this->withSession(['pelanggan_id' => $pelanggan->id])
            ->get(route('pesanan_saya'))
            ->assertOk()
            ->assertSee('Pembayaran Ditolak')
            ->assertSee('Nominal transfer DP tidak sesuai.');
    }

    public function test_mua_dapat_upload_foto_dan_portofolio_serta_tampil_di_pilih_mua(): void
    {
        Storage::fake('public');
        $this->seed();

        $pelanggan = Pelanggan::firstOrFail();
        $paket = Paket::firstOrFail();
        $mua = Mua::where('email', 'mua@siperi.test')->firstOrFail();

        $this->withSession(['mua_id' => $mua->id])
            ->post(route('mua.profil.update'), [
                'foto' => UploadedFile::fake()->image('mua-sarah.jpg'),
                'portofolio' => 'Spesialis pengantin adat & modern, 30+ acara.',
            ])
            ->assertRedirect();

        $mua->refresh();
        $this->assertNotNull($mua->foto);
        Storage::disk('public')->assertExists($mua->foto);

        Pesanan::create([
            'no_pesanan' => '#ORD-HIST-01',
            'pelanggan_id' => $pelanggan->id,
            'paket_id' => $paket->id,
            'mua_id' => $mua->id,
            'tanggal_acara' => now()->subDays(5)->toDateString(),
            'jam_sesi' => '08.00-10.00',
            'lokasi_acara' => 'Jl. Dahlia No. 7',
            'total_biaya' => $paket->harga,
            'nominal_dp' => (int) round($paket->harga * 0.3),
            'sisa_pelunasan' => $paket->harga - (int) round($paket->harga * 0.3),
            'status' => 'lunas',
        ]);

        $this->withSession(['pelanggan_id' => $pelanggan->id])
            ->get(route('pilih-mua', ['paket_id' => $paket->id]))
            ->assertOk()
            ->assertSee($mua->foto)
            ->assertSee('Portofolio')
            ->assertSee('Spesialis pengantin adat &amp; modern, 30+ acara.', false)
            ->assertSee('Riwayat Pekerjaan Selesai (1)');
    }

    public function test_mua_dapat_upload_dan_hapus_foto_hasil_rias_pelanggan_di_portofolio(): void
    {
        Storage::fake('public');
        $this->seed();

        $pelanggan = Pelanggan::firstOrFail();
        $paket = Paket::firstOrFail();
        $mua = Mua::where('email', 'mua@siperi.test')->firstOrFail();

        $this->withSession(['mua_id' => $mua->id])
            ->post(route('mua.portofolio.simpan'), [
                'foto' => UploadedFile::fake()->image('rias-akad.jpg'),
                'keterangan' => 'Rias Akad - Rina',
            ])
            ->assertRedirect();

        $item = PortofolioMua::firstOrFail();
        Storage::disk('public')->assertExists($item->foto);

        $this->withSession(['pelanggan_id' => $pelanggan->id])
            ->get(route('pilih-mua', ['paket_id' => $paket->id]))
            ->assertOk()
            ->assertSee('Rias Akad - Rina')
            ->assertSee($item->foto);

        $this->get(route('mua.portofolio.hapus', $item->id))->assertRedirect();
        $this->assertDatabaseCount('portofolio_mua', 0);
    }

    public function test_admin_dapat_upload_dan_hapus_galeri_beranda(): void
    {
        Storage::fake('public');

        $this->post(route('admin.galeri.simpan'), [
            'foto' => UploadedFile::fake()->image('pengantin.jpg'),
            'keterangan' => 'Rias Pengantin Adat',
        ])->assertRedirect();

        $galeri = Galeri::firstOrFail();
        Storage::disk('public')->assertExists($galeri->foto);

        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee('Selamat Datang di Website SIPERI')
            ->assertSee('Rias Pengantin Adat')
            ->assertSee($galeri->foto);

        $this->get(route('admin.galeri.hapus', $galeri->id))->assertRedirect();
        $this->assertDatabaseCount('galeri', 0);
    }

    public function test_mua_dapat_menghapus_foto_profil(): void
    {
        Storage::fake('public');
        $this->seed();

        $mua = Mua::where('email', 'mua@siperi.test')->firstOrFail();

        $this->withSession(['mua_id' => $mua->id])
            ->post(route('mua.profil.update'), [
                'foto' => UploadedFile::fake()->image('profil.jpg'),
            ])
            ->assertRedirect();

        $fotoPath = $mua->fresh()->foto;
        $this->assertNotNull($fotoPath);
        Storage::disk('public')->assertExists($fotoPath);

        $this->withSession(['mua_id' => $mua->id])
            ->post(route('mua.profil.hapus_foto'))
            ->assertRedirect();

        $this->assertNull($mua->fresh()->foto);
        Storage::disk('public')->assertMissing($fotoPath);
    }
}
