<?php

namespace App\Http\Controllers;

use App\Models\Mua;
use App\Models\Paket;
use App\Models\Pesanan;
use Illuminate\Http\RedirectResponse;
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
            'laporans',
        ));
    }

    public function konfirmasiPembayaran(int $id): RedirectResponse
    {
        $pesanan = Pesanan::findOrFail($id);

        if ($pesanan->status === 'menunggu_verifikasi_dp') {
            $pesanan->update(['status' => 'terkonfirmasi']);
        } elseif ($pesanan->status === 'menunggu_verifikasi_pelunasan') {
            $pesanan->update(['status' => 'lunas']);
        }

        return back()->with('success', 'Pembayaran berhasil dikonfirmasi!');
    }

    public function tolakPembayaran(int $id): RedirectResponse
    {
        $pesanan = Pesanan::findOrFail($id);
        $pesanan->update(['status' => 'ditolak']);

        return back()->with('success', 'Pembayaran telah ditolak.');
    }
}
