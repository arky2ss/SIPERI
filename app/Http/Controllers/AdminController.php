<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use App\Models\Mua;
use App\Models\Paket;
use App\Models\Pesanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

// Controller khusus admin: dashboard ringkasan, verifikasi pembayaran
// (konfirmasi/tolak), dan kelola galeri foto beranda.
class AdminController extends Controller
{
    // Menampilkan dashboard admin beserta semua data yang dibutuhkan view-nya.
    public function dashboard(): View
    {
        // Hitung total semua pesanan untuk kartu ringkasan.
        $totalPesanan = Pesanan::count();
        // Pesanan yang menunggu verifikasi admin: bukti DP atau bukti pelunasan baru diunggah.
        // with([...]) mengambil sekalian data relasi pelanggan, paket, dan MUA (eager loading),
        // latest() mengurutkan dari yang terbaru.
        $perluVerifikasi = Pesanan::with(['pelanggan', 'paket', 'mua'])
            ->whereIn('status', ['menunggu_verifikasi_dp', 'menunggu_verifikasi_pelunasan'])
            ->latest()
            ->get();
        // Total pendapatan = jumlah total_biaya dari pesanan yang sudah lunas.
        $totalPendapatan = Pesanan::where('status', 'lunas')->sum('total_biaya');

        // Data pendukung tab dashboard: semua paket, semua MUA, galeri terbaru,
        // dan laporan pesanan lunas. compact(...) mengirim variabel-variabel ini ke view.
        $pakets = Paket::all();
        $muas = Mua::all();
        $galeris = Galeri::latest()->get();
        $laporans = Pesanan::with(['pelanggan', 'paket'])
            ->where('status', 'lunas')
            ->latest()
            ->get();

        return view('admin.dashboard', compact(
            'totalPesanan',
            'perluVerifikasi',
            'totalPendapatan',
            'pakets',
            'muas',
            'galeris',
            'laporans',
        ));
    }

    // Admin mengonfirmasi pembayaran pesanan {id}: bisa konfirmasi DP atau pelunasan,
    // tergantung status pesanan saat ini.
    public function konfirmasiPembayaran(int $id): RedirectResponse
    {
        // findOrFail: cari pesanan berdasarkan id; bila tidak ditemukan, otomatis error 404.
        $pesanan = Pesanan::findOrFail($id);

        // Cabang 1: yang diverifikasi adalah DP, jadi status akan menjadi terkonfirmasi.
        if ($pesanan->status === 'menunggu_verifikasi_dp') {
            // Cek bentrok: adakah pesanan LAIN untuk MUA yang sama, tanggal dan jam sesi yang sama,
            // yang sudah terkonfirmasi/layanan_selesai/lunas? exists() menghasilkan true/false.
            $bentrok = Pesanan::where('mua_id', $pesanan->mua_id)
                ->whereDate('tanggal_acara', $pesanan->tanggal_acara)
                ->where('jam_sesi', $pesanan->jam_sesi)
                ->where('id', '!=', $pesanan->id)
                ->whereIn('status', ['terkonfirmasi', 'layanan_selesai', 'lunas'])
                ->exists();

            // Bila bentrok, konfirmasi dibatalkan dan admin diberi pesan error.
            if ($bentrok) {
                return back()->withErrors([
                    'konfirmasi' => 'Jadwal MUA pada tanggal dan jam tersebut sudah terkonfirmasi untuk pesanan lain.',
                ]);
            }

            // DP sah dan jadwal aman: status berubah menjadi terkonfirmasi.
            $pesanan->update(['status' => 'terkonfirmasi']);
        // Cabang 2: yang diverifikasi adalah pelunasan, status langsung menjadi lunas.
        } elseif ($pesanan->status === 'menunggu_verifikasi_pelunasan') {
            $pesanan->update(['status' => 'lunas']);
        }

        // back() kembali ke halaman sebelumnya, with('success', ...) mengirim pesan kilat (flash).
        return back()->with('success', 'Pembayaran berhasil dikonfirmasi!');
    }

    // Admin menolak pembayaran: wajib menulis alasan penolakan.
    public function tolakPembayaran(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            // Validasi: alasan wajib diisi, maksimal 500 karakter. Array kedua adalah
            // pesan error Bahasa Indonesia; :max diganti otomatis dengan angka batasnya.
            'alasan_penolakan' => 'required|max:500',
        ], [
            'required' => 'Alasan penolakan wajib diisi.',
            'max' => 'Alasan penolakan maksimal :max karakter.',
        ]);

        $pesanan = Pesanan::findOrFail($id);
        $pesanan->update([
            // Status menjadi ditolak dan alasannya disimpan agar bisa dibaca pelanggan.
            'status' => 'ditolak',
            'alasan_penolakan' => $validated['alasan_penolakan'],
        ]);

        return back()->with('success', 'Pembayaran telah ditolak dengan alasan.');
    }

    // Admin menambah foto galeri beranda.
    public function simpanGaleri(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            // Validasi: foto wajib berupa gambar jpeg/png/jpg maksimal 2048 KB (2 MB),
            // keterangan boleh kosong (nullable) maksimal 150 karakter.
            'foto' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'keterangan' => 'nullable|max:150',
        ], [
            'required' => ':attribute wajib diisi.',
            'image' => ':attribute harus berupa file gambar.',
            'mimes' => ':attribute harus berformat: :values.',
            'max' => ':attribute maksimal :max karakter/KB.',
        ]);

        // store() menyimpan file ke folder galeri di disk public dan mengembalikan path-nya;
        // path itulah yang disimpan ke database.
        $pathFoto = $request->file('foto')->store('galeri', 'public');

        Galeri::create([
            'foto' => $pathFoto,
            'keterangan' => $validated['keterangan'] ?? null,
        ]);

        return back()->with('success', 'Foto galeri beranda berhasil ditambahkan!');
    }

    // Admin menghapus foto galeri: file fisiknya dihapus dulu, baru datanya.
    public function hapusGaleri(int $id): RedirectResponse
    {
        $galeri = Galeri::findOrFail($id);

        if ($galeri->foto) {
            // Hapus file gambar dari storage agar tidak menumpuk file yatim.
            Storage::disk('public')->delete($galeri->foto);
        }

        $galeri->delete();

        return back()->with('success', 'Foto galeri berhasil dihapus!');
    }
}
