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

class AdminController extends Controller
{
    public function dashboard(): View
    {
        $totalPesanan = Pesanan::count();
        $perluVerifikasi = Pesanan::with(['pelanggan', 'paket', 'mua'])
            ->whereIn('status', ['menunggu_verifikasi_dp', 'menunggu_verifikasi_pelunasan'])
            ->latest()
            ->get();
        $totalPendapatan = Pesanan::where('status', 'lunas')->sum('total_biaya');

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

    public function konfirmasiPembayaran(int $id): RedirectResponse
    {
        $pesanan = Pesanan::findOrFail($id);

        if ($pesanan->status === 'menunggu_verifikasi_dp') {
            $bentrok = Pesanan::where('mua_id', $pesanan->mua_id)
                ->whereDate('tanggal_acara', $pesanan->tanggal_acara)
                ->where('jam_sesi', $pesanan->jam_sesi)
                ->where('id', '!=', $pesanan->id)
                ->whereIn('status', ['terkonfirmasi', 'layanan_selesai', 'lunas'])
                ->exists();

            if ($bentrok) {
                return back()->withErrors([
                    'konfirmasi' => 'Jadwal MUA pada tanggal dan jam tersebut sudah terkonfirmasi untuk pesanan lain.',
                ]);
            }

            $pesanan->update(['status' => 'terkonfirmasi']);
        } elseif ($pesanan->status === 'menunggu_verifikasi_pelunasan') {
            $pesanan->update(['status' => 'lunas']);
        }

        return back()->with('success', 'Pembayaran berhasil dikonfirmasi!');
    }

    public function tolakPembayaran(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'alasan_penolakan' => 'required|max:500',
        ], [
            'required' => 'Alasan penolakan wajib diisi.',
            'max' => 'Alasan penolakan maksimal :max karakter.',
        ]);

        $pesanan = Pesanan::findOrFail($id);
        $pesanan->update([
            'status' => 'ditolak',
            'alasan_penolakan' => $validated['alasan_penolakan'],
        ]);

        return back()->with('success', 'Pembayaran telah ditolak dengan alasan.');
    }

    public function simpanGaleri(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'foto' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'keterangan' => 'nullable|max:150',
        ], [
            'required' => ':attribute wajib diisi.',
            'image' => ':attribute harus berupa file gambar.',
            'mimes' => ':attribute harus berformat: :values.',
            'max' => ':attribute maksimal :max karakter/KB.',
        ]);

        $pathFoto = $request->file('foto')->store('galeri', 'public');

        Galeri::create([
            'foto' => $pathFoto,
            'keterangan' => $validated['keterangan'] ?? null,
        ]);

        return back()->with('success', 'Foto galeri beranda berhasil ditambahkan!');
    }

    public function hapusGaleri(int $id): RedirectResponse
    {
        $galeri = Galeri::findOrFail($id);

        if ($galeri->foto) {
            Storage::disk('public')->delete($galeri->foto);
        }

        $galeri->delete();

        return back()->with('success', 'Foto galeri berhasil dihapus!');
    }
}
