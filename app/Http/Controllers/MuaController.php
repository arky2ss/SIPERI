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

// Controller MUA, dipakai dua sisi: pilihMua untuk pelanggan yang memilih MUA;
// dashboard/profil/portofolio/libur untuk MUA yang login;
// simpan/update/hapus dipakai admin untuk mengelola data MUA.
class MuaController extends Controller
{
    // Halaman pelanggan memilih MUA setelah memilih paket.
    public function pilihMua(Request $request): View
    {
        // Ambil paket_id dari URL (?paket_id=...) untuk diteruskan ke halaman berikutnya.
        $paketId = $request->query('paket_id');
        // Hanya MUA berstatus Tersedia yang ditampilkan. with([...]) sekalian mengambil
        // portofolio terbaru dan riwayat pesanan yang sudah layanan_selesai/lunas
        // beserta paketnya, untuk ditampilkan sebagai bukti hasil kerja MUA.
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

    // Dashboard MUA yang sedang login.
    public function dashboard(Request $request): View
    {
        // Ambil id MUA dari session (diisi saat login). Tanda ? : adalah ternary:
        // bila belum login, data dibuat kosong (collect()) supaya view tetap bisa tampil.
        $muaId = $request->session()->get('mua_id');
        $mua = $muaId ? Mua::find($muaId) : null;

        $liburs = $muaId
            ? LiburMua::where('mua_id', $muaId)->orderBy('tanggal_libur')->get()
            : collect();

        $portofolios = $muaId
            ? PortofolioMua::where('mua_id', $muaId)->latest()->get()
            : collect();

        // Pesanan yang tampil di dashboard MUA hanya yang terkonfirmasi,
        // layanan_selesai, dan lunas, lengkap dengan data pelanggan dan paketnya.
        $pesanans = $muaId
            ? Pesanan::with(['pelanggan', 'paket'])
                ->where('mua_id', $muaId)
                ->whereIn('status', ['terkonfirmasi', 'layanan_selesai', 'lunas'])
                ->latest()
                ->get()
            : collect();

        return view('mua.dashboard', compact('mua', 'liburs', 'portofolios', 'pesanans'));
    }

    // Admin menambah data MUA baru (termasuk membuatkan akun login MUA).
    public function simpan(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            // Validasi: foto opsional (gambar maks 2 MB), nama hanya huruf,
            // email unik di tabel mua, password minimal 6 karakter,
            // status hanya boleh Tersedia atau Libur (in:...).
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

        // Bila admin mengunggah foto, simpan ke folder foto_mua dan ganti isi
        // $validated['foto'] dengan path file-nya sebelum disimpan ke database.
        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('foto_mua', 'public');
        }

        // Simpan MUA baru; password otomatis di-hash oleh cast 'hashed' di Model Mua.
        Mua::create($validated);

        return back()->with('success', 'Data MUA berhasil disimpan!');
    }

