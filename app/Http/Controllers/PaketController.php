<?php

namespace App\Http\Controllers;

use App\Models\Paket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaketController extends Controller
{
    public function index(): View
    {
        $pakets = Paket::all();

        return view('admin.dashboard', compact('pakets'));
    }

    public function simpan(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_paket' => 'required|max:100',
            'deskripsi' => 'required|max:150',
            'detail' => 'nullable|max:500',
            'harga' => 'required|integer|min:1000',
            'is_favorit' => 'nullable|boolean',
            'status' => 'required|in:Aktif,Nonaktif',
        ], [
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute maksimal :max karakter.',
            'integer' => ':attribute harus berupa angka.',
            'min' => ':attribute minimal :min.',
            'in' => 'Pilihan :attribute tidak valid.',
        ]);

        $validated['is_favorit'] = $request->boolean('is_favorit');

        Paket::create($validated);

        return back()->with('success', 'Data paket berhasil disimpan!');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $paket = Paket::findOrFail($id);

        $validated = $request->validate([
            'nama_paket' => 'required|max:100',
            'deskripsi' => 'required|max:150',
            'detail' => 'nullable|max:500',
            'harga' => 'required|integer|min:1000',
            'is_favorit' => 'nullable|boolean',
            'status' => 'required|in:Aktif,Nonaktif',
        ], [
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute maksimal :max karakter.',
            'integer' => ':attribute harus berupa angka.',
            'min' => ':attribute minimal :min.',
            'in' => 'Pilihan :attribute tidak valid.',
        ]);

        $validated['is_favorit'] = $request->boolean('is_favorit');

        $paket->update($validated);

        return back()->with('success', 'Data paket berhasil diperbarui!');
    }

    public function hapus(int $id): RedirectResponse
    {
        $paket = Paket::findOrFail($id);
        $paket->delete();

        return back()->with('success', 'Data paket berhasil dihapus!');
    }
}
