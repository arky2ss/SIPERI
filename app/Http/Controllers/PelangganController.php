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

    public function updateProfil(Request $request, int $id): RedirectResponse
    {
        $pelanggan = Pelanggan::findOrFail($id);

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

        return back()->with('success', 'Profil pelanggan berhasil diperbarui!');
    }
}