    // Admin mengubah data MUA {id}.
    public function update(Request $request, int $id): RedirectResponse
    {
        $mua = Mua::findOrFail($id);

        $validated = $request->validate([
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'nama_mua' => 'required|max:100|regex:/^[a-zA-Z\s.,-]+$/',
            // Rule::unique(...)->ignore($mua->id): email harus unik, kecuali email milik
            // MUA ini sendiri, supaya menyimpan tanpa mengganti email tidak dianggap duplikat.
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

        // Bila foto diganti: hapus file foto lama dulu, lalu simpan foto baru.
        if ($request->hasFile('foto')) {
            if ($mua->foto) {
                Storage::disk('public')->delete($mua->foto);
            }
            $validated['foto'] = $request->file('foto')->store('foto_mua', 'public');
        }

        $mua->update($validated);

        return back()->with('success', 'Data MUA berhasil diperbarui!');
    }

    // Admin menghapus data MUA {id}: file fotonya dihapus, lalu datanya.
    public function hapus(int $id): RedirectResponse
    {
        $mua = Mua::findOrFail($id);

        if ($mua->foto) {
            Storage::disk('public')->delete($mua->foto);
        }

        $mua->delete();

        return back()->with('success', 'Data MUA berhasil dihapus!');
    }

    // MUA menandai tanggal libur agar tidak bisa dipesan pada tanggal itu.
    public function simpanLibur(Request $request): RedirectResponse
    {
        // Id MUA diambil dari input form, atau dari session bila form tidak mengirimnya.
        $muaId = $request->input('mua_id') ?: $request->session()->get('mua_id');

        if (! $muaId) {
            return back()
                ->withErrors(['mua_id' => 'Sesi MUA tidak ditemukan. Silakan masuk terlebih dahulu melalui halaman Login MUA.'])
                ->withInput();
        }

        // merge() memasukkan mua_id ke data request agar ikut divalidasi di bawah.
        $request->merge(['mua_id' => $muaId]);

        $validated = $request->validate([
            'mua_id' => 'required|exists:mua,id',
            // Validasi: MUA harus ada di tabel mua (exists), tanggal libur wajib dan
            // tidak boleh tanggal yang sudah lewat (after_or_equal:today).
            'tgl_libur' => 'required|date|after_or_equal:today',
            'alasan' => 'nullable|max:150',
        ], [
            'required' => ':attribute wajib diisi.',
            'exists' => 'Data MUA tidak ditemukan.',
            'date' => 'Format tanggal tidak valid.',
            'after_or_equal' => 'Tanggal libur tidak boleh tanggal yang sudah lewat.',
            'max' => ':attribute maksimal :max karakter.',
        ]);

        // Cek apakah tanggal itu sudah pernah ditandai libur oleh MUA yang sama.
        $sudahAda = LiburMua::where('mua_id', $validated['mua_id'])
            ->whereDate('tanggal_libur', $validated['tgl_libur'])
            ->exists();

        if ($sudahAda) {
            return back()
                ->withErrors(['tgl_libur' => 'Tanggal tersebut sudah ditandai sebagai hari libur.'])
                ->withInput();
        }

        // Simpan hari libur baru (field form tgl_libur disimpan ke kolom tanggal_libur).
        LiburMua::create([
            'mua_id' => $validated['mua_id'],
            'tanggal_libur' => $validated['tgl_libur'],
            'alasan' => $validated['alasan'] ?? null,
        ]);

        return back()->with('success', 'Hari libur berhasil disimpan!');
    }

    // Menghapus tanda hari libur {id}.
    public function hapusLibur(int $id): RedirectResponse
    {
        $libur = LiburMua::findOrFail($id);
        $libur->delete();

        return back()->with('success', 'Hari libur berhasil dihapus!');
    }

    // MUA menandai layanan selesai: status pesanan menjadi layanan_selesai.
    // Setelah status ini, pelanggan bisa mengunggah bukti pelunasan.
    public function selesaiLayanan(int $pesananId): RedirectResponse
    {
        $pesanan = Pesanan::findOrFail($pesananId);
        $pesanan->update(['status' => 'layanan_selesai']);

        return back()->with('success', 'Layanan berhasil ditandai selesai!');
    }

    // MUA mengubah profilnya sendiri; yang bisa diubah hanya foto dan portofolio.
    public function updateProfil(Request $request): RedirectResponse
    {
        // Cek session: bila belum login sebagai MUA, proses ditolak dengan pesan error.
        $muaId = $request->session()->get('mua_id');

        if (! $muaId) {
            return back()->withErrors([
                'mua_id' => 'Sesi MUA tidak ditemukan. Silakan masuk terlebih dahulu melalui halaman Login MUA.',
            ]);
        }

        $mua = Mua::findOrFail($muaId);

        $validated = $request->validate([
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            // Validasi: foto opsional gambar maks 2 MB, teks portofolio opsional maks 500 karakter.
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

    // MUA menghapus foto profilnya: file dihapus dan kolom foto dikosongkan (null).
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
            // Kosongkan kolom foto di database setelah file fisiknya dihapus.
            $mua->update(['foto' => null]);
        }

        return back()->with('success', 'Foto profil MUA berhasil dihapus!');
    }

    // MUA menambah foto hasil rias ke portofolionya.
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

        // Simpan foto ke folder portofolio_mua, path-nya disimpan ke tabel portofolio.
        $pathFoto = $request->file('foto')->store('portofolio_mua', 'public');

        PortofolioMua::create([
            'mua_id' => $muaId,
            'foto' => $pathFoto,
            'keterangan' => $validated['keterangan'] ?? null,
        ]);

        return back()->with('success', 'Foto hasil rias berhasil ditambahkan ke portofolio!');
    }

    // Menghapus foto portofolio {id}: file fisik dulu, baru datanya.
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
