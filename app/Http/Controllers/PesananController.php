<?php

namespace App\Http\Controllers;

use App\Models\LiburMua;
use App\Models\Mua;
use App\Models\Paket;
use App\Models\Pesanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

// Controller pesanan dari sisi pelanggan: buat pesanan, bayar DP, pelunasan,
// ubah jadwal, dan batalkan pesanan.
// Urutan status pesanan: menunggu_dp -> menunggu_verifikasi_dp -> terkonfirmasi
// -> layanan_selesai -> menunggu_verifikasi_pelunasan -> lunas.
// Status lain: ditolak (pembayaran ditolak admin) dan dibatalkan (dibatalkan pelanggan).
class PesananController extends Controller
{
    // Menampilkan form atur jadwal; paket dan MUA yang dipilih pelanggan
    // dikirim lewat URL (?paket_id=...&mua_id=...) lalu dicari datanya.
    // find() boleh menghasilkan null bila id tidak ada/tidak dikirim.
    public function aturJadwal(Request $request): View
    {
        $paket = $request->query('paket_id') ? Paket::find($request->query('paket_id')) : null;
        $mua = $request->query('mua_id') ? Mua::find($request->query('mua_id')) : null;

        return view('pelanggan.atur-jadwal', compact('paket', 'mua'));
    }

    // Menyimpan pesanan baru dari form atur jadwal.
    public function simpanPesanan(Request $request): RedirectResponse
    {
        // Id pelanggan diambil dari input form, atau dari session login bila tidak ada.
        $pelangganId = $request->input('pelanggan_id') ?: $request->session()->get('pelanggan_id');

        // Belum login sebagai pelanggan: tidak boleh membuat pesanan, arahkan ke login.
        if (! $pelangganId) {
            return redirect()->route('login_pelanggan')
                ->withErrors(['email' => 'Silakan masuk sebagai Pelanggan terlebih dahulu untuk membuat pesanan.']);
        }

        // merge() memasukkan pelanggan_id ke request agar ikut divalidasi.
        $request->merge(['pelanggan_id' => $pelangganId]);

        $validated = $request->validate([
            // Validasi: pelanggan/paket/MUA harus benar-benar ada di tabelnya (exists:...),
            // tanggal acara minimal hari ini, jam dan lokasi wajib, catatan opsional.
            'pelanggan_id' => 'required|exists:pelanggan,id',
            'paket_id' => 'required|exists:paket,id',
            'mua_id' => 'required|exists:mua,id',
            'tanggal' => 'required|date|after_or_equal:today',
            'jam' => 'required|max:30',
            'lokasi' => 'required|max:255',
            'catatan' => 'nullable|max:500',
        ], [
            'required' => ':attribute wajib diisi.',
            'exists' => ':attribute tidak valid.',
            'date' => 'Format tanggal tidak valid.',
            'after_or_equal' => 'Tanggal acara minimal hari ini.',
            'max' => ':attribute maksimal :max karakter.',
        ]);

        // Cek apakah MUA libur pada tanggal acara yang dipilih.
        $isLibur = LiburMua::where('mua_id', $validated['mua_id'])
            ->whereDate('tanggal_libur', $validated['tanggal'])
            ->exists();

        if ($isLibur) {
            return back()
                ->withErrors(['tanggal' => 'MUA sedang libur pada tanggal tersebut. Silakan pilih tanggal lain.'])
                ->withInput();
        }

        // Cek bentrok jadwal: MUA, tanggal, dan jam sesi yang sama sudah dipesan orang lain.
        // Pesanan berstatus ditolak/dibatalkan tidak dihitung, jadi jadwalnya bebas lagi.
        $sudahDipesan = Pesanan::where('mua_id', $validated['mua_id'])
            ->whereDate('tanggal_acara', $validated['tanggal'])
            ->where('jam_sesi', $validated['jam'])
            ->whereNotIn('status', ['ditolak', 'dibatalkan'])
            ->exists();

        if ($sudahDipesan) {
            return back()
                ->withErrors(['jam' => 'Jadwal MUA pada tanggal dan jam tersebut sudah dipesan. Silakan pilih tanggal atau jam lain.'])
                ->withInput();
        }

        // Ambil harga paket: total biaya = harga paket, DP 30% dari harga paket
        // (dibulatkan ke rupiah penuh), sisanya menjadi sisa pelunasan.
        $paket = Paket::findOrFail($validated['paket_id']);
        $totalBiaya = $paket->harga;
        $nominalDp = (int) round($totalBiaya * 0.3);
        $sisaPelunasan = $totalBiaya - $nominalDp;

        // Simpan pesanan dengan status awal menunggu_dp.
        // Nomor pesanan dibuat dari format #ORD-tahunbulan-4 huruf/angka acak.
        $pesanan = Pesanan::create([
            'no_pesanan' => '#ORD-'.now()->format('Ym').'-'.strtoupper(Str::random(4)),
            'pelanggan_id' => $validated['pelanggan_id'],
            'paket_id' => $validated['paket_id'],
            'mua_id' => $validated['mua_id'],
            // Simpan tanggal, jam, lokasi, dan catatan yang baru; status pesanan tidak berubah.
            'tanggal_acara' => $validated['tanggal'],
            'jam_sesi' => $validated['jam'],
            'lokasi_acara' => $validated['lokasi'],
            'catatan' => $validated['catatan'] ?? null,
            'total_biaya' => $totalBiaya,
            'nominal_dp' => $nominalDp,
            'sisa_pelunasan' => $sisaPelunasan,
            'status' => 'menunggu_dp',
        ]);

        // Setelah pesanan dibuat, pelanggan diarahkan ke halaman bayar DP
        // sambil membawa id pesanan yang baru dibuat.
        return redirect()->route('bayar_dp', ['id' => $pesanan->id])
            ->with('success', 'Pesanan berhasil dibuat! Silakan unggah bukti pembayaran DP.');
    }

