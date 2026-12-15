<?php

namespace App\Http\Controllers;

use App\Models\LiburMua;
use App\Models\Mua;
use App\Models\Pesanan;
use App\Models\PortofolioMua;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MuaController extends Controller
{
    public function pilihMua(Request $request): View
    {
        $paketId = $request->query('paket_id');
        $muas = Mua::where('status', 'Tersedia')
            ->with([
                'portofolios' => fn ($query) => $query->latest(),
                'pesanans' => function ($query): void {
                    $query->with('paket')
                        ->whereIn('status', ['layanan_selesai', 'lunas'])
                        ->latest('tanggal_acara');
                },
            ])
            ->get();

        return view('pelanggan.pilih-mua', compact('muas', 'paketId'));
    }

    public function dashboard(Request $request): View
    {
        $muaId = $request->session()->get('mua_id');
        $mua = $muaId ? Mua::find($muaId) : null;

        $liburs = $muaId
            ? LiburMua::where('mua_id', $muaId)->orderBy('tanggal_libur')->get()
            : collect();

        $portofolios = $muaId
            ? PortofolioMua::where('mua_id', $muaId)->latest()->get()
            : collect();

        $pesanans = $muaId
            ? Pesanan::with(['pelanggan', 'paket'])
                ->where('mua_id', $muaId)
                ->whereIn('status', ['terkonfirmasi', 'layanan_selesai', 'lunas'])
                ->latest()
                ->get()
            : collect();

        return view('mua.dashboard', compact('mua', 'liburs', 'portofolios', 'pesanans'));
    }

    public function simpan(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'nama_mua' => 'required|max:100|regex:/^[a-zA-Z\s.,-]+$/',
            'email' => 'required|email|max:100|unique:mua,email',
            'password' => 'required|min:6',
            'spesialisasi' => 'required|max:150',
            'pengalaman' => 'required|max:50',
            'portofolio' => 'nullable|max:500',
            'kontak' => 'required|max:20',
            'status' => 'required|in:Tersedia,Libur',
        ], [
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute maksimal :max karakter.',
            'min' => ':attribute minimal :min karakter.',
            'email' => 'Format email tidak valid.',
            'unique' => ':attribute sudah terdaftar.',
            'in' => 'Pilihan :attribute tidak valid.',
            'regex' => ':attribute hanya boleh berisi huruf.',
            'image' => ':attribute harus berupa file gambar.',
            'mimes' => ':attribute harus berformat: :values.',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('foto_mua', 'public');
        }

        Mua::create($validated);

        return back()->with('success', 'Data MUA berhasil disimpan!');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $mua = Mua::findOrFail($id);

        $validated = $request->validate([
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'nama_mua' => 'required|max:100|regex:/^[a-zA-Z\s.,-]+$/',
            'email' => ['required', 'email', 'max:100', Rule::unique('mua', 'email')->ignore($mua->id)],
            'spesialisasi' => 'required|max:150',
            'pengalaman' => 'required|max:50',
            'portofolio' => 'nullable|max:500',
            'kontak' => 'required|max:20',
            'status' => 'required|in:Tersedia,Libur',
        ], [
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute maksimal :max karakter.',
            'email' => 'Format email tidak valid.',
            'unique' => ':attribute sudah terdaftar.',
            'in' => 'Pilihan :attribute tidak valid.',
            'regex' => ':attribute hanya boleh berisi huruf.',
            'image' => ':attribute harus berupa file gambar.',
            'mimes' => ':attribute harus berformat: :values.',
        ]);

        if ($request->hasFile('foto')) {
            if ($mua->foto) {
                Storage::disk('public')->delete($mua->foto);
            }
            $validated['foto'] = $request->file('foto')->store('foto_mua', 'public');
        }

        $mua->update($validated);

        return back()->with('success', 'Data MUA berhasil diperbarui!');
    }

    public function hapus(int $id): RedirectResponse
    {
        $mua = Mua::findOrFail($id);

        if ($mua->foto) {
            Storage::disk('public')->delete($mua->foto);
        }

        $mua->delete();

        return back()->with('success', 'Data MUA berhasil dihapus!');
    }

    public function simpanLibur(Request $request): RedirectResponse
    {
        $muaId = $request->input('mua_id') ?: $request->session()->get('mua_id');

        if (! $muaId) {
            return back()
                ->withErrors(['mua_id' => 'Sesi MUA tidak ditemukan. Silakan masuk terlebih dahulu melalui halaman Login MUA.'])
                ->withInput();
        }

        $request->merge(['mua_id' => $muaId]);

        $validated = $request->validate([
            'mua_id' => 'required|exists:mua,id',
            'tgl_libur' => 'required|date|after_or_equal:today',
            'alasan' => 'nullable|max:150',
        ], [
            'required' => ':attribute wajib diisi.',
            'exists' => 'Data MUA tidak ditemukan.',
            'date' => 'Format tanggal tidak valid.',
            'after_or_equal' => 'Tanggal libur tidak boleh tanggal yang sudah lewat.',
            'max' => ':attribute maksimal :max karakter.',
        ]);

        $sudahAda = LiburMua::where('mua_id', $validated['mua_id'])
            ->whereDate('tanggal_libur', $validated['tgl_libur'])
            ->exists();

        if ($sudahAda) {
            return back()
                ->withErrors(['tgl_libur' => 'Tanggal tersebut sudah ditandai sebagai hari libur.'])
                ->withInput();
        }

        LiburMua::create([
            'mua_id' => $validated['mua_id'],
            'tanggal_libur' => $validated['tgl_libur'],
            'alasan' => $validated['alasan'] ?? null,
        ]);

        return back()->with('success', 'Hari libur berhasil disimpan!');
    }

    public function hapusLibur(int $id): RedirectResponse
    {
        $libur = LiburMua::findOrFail($id);
        $libur->delete();

        return back()->with('success', 'Hari libur berhasil dihapus!');
    }

    public function selesaiLayanan(int $pesananId): RedirectResponse
    {
        $pesanan = Pesanan::findOrFail($pesananId);
        $pesanan->update(['status' => 'layanan_selesai']);

        return back()->with('success', 'Layanan berhasil ditandai selesai!');
    }

    public function updateProfil(Request $request): RedirectResponse
    {
        $muaId = $request->session()->get('mua_id');

        if (! $muaId) {
            return back()->withErrors([
                'mua_id' => 'Sesi MUA tidak ditemukan. Silakan masuk terlebih dahulu melalui halaman Login MUA.',
            ]);
        }

        $mua = Mua::findOrFail($muaId);

        $validated = $request->validate([
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'portofolio' => 'nullable|max:500',
        ], [
            'image' => ':attribute harus berupa file gambar.',
            'mimes' => ':attribute harus berformat: :values.',
            'max' => ':attribute maksimal :max karakter/KB.',
        ]);

        if ($request->hasFile('foto')) {
            if ($mua->foto) {
                Storage::disk('public')->delete($mua->foto);
            }
            $validated['foto'] = $request->file('foto')->store('foto_mua', 'public');
        }

        $mua->update($validated);

        return back()->with('success', 'Foto & portofolio MUA berhasil diperbarui!');
    }

    public function hapusFotoProfil(Request $request): RedirectResponse
    {
        $muaId = $request->session()->get('mua_id');

        if (! $muaId) {
            return back()->withErrors([
                'mua_id' => 'Sesi MUA tidak ditemukan. Silakan masuk terlebih dahulu melalui halaman Login MUA.',
            ]);
        }

        $mua = Mua::findOrFail($muaId);

        if ($mua->foto) {
            Storage::disk('public')->delete($mua->foto);
            $mua->update(['foto' => null]);
        }

        return back()->with('success', 'Foto profil MUA berhasil dihapus!');
    }

    public function simpanPortofolio(Request $request): RedirectResponse
    {
        $muaId = $request->session()->get('mua_id');

        if (! $muaId) {
            return back()->withErrors([
                'mua_id' => 'Sesi MUA tidak ditemukan. Silakan masuk terlebih dahulu melalui halaman Login MUA.',
            ]);
        }

        $validated = $request->validate([
            'foto' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'keterangan' => 'nullable|max:150',
        ], [
            'required' => ':attribute wajib diisi.',
            'image' => ':attribute harus berupa file gambar.',
            'mimes' => ':attribute harus berformat: :values.',
            'max' => ':attribute maksimal :max karakter/KB.',
        ]);

        $pathFoto = $request->file('foto')->store('portofolio_mua', 'public');

        PortofolioMua::create([
            'mua_id' => $muaId,
            'foto' => $pathFoto,
            'keterangan' => $validated['keterangan'] ?? null,
        ]);

        return back()->with('success', 'Foto hasil rias berhasil ditambahkan ke portofolio!');
    }

    public function hapusPortofolio(int $id): RedirectResponse
    {
        $portofolio = PortofolioMua::findOrFail($id);

        if ($portofolio->foto) {
            Storage::disk('public')->delete($portofolio->foto);
        }

        $portofolio->delete();

        return back()->with('success', 'Foto portofolio berhasil dihapus!');
    }
}
