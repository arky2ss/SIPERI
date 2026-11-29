@extends('layouts.app')

@section('title', 'Pelunasan Pembayaran - SIPERI')

@section('content')
<div class="container py-5 d-flex justify-content-center">
  <div class="card card-custom shadow-sm p-4 w-100" style="max-width: 520px;">
    
    <div class="text-center mb-4">
      <h4 class="fw-bold text-brand mb-1">Pelunasan Pembayaran</h4>
      <p class="text-muted small mb-0">Langkah 6: Unggah bukti pelunasan setelah layanan selesai dilakukan</p>
    </div>

    <!-- Ringkasan Rincian Sisa Pembayaran -->
    <div class="p-3 mb-4 rounded-2" style="background-color: #ede8dc; border: 1px solid #e0d8c8;">
      <div class="d-flex justify-content-between small mb-1">
        <span class="text-secondary">No. Pesanan:</span>
        <strong class="text-dark">#ORD-202611-001</strong>
      </div>
      <div class="d-flex justify-content-between small mb-1">
        <span class="text-secondary">Layanan:</span>
        <strong class="text-dark">Paket 1 (MUA Sarah)</strong>
      </div>
      <div class="d-flex justify-content-between small mb-1">
        <span class="text-secondary">Total Biaya Layanan:</span>
        <span class="text-dark">Rp 750.000</span>
      </div>
      <div class="d-flex justify-content-between small mb-1">
        <span class="text-secondary">DP Sudah Dibayar:</span>
        <span class="text-success fw-semibold">- Rp 250.000</span>
      </div>
      <div class="d-flex justify-content-between small pt-2 border-top mt-2">
        <span class="fw-bold text-brand">Sisa Pelunasan:</span>
        <span class="fw-bold text-brand fs-5">Rp 500.000</span>
      </div>
    </div>

    <!-- Info Rekening -->
    <div class="card p-3 mb-4 bg-light border-0 small">
      <div class="text-secondary mb-1">Transfer Pelunasan ke Rekening:</div>
      <strong>BCA: 123-456-7890 (a.n. SIPERI Wedding Organizer)</strong>
    </div>

    <!-- Form Upload Bukti Pelunasan -->
    <form action="{{ route('pesanan_saya') }}" method="GET">
      <div class="mb-3">
        <label for="bank_pengirim" class="form-label small fw-semibold">Bank Pengirim / Atas Nama:</label>
        <input type="text" class="form-control" id="bank_pengirim" placeholder="Contoh: BCA / Rina Melati" required>
      </div>

      <div class="mb-3">
        <label for="bukti_pelunasan" class="form-label small fw-semibold">Unggah Bukti Pelunasan:</label>
        <input type="file" class="form-control" id="bukti_pelunasan" accept="image/*" required>
        <div class="form-text small">Unggah struk atau bukti transfer sisa pembayaran.</div>
      </div>

      <button type="submit" class="btn btn-custom w-100 py-2 fw-semibold mt-3">
        Kirim Bukti Pelunasan
      </button>

      <div class="text-center mt-3">
        <a href="{{ route('pesanan_saya') }}" class="small text-decoration-none fw-semibold" style="color: #633a3a;">
          <i class="bi bi-arrow-left"></i> Kembali ke Pesanan Saya
        </a>
      </div>
    </form>

  </div>
</div>
@endsection
