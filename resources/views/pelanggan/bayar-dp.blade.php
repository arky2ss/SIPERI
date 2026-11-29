@extends('layouts.app')

@section('title', 'Pembayaran DP - SIPERI')

@section('content')
<div class="container py-5 d-flex justify-content-center">
  <div class="card card-custom shadow-sm p-4 w-100" style="max-width: 520px;">
    
    <div class="text-center mb-4">
      <h4 class="fw-bold text-brand mb-1">Pembayaran Uang Muka (DP)</h4>
      <p class="text-muted small mb-0">Langkah 4: Transfer DP dan unggah bukti pembayaran Anda</p>
    </div>

    <!-- Ringkasan Pesanan Singkat -->
    <div class="p-3 mb-4 rounded-2" style="background-color: #ede8dc; border: 1px solid #e0d8c8;">
      <div class="d-flex justify-content-between small mb-1">
        <span class="text-secondary">Paket:</span>
        <strong class="text-dark">Paket 1 · Rias Standar</strong>
      </div>
      <div class="d-flex justify-content-between small mb-1">
        <span class="text-secondary">MUA:</span>
        <strong class="text-dark">MUA Sarah</strong>
      </div>
      <div class="d-flex justify-content-between small mb-1">
        <span class="text-secondary">Jadwal Acara:</span>
        <strong class="text-dark">20 November 2026 (13.00 - 15.00 WIB)</strong>
      </div>
      <div class="d-flex justify-content-between small mb-1">
        <span class="text-secondary">Total Biaya:</span>
        <strong class="text-dark">Rp 750.000</strong>
      </div>
      <div class="d-flex justify-content-between small pt-2 border-top mt-2">
        <span class="fw-bold text-brand">Wajib Bayar DP (30%):</span>
        <span class="fw-bold text-brand fs-5">Rp 250.000</span>
      </div>
    </div>

    <!-- Info Rekening Pembayaran -->
    <div class="card p-3 mb-4 bg-light border-0">
      <div class="small fw-semibold text-secondary mb-1">Tujuan Transfer Bank:</div>
      <div class="d-flex justify-content-between align-items-center">
        <div>
          <strong class="d-block text-dark">Bank Central Asia (BCA)</strong>
          <span class="text-muted small">No. Rekening: <strong>123-456-7890</strong></span>
          <span class="d-block text-muted small">a.n. SIPERI Wedding Organizer</span>
        </div>
      </div>
    </div>

    <!-- Formulir Unggah Bukti Transfer -->
    <form action="{{ route('pesanan_saya') }}" method="GET">
      <div class="mb-3">
        <label for="bank_pengirim" class="form-label small fw-semibold">Bank Pengirim / Atas Nama:</label>
        <input type="text" class="form-control" id="bank_pengirim" placeholder="Contoh: BCA / Rina Melati" required>
      </div>

      <div class="mb-3">
        <label for="bukti_dp" class="form-label small fw-semibold">Unggah Foto Bukti Transfer DP:</label>
        <input type="file" class="form-control" id="bukti_dp" accept="image/*" required>
        <div class="form-text small">Format file: JPG, PNG, atau PDF (maksimal 2MB).</div>
      </div>

      <button type="submit" class="btn btn-custom w-100 py-2 fw-semibold mt-3">
        Kirim Bukti Pembayaran DP
      </button>

      <div class="text-center mt-3">
        <a href="{{ route('atur-jadwal') }}" class="small text-decoration-none fw-semibold" style="color: #633a3a;">
          <i class="bi bi-arrow-left"></i> Kembali ke Atur Jadwal
        </a>
      </div>
    </form>

  </div>
</div>
@endsection
