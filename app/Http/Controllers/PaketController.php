<?php

namespace App\Http\Controllers;

use App\Models\Paket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Controller paket rias, dipakai admin untuk tambah, edit, dan hapus paket.
class PaketController extends Controller
{
    // Mengambil semua paket untuk dashboard admin
    // (route yang aktif memakai simpan/update/hapus di bawah).
    public function index(): View
    {
        $pakets = Paket::all();

        return view('admin.dashboard', compact('pakets'));
    }

    // Admin menambah paket baru.
    public function simpan(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            // Validasi: nama dan deskripsi wajib, detail opsional, harga berupa angka
            // minimal 1000, status hanya Aktif atau Nonaktif (in:...).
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

        // Checkbox yang tidak dicentang tidak terkirim dari form, jadi boolean()
        // dipakai untuk memastikan nilainya true/false.
        $validated['is_favorit'] = $request->boolean('is_favorit');

        // Simpan paket baru dari data yang sudah lolos validasi (mass assignment).
        Paket::create($validated);

        return back()->with('success', 'Data paket berhasil disimpan!');
    }

    // Admin mengubah paket {id}: cari datanya dulu (404 bila tidak ada),
    // lalu validasi dengan aturan yang sama seperti tambah paket.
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

        // Terapkan perubahan ke data paket tersebut.
        $paket->update($validated);

        return back()->with('success', 'Data paket berhasil diperbarui!');
    }

    // Admin menghapus paket {id} dari database.
    public function hapus(int $id): RedirectResponse
    {
        $paket = Paket::findOrFail($id);
        $paket->delete();

        return back()->with('success', 'Data paket berhasil dihapus!');
    }
}