    // Menampilkan halaman bayar DP.
    public function bayarDp(Request $request): View
    {
        $pelangganId = $request->session()->get('pelanggan_id');

        // Pesanan yang ditampilkan: yang id-nya ada di URL (?id=...), atau bila tidak ada,
        // pesanan menunggu_dp terbaru milik pelanggan yang login.
        // with(['paket', 'mua']) sekalian mengambil data paket dan MUA-nya.
        $pesanan = $request->query('id')
            ? Pesanan::with(['paket', 'mua'])->find($request->query('id'))
            : ($pelangganId
                ? Pesanan::with(['paket', 'mua'])
                    ->where('pelanggan_id', $pelangganId)
                    ->where('status', 'menunggu_dp')
                    ->latest()
                    ->first()
                : null);

        return view('pelanggan.bayar-dp', compact('pesanan'));
    }

    // Menyimpan unggahan bukti pembayaran DP untuk pesanan {id}.
    public function simpanDp(Request $request, int $id): RedirectResponse
    {
        $pesanan = Pesanan::findOrFail($id);

        $validated = $request->validate([
            'bank_pengirim' => 'required|max:100',
            // Validasi: bank pengirim wajib, bukti DP wajib berupa gambar maks 2 MB.
            'bukti_dp' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute maksimal :max karakter.',
            'image' => ':attribute harus berupa file gambar.',
            'mimes' => ':attribute harus berformat: :values.',
        ]);

        // Bila sebelumnya sudah ada bukti (unggah ulang), file lama dihapus dulu.
        if ($pesanan->bukti_dp) {
            Storage::disk('public')->delete($pesanan->bukti_dp);
        }

        // Simpan file bukti ke folder bukti_dp di disk public, ambil path-nya.
        $pathBukti = $request->file('bukti_dp')->store('bukti_dp', 'public');

        $pesanan->update([
            'bank_pengirim_dp' => $validated['bank_pengirim'],
            'bukti_dp' => $pathBukti,
            // Status berubah menjadi menunggu_verifikasi_dp: menunggu admin memeriksa bukti DP.
            'status' => 'menunggu_verifikasi_dp',
        ]);

        return redirect()->route('pesanan_saya')
            ->with('success', 'Bukti pembayaran DP berhasil diunggah dan menunggu verifikasi admin!');
    }

