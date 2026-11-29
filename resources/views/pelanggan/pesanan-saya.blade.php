@extends('layouts.app')

@section('title', 'Pesanan Saya - SIPERI')

@section('content')
<div class="container py-5" style="max-width: 760px;">
  
  <div class="d-flex align-items-center justify-content-between mb-4">
    <div>
      <h3 class="fw-bold text-brand mb-1">Pesanan Saya</h3>
      <p class="text-muted small mb-0">Pantau status pesanan, verifikasi DP, dan pelunasan pembayaran</p>
    </div>
    <a href="{{ route('beranda') }}" class="btn btn-outline-custom btn-sm">
      <i class="bi bi-plus-lg me-1"></i> Pesan Baru
    </a>
  </div>

  <!-- Alert Notifikasi Sederhana -->
  <div class="alert alert-light border shadow-sm p-3 mb-4 small text-secondary">
    <i class="bi bi-info-circle-fill text-brand me-1"></i>
    Bukti transfer DP Anda sedang diproses oleh admin. Setelah diverifikasi, MUA akan menjalankan layanan sesuai jadwal.
  </div>

  <!-- Kartu Pesanan 1: Siap Pelunasan -->
  <div class="card card-custom shadow-sm p-4 mb-3">
    <div class="d-flex justify-content-between align-items-start mb-3 border-bottom pb-3">
      <div>
        <span class="text-muted small">No. Pesanan: #ORD-202611-001</span>
        <h5 class="fw-bold text-brand mb-0 mt-1">Paket 1 · Rias Standar</h5>
      </div>
      <span class="badge bg-primary text-white px-3 py-2 small">Layanan Selesai</span>
    </div>

    <div class="row g-2 small mb-3">
      <div class="col-sm-6 text-muted">Perias: <strong class="text-dark">MUA Sarah</strong></div>
      <div class="col-sm-6 text-muted">Jadwal: <strong class="text-dark">20 November 2026</strong></div>
      <div class="col-sm-6 text-muted">Total: <strong class="text-dark">Rp 750.000</strong></div>
      <div class="col-sm-6 text-muted">DP Terbayar: <span class="text-success fw-bold">Rp 250.000 (Lunas)</span></div>
      <div class="col-sm-12 text-muted mt-2">Sisa Pelunasan: <span class="text-danger fw-bold fs-6">Rp 500.000</span></div>
    </div>

    <div class="d-flex justify-content-end gap-2 pt-2 border-top">
      <a href="{{ route('pelunasan', ['id' => 1]) }}" class="btn btn-custom btn-sm px-4">
        Bayar Pelunasan Sekarang
      </a>
    </div>
  </div>

  <!-- Kartu Pesanan 2: Menunggu Verifikasi DP -->
  <div class="card card-custom shadow-sm p-4 mb-3">
    <div class="d-flex justify-content-between align-items-start mb-3 border-bottom pb-3">
      <div>
        <span class="text-muted small">No. Pesanan: #ORD-202611-002</span>
        <h5 class="fw-bold text-brand mb-0 mt-1">Paket 2 · Rias & Tata Rambut</h5>
      </div>
      <span class="badge bg-warning text-dark px-3 py-2 small">Menunggu Verifikasi DP</span>
    </div>

    <div class="row g-2 small mb-3">
      <div class="col-sm-6 text-muted">Perias: <strong class="text-dark">MUA Bella</strong></div>
      <div class="col-sm-6 text-muted">Jadwal: <strong class="text-dark">28 November 2026</strong></div>
      <div class="col-sm-6 text-muted">DP Ditransfer: <strong class="text-dark">Rp 500.000</strong></div>
      <div class="col-sm-6 text-muted">Status Bukti: <span class="text-secondary fw-semibold">Menunggu Cek Admin</span></div>
    </div>
  </div>

  <!-- Kartu Pesanan 3: Selesai & Lunas -->
  <div class="card card-custom shadow-sm p-4 mb-3" style="background-color: #fafafa;">
    <div class="d-flex justify-content-between align-items-start mb-3 border-bottom pb-3">
      <div>
        <span class="text-muted small">No. Pesanan: #ORD-202610-098</span>
        <h5 class="fw-bold text-muted mb-0 mt-1">Paket Komplit</h5>
      </div>
      <span class="badge bg-success text-white px-3 py-2 small">Selesai & Lunas</span>
    </div>

    <div class="row g-2 small">
      <div class="col-sm-6 text-muted">Perias: <span class="text-dark">MUA Cindy</span></div>
      <div class="col-sm-6 text-muted">Tanggal: <span class="text-dark">10 Oktober 2026</span></div>
      <div class="col-sm-12 text-success fw-semibold mt-1"><i class="bi bi-check-circle me-1"></i> Seluruh pembayaran dan layanan telah tuntas.</div>
    </div>
  </div>

</div>
@endsection
