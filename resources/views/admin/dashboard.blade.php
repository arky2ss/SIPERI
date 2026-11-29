@extends('layouts.app')

@section('title', 'Dashboard Admin - SIPERI')

@section('content')
<div class="container py-4 py-lg-5" style="max-width: 960px;">
  
  <!-- Header Admin -->
  <div class="d-flex align-items-center justify-content-between mb-4">
    <div>
      <h4 class="fw-bold text-brand mb-0">Panel Admin SIPERI</h4>
      <p class="text-muted small mb-0">Verifikasi bukti pembayaran, kelola paket, MUA, dan pendapatan</p>
    </div>
    <a href="{{ route('login_admin') }}" class="btn btn-outline-danger btn-sm">Keluar</a>
  </div>

  <!-- Statistik Sederhana -->
  <div class="row g-3 mb-4">
    <div class="col-sm-4">
      <div class="card card-custom shadow-sm p-3 text-center">
        <span class="text-muted small">Total Pesanan</span>
        <h4 class="fw-bold text-dark my-1">24</h4>
      </div>
    </div>
    <div class="col-sm-4">
      <div class="card card-custom shadow-sm p-3 text-center">
        <span class="text-muted small">Perlu Verifikasi</span>
        <h4 class="fw-bold text-warning my-1">2</h4>
      </div>
    </div>
    <div class="col-sm-4">
      <div class="card card-custom shadow-sm p-3 text-center">
        <span class="text-muted small">Total Pendapatan</span>
        <h4 class="fw-bold text-brand my-1">Rp 28.500.000</h4>
      </div>
    </div>
  </div>

  <!-- Nav Tabs Sederhana -->
  <ul class="nav nav-tabs mb-4" id="adminTab" role="tablist">
    <li class="nav-item">
      <button class="nav-link active small fw-semibold text-brand" id="verifikasi-tab" data-bs-toggle="tab" data-bs-target="#verifikasi" type="button">
        Verifikasi Pembayaran (2)
      </button>
    </li>
    <li class="nav-item">
      <button class="nav-link small fw-semibold text-secondary" id="paket-tab" data-bs-toggle="tab" data-bs-target="#paket" type="button">
        Kelola Paket
      </button>
    </li>
    <li class="nav-item">
      <button class="nav-link small fw-semibold text-secondary" id="mua-tab" data-bs-toggle="tab" data-bs-target="#mua" type="button">
        Data MUA
      </button>
    </li>
    <li class="nav-item">
      <button class="nav-link small fw-semibold text-secondary" id="laporan-tab" data-bs-toggle="tab" data-bs-target="#laporan" type="button">
        Laporan Pendapatan
      </button>
    </li>
  </ul>

  <!-- Tab Content -->
  <div class="tab-content" id="adminTabContent">
    
    <!-- 1. Verifikasi -->
    <div class="tab-pane fade show active" id="verifikasi" role="tabpanel">
      <div class="card card-custom shadow-sm p-4">
        <h6 class="fw-bold text-brand mb-3">Daftar Bukti Pembayaran Menunggu Konfirmasi</h6>
        <div class="table-responsive">
          <table class="table table-hover align-middle small mb-0">
            <thead class="table-light">
              <tr>
                <th>No. Pesanan</th>
                <th>Pelanggan</th>
                <th>Paket</th>
                <th>Tipe Bayar</th>
                <th>Nominal</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td><strong>#ORD-002</strong></td>
                <td>Rina Melati</td>
                <td>Paket 2 (MUA Bella)</td>
                <td><span class="badge bg-warning text-dark">DP (30%)</span></td>
                <td class="fw-bold">Rp 500.000</td>
                <td>
                  <button class="btn btn-success btn-sm py-1 px-2" style="font-size: 0.78rem;">Konfirmasi</button>
                  <button class="btn btn-outline-danger btn-sm py-1 px-2" style="font-size: 0.78rem;">Tolak</button>
                </td>
              </tr>
              <tr>
                <td><strong>#ORD-001</strong></td>
                <td>Anisa Putri</td>
                <td>Paket 1 (MUA Sarah)</td>
                <td><span class="badge bg-info text-dark">Pelunasan</span></td>
                <td class="fw-bold">Rp 500.000</td>
                <td>
                  <button class="btn btn-success btn-sm py-1 px-2" style="font-size: 0.78rem;">Konfirmasi</button>
                  <button class="btn btn-outline-danger btn-sm py-1 px-2" style="font-size: 0.78rem;">Tolak</button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- 2. Paket -->
    <div class="tab-pane fade" id="paket" role="tabpanel">
      <div class="card card-custom shadow-sm p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h6 class="fw-bold text-brand mb-0">Daftar Paket & Harga</h6>
          <button class="btn btn-custom btn-sm">+ Tambah Paket</button>
        </div>
        <div class="table-responsive">
          <table class="table table-hover align-middle small mb-0">
            <thead class="table-light">
              <tr>
                <th>Nama Paket</th>
                <th>Harga</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td><strong>Paket 1</strong> - Rias Pengantin Standar</td>
                <td class="fw-bold">Rp 750.000</td>
                <td><span class="badge bg-success">Aktif</span></td>
                <td>
                  <button class="btn btn-sm btn-outline-secondary py-0 px-2">Edit</button>
                </td>
              </tr>
              <tr>
                <td><strong>Paket 2</strong> - Rias & Tata Rambut</td>
                <td class="fw-bold">Rp 1.500.000</td>
                <td><span class="badge bg-success">Aktif</span></td>
                <td>
                  <button class="btn btn-sm btn-outline-secondary py-0 px-2">Edit</button>
                </td>
              </tr>
              <tr>
                <td><strong>Paket Komplit</strong> - Semua Kebutuhan Resepsi</td>
                <td class="fw-bold">Rp 3.500.000</td>
                <td><span class="badge bg-success">Aktif</span></td>
                <td>
                  <button class="btn btn-sm btn-outline-secondary py-0 px-2">Edit</button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- 3. MUA -->
    <div class="tab-pane fade" id="mua" role="tabpanel">
      <div class="card card-custom shadow-sm p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h6 class="fw-bold text-brand mb-0">Data Mitra MUA</h6>
          <button class="btn btn-custom btn-sm">+ Tambah MUA</button>
        </div>
        <div class="table-responsive">
          <table class="table table-hover align-middle small mb-0">
            <thead class="table-light">
              <tr>
                <th>Nama MUA</th>
                <th>Spesialisasi</th>
                <th>Kontak</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td><strong>MUA Sarah</strong></td>
                <td>Natural Glam & Hijab Bride</td>
                <td>0812-9988-7766</td>
                <td><span class="badge bg-success">Tersedia</span></td>
              </tr>
              <tr>
                <td><strong>MUA Bella</strong></td>
                <td>Adat Tradisional Jawa & Sunda</td>
                <td>0813-1122-3344</td>
                <td><span class="badge bg-warning text-dark">Libur</span></td>
              </tr>
              <tr>
                <td><strong>MUA Cindy</strong></td>
                <td>Western & Soft Glow</td>
                <td>0856-7788-9900</td>
                <td><span class="badge bg-success">Tersedia</span></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- 4. Laporan -->
    <div class="tab-pane fade" id="laporan" role="tabpanel">
      <div class="card card-custom shadow-sm p-4">
        <h6 class="fw-bold text-brand mb-3">Laporan Transaksi Pendapatan</h6>
        <div class="table-responsive">
          <table class="table table-bordered align-middle small mb-0">
            <thead class="table-light">
              <tr>
                <th>Tanggal</th>
                <th>No. Pesanan</th>
                <th>Pelanggan</th>
                <th>Paket</th>
                <th>Total Masuk</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>10 Nov 2026</td>
                <td>#ORD-098</td>
                <td>Dewi Sartika</td>
                <td>Paket Komplit</td>
                <td class="fw-bold text-success">Rp 3.500.000</td>
                <td><span class="badge bg-success">Lunas</span></td>
              </tr>
              <tr>
                <td>05 Nov 2026</td>
                <td>#ORD-095</td>
                <td>Maya Kusuma</td>
                <td>Paket 2</td>
                <td class="fw-bold text-success">Rp 1.500.000</td>
                <td><span class="badge bg-success">Lunas</span></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </div>

</div>
@endsection