    // Daftar semua pesanan milik pelanggan yang login, terbaru di atas.
    // Bila belum login, daftarnya kosong (collect()).
    public function pesananSaya(Request $request): View
    {
        $pelangganId = $request->session()->get('pelanggan_id');

        $pesanans = $pelangganId
            ? Pesanan::with(['paket', 'mua'])->where('pelanggan_id', $pelangganId)->latest()->get()
            : collect();

        return view('pelanggan.pesanan-saya', compact('pesanans'));
    }

    // Menampilkan halaman pelunasan: pesanan dari URL (?id=...), atau pesanan
    // berstatus layanan_selesai terbaru milik pelanggan yang login.
    public function pelunasan(Request $request): View
    {
        $pelangganId = $request->session()->get('pelanggan_id');

        $pesanan = $request->query('id')
            ? Pesanan::with(['paket', 'mua'])->find($request->query('id'))
            : ($pelangganId
                ? Pesanan::with(['paket', 'mua'])
                    ->where('pelanggan_id', $pelangganId)
                    ->where('status', 'layanan_selesai')
                    ->latest()
                    ->first()
                : null);

        return view('pelanggan.pelunasan', compact('pesanan'));
    }

    // Menyimpan unggahan bukti pelunasan untuk pesanan {id}.
    public function simpanPelunasan(Request $request, int $id): RedirectResponse
    {
        $pesanan = Pesanan::findOrFail($id);

        $validated = $request->validate([
            'bank_pengirim' => 'required|max:100',
            // Validasi sama seperti DP: bank pengirim wajib, bukti gambar maks 2 MB.
            'bukti_pelunasan' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute maksimal :max karakter.',
            'image' => ':attribute harus berupa file gambar.',
            'mimes' => ':attribute harus berformat: :values.',
        ]);

        if ($pesanan->bukti_pelunasan) {
            Storage::disk('public')->delete($pesanan->bukti_pelunasan);
        }

        $pathBukti = $request->file('bukti_pelunasan')->store('bukti_pelunasan', 'public');

        $pesanan->update([
            'bank_pengirim_pelunasan' => $validated['bank_pengirim'],
            'bukti_pelunasan' => $pathBukti,
            // Status menjadi menunggu_verifikasi_pelunasan: menunggu admin memeriksa,
            // bila disetujui admin statusnya menjadi lunas.
            'status' => 'menunggu_verifikasi_pelunasan',
        ]);

        return redirect()->route('pesanan_saya')
            ->with('success', 'Bukti pelunasan berhasil diunggah dan menunggu verifikasi admin!');
    }

    // Menampilkan form ubah jadwal, hanya untuk pesanan milik pelanggan yang login
    // dan statusnya masih boleh diubah.
    public function formUbahJadwal(Request $request, int $id): View|RedirectResponse
    {
        $pesanan = $this->pesananMilikPelanggan($request, $id);

        if (! $pesanan) {
            return redirect()->route('pesanan_saya')
                ->withErrors(['pesanan' => 'Pesanan tidak ditemukan.']);
        }

        if (! $this->bolehDiubahAtauDibatalkan($pesanan)) {
            return redirect()->route('pesanan_saya')
                ->withErrors(['pesanan' => 'Jadwal pesanan ini sudah tidak dapat diubah.']);
        }

        $pesanan->load(['paket', 'mua']);

        return view('pelanggan.ubah-jadwal', compact('pesanan'));
    }

