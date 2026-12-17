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

class PesananController extends Controller
{
    public function aturJadwal(Request $request): View
    {
        $paket = $request->query('paket_id') ? Paket::find($request->query('paket_id')) : null;
        $mua = $request->query('mua_id') ? Mua::find($request->query('mua_id')) : null;

        return view('pelanggan.atur-jadwal', compact('paket', 'mua'));
    }

    public function simpanPesanan(Request $request): RedirectResponse
    {
        $pelangganId = $request->input('pelanggan_id') ?: $request->session()->get('pelanggan_id');

        if (! $pelangganId) {
            return redirect()->route('login_pelanggan')
                ->withErrors(['email' => 'Silakan masuk sebagai Pelanggan terlebih dahulu untuk membuat pesanan.']);
        }

        $request->merge(['pelanggan_id' => $pelangganId]);

        $validated = $request->validate([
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

        $isLibur = LiburMua::where('mua_id', $validated['mua_id'])
            ->whereDate('tanggal_libur', $validated['tanggal'])
            ->exists();

        if ($isLibur) {
            return back()
                ->withErrors(['tanggal' => 'MUA sedang libur pada tanggal tersebut. Silakan pilih tanggal lain.'])
                ->withInput();
        }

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

        $paket = Paket::findOrFail($validated['paket_id']);
        $totalBiaya = $paket->harga;
        $nominalDp = (int) round($totalBiaya * 0.3);
        $sisaPelunasan = $totalBiaya - $nominalDp;

        $pesanan = Pesanan::create([
            'no_pesanan' => '#ORD-'.now()->format('Ym').'-'.strtoupper(Str::random(4)),
            'pelanggan_id' => $validated['pelanggan_id'],
            'paket_id' => $validated['paket_id'],
            'mua_id' => $validated['mua_id'],
            'tanggal_acara' => $validated['tanggal'],
            'jam_sesi' => $validated['jam'],
            'lokasi_acara' => $validated['lokasi'],
            'catatan' => $validated['catatan'] ?? null,
            'total_biaya' => $totalBiaya,
            'nominal_dp' => $nominalDp,
            'sisa_pelunasan' => $sisaPelunasan,
            'status' => 'menunggu_dp',
        ]);

        return redirect()->route('bayar_dp', ['id' => $pesanan->id])
            ->with('success', 'Pesanan berhasil dibuat! Silakan unggah bukti pembayaran DP.');
    }

    public function bayarDp(Request $request): View
    {
        $pelangganId = $request->session()->get('pelanggan_id');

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

    public function simpanDp(Request $request, int $id): RedirectResponse
    {
        $pesanan = Pesanan::findOrFail($id);

        $validated = $request->validate([
            'bank_pengirim' => 'required|max:100',
            'bukti_dp' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute maksimal :max karakter.',
            'image' => ':attribute harus berupa file gambar.',
            'mimes' => ':attribute harus berformat: :values.',
        ]);

        if ($pesanan->bukti_dp) {
            Storage::disk('public')->delete($pesanan->bukti_dp);
        }

        $pathBukti = $request->file('bukti_dp')->store('bukti_dp', 'public');

        $pesanan->update([
            'bank_pengirim_dp' => $validated['bank_pengirim'],
            'bukti_dp' => $pathBukti,
            'status' => 'menunggu_verifikasi_dp',
        ]);

        return redirect()->route('pesanan_saya')
            ->with('success', 'Bukti pembayaran DP berhasil diunggah dan menunggu verifikasi admin!');
    }

    public function pesananSaya(Request $request): View
    {
        $pelangganId = $request->session()->get('pelanggan_id');

        $pesanans = $pelangganId
            ? Pesanan::with(['paket', 'mua'])->where('pelanggan_id', $pelangganId)->latest()->get()
            : collect();

        return view('pelanggan.pesanan-saya', compact('pesanans'));
    }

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

    public function simpanPelunasan(Request $request, int $id): RedirectResponse
    {
        $pesanan = Pesanan::findOrFail($id);

        $validated = $request->validate([
            'bank_pengirim' => 'required|max:100',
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
            'status' => 'menunggu_verifikasi_pelunasan',
        ]);

        return redirect()->route('pesanan_saya')
            ->with('success', 'Bukti pelunasan berhasil diunggah dan menunggu verifikasi admin!');
    }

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

        $pesanan->update(['status' => 'dibatalkan']);

        return redirect()->route('pesanan_saya')
            ->with('success', 'Pesanan berhasil dibatalkan. Jadwal MUA pada tanggal tersebut kembali tersedia.');
    }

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

    private function bolehDiubahAtauDibatalkan(Pesanan $pesanan): bool
    {
        return in_array($pesanan->status, ['menunggu_dp', 'menunggu_verifikasi_dp', 'terkonfirmasi'], true);
    }
}
