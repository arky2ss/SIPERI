<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use App\Models\Paket;
use App\Models\Pelanggan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

// Controller pelanggan: halaman beranda publik dan profil pelanggan yang login.
class PelangganController extends Controller
{
    // Beranda: tampilkan paket yang statusnya Aktif dan galeri foto terbaru.
    public function beranda(): View
    {
        $pakets = Paket::where('status', 'Aktif')->get();
        $galeris = Galeri::latest()->get();

        return view('pelanggan.beranda', compact('pakets', 'galeris'));
    }

    // Menampilkan profil pelanggan yang sedang login.
    public function profil(Request $request): View|RedirectResponse
    {
        // Ambil id pelanggan dari session (diisi saat login).
        $pelangganId = $request->session()->get('pelanggan_id');

        // Belum login: arahkan ke halaman login pelanggan dengan pesan error.
        if (! $pelangganId) {
            return redirect()->route('login_pelanggan')
                ->withErrors(['email' => 'Silakan masuk sebagai Pelanggan terlebih dahulu.']);
        }

        $pelanggan = Pelanggan::findOrFail($pelangganId);

        return view('pelanggan.profil', compact('pelanggan'));
    }

    // Menyimpan perubahan profil pelanggan yang sedang login.
    public function updateProfil(Request $request): RedirectResponse
    {
        $pelangganId = $request->session()->get('pelanggan_id');

        if (! $pelangganId) {
            return redirect()->route('login_pelanggan')
                ->withErrors(['email' => 'Silakan masuk sebagai Pelanggan terlebih dahulu.']);
        }

        $pelanggan = Pelanggan::findOrFail($pelangganId);

        $validated = $request->validate([
            'nama_lengkap' => 'required|max:100|regex:/^[a-zA-Z\s.,-]+$/',
            // Validasi: nama hanya huruf (regex); email harus unik kecuali email milik
            // pelanggan ini sendiri (Rule::unique(...)->ignore(...)); nomor HP wajib.
            'email' => ['required', 'email', 'max:100', Rule::unique('pelanggan', 'email')->ignore($pelanggan->id)],
            'no_hp' => 'required|max:20',
        ], [
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute maksimal :max karakter.',
            'email' => 'Format email tidak valid.',
            'unique' => ':attribute sudah terdaftar.',
            'regex' => ':attribute hanya boleh berisi huruf.',
        ]);

        // Simpan perubahan profil ke database.
        $pelanggan->update($validated);

        // Perbarui nama di session supaya nama di navbar langsung ikut berubah.
        $request->session()->put('pelanggan_nama', $pelanggan->nama_lengkap);

        return back()->with('success', 'Profil pelanggan berhasil diperbarui!');
    }
}