    // Menyimpan perubahan jadwal pesanan {id}.
    public function simpanUbahJadwal(Request $request, int $id): RedirectResponse
    {
        $pesanan = $this->pesananMilikPelanggan($request, $id);

        if (! $pesanan) {
            return redirect()->route('pesanan_saya')
                ->withErrors(['pesanan' => 'Pesanan tidak ditemukan.']);
        }

        if (! $this->bolehDiubahAtauDibatalkan($pesanan)) {
            return redirect()->route('pesanan_saya')
                ->withErrors(['pesanan' => 'Jadwal pesanan ini sudah tidak dapat diubah.']);
        }

        $validated = $request->validate([
            // Validasi jadwal baru: tanggal minimal hari ini, jam dan lokasi wajib.
            'tanggal' => 'required|date|after_or_equal:today',
            'jam' => 'required|max:30',
            'lokasi' => 'required|max:255',
            'catatan' => 'nullable|max:500',
        ], [
            'required' => ':attribute wajib diisi.',
            'date' => 'Format tanggal tidak valid.',
            'after_or_equal' => 'Tanggal acara minimal hari ini.',
            'max' => ':attribute maksimal :max karakter.',
        ]);

        // Jadwal baru tetap harus lolos cek libur MUA dan cek bentrok jadwal.
        // Pada cek bentrok, pesanan ini sendiri dikecualikan (id != id pesanan ini)
        // supaya tidak dianggap bentrok dengan dirinya sendiri.
        $isLibur = LiburMua::where('mua_id', $pesanan->mua_id)
            ->whereDate('tanggal_libur', $validated['tanggal'])
            ->exists();

        if ($isLibur) {
            return back()
                ->withErrors(['tanggal' => 'MUA sedang libur pada tanggal tersebut. Silakan pilih tanggal lain.'])
                ->withInput();
        }

        $sudahDipesan = Pesanan::where('mua_id', $pesanan->mua_id)
            ->whereDate('tanggal_acara', $validated['tanggal'])
            ->where('jam_sesi', $validated['jam'])
            ->whereNotIn('status', ['ditolak', 'dibatalkan'])
            ->where('id', '!=', $pesanan->id)
            ->exists();

        if ($sudahDipesan) {
            return back()
                ->withErrors(['jam' => 'Jadwal MUA pada tanggal dan jam tersebut sudah dipesan. Silakan pilih tanggal atau jam lain.'])
                ->withInput();
        }

        $pesanan->update([
            'tanggal_acara' => $validated['tanggal'],
            'jam_sesi' => $validated['jam'],
            'lokasi_acara' => $validated['lokasi'],
            'catatan' => $validated['catatan'] ?? null,
        ]);

        return redirect()->route('pesanan_saya')
            ->with('success', 'Jadwal pesanan berhasil diubah!');
    }

    // Membatalkan pesanan {id}.
    public function batalkanPesanan(Request $request, int $id): RedirectResponse
    {
        $pesanan = $this->pesananMilikPelanggan($request, $id);

        if (! $pesanan) {
            return redirect()->route('pesanan_saya')
                ->withErrors(['pesanan' => 'Pesanan tidak ditemukan.']);
        }

        if (! $this->bolehDiubahAtauDibatalkan($pesanan)) {
            return redirect()->route('pesanan_saya')
                ->withErrors(['pesanan' => 'Pesanan ini sudah tidak dapat dibatalkan.']);
        }

        // Batal pesanan BUKAN menghapus data dan BUKAN soft delete: datanya tetap ada,
        // hanya statusnya diubah menjadi dibatalkan. Karena cek bentrok mengabaikan
        // status dibatalkan, jadwal MUA pada tanggal itu kembali bisa dipesan.
        $pesanan->update(['status' => 'dibatalkan']);

        return redirect()->route('pesanan_saya')
            ->with('success', 'Pesanan berhasil dibatalkan. Jadwal MUA pada tanggal tersebut kembali tersedia.');
    }

    // Helper: cari pesanan {id} yang benar-benar milik pelanggan yang login.
    // Mengembalikan null bila belum login atau pesanan itu milik orang lain,
    // supaya pelanggan tidak bisa mengubah/membatalkan pesanan orang lain.
    private function pesananMilikPelanggan(Request $request, int $id): ?Pesanan
    {
        $pelangganId = $request->session()->get('pelanggan_id');

        if (! $pelangganId) {
            return null;
        }

        return Pesanan::where('id', $id)
            ->where('pelanggan_id', $pelangganId)
            ->first();
    }

    // Pesanan hanya boleh diubah/dibatalkan saat statusnya menunggu_dp,
    // menunggu_verifikasi_dp, atau terkonfirmasi. in_array(..., true) memakai
    // perbandingan ketat (strict) terhadap tipe datanya.
    private function bolehDiubahAtauDibatalkan(Pesanan $pesanan): bool
    {
        return in_array($pesanan->status, ['menunggu_dp', 'menunggu_verifikasi_dp', 'terkonfirmasi'], true);
    }
}
