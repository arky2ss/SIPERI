<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use App\Models\Paket;
use App\Models\Pelanggan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PelangganController extends Controller
{
    public function beranda(): View
    {
        $pakets = Paket::where('status', 'Aktif')->get();
        $galeris = Galeri::latest()->get();

        return view('pelanggan.beranda', compact('pakets', 'galeris'));
    }

    public function profil(Request $request): View|RedirectResponse
    {
        $pelangganId = $request->session()->get('pelanggan_id');

        if (! $pelangganId) {
            return redirect()->route('login_pelanggan')
                ->withErrors(['email' => 'Silakan masuk sebagai Pelanggan terlebih dahulu.']);
        }

        $pelanggan = Pelanggan::findOrFail($pelangganId);

        return view('pelanggan.profil', compact('pelanggan'));
    }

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
            'email' => ['required', 'email', 'max:100', Rule::unique('pelanggan', 'email')->ignore($pelanggan->id)],
            'no_hp' => 'required|max:20',
        ], [
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute maksimal :max karakter.',
            'email' => 'Format email tidak valid.',
            'unique' => ':attribute sudah terdaftar.',
            'regex' => ':attribute hanya boleh berisi huruf.',
        ]);

        $pelanggan->update($validated);

        $request->session()->put('pelanggan_nama', $pelanggan->nama_lengkap);

        return back()->with('success', 'Profil pelanggan berhasil diperbarui!');
    }
}
