@extends('layouts.app')

@section('title', 'Dashboard MUA - SIPERI')

@section('content')
<div class="container py-4 py-lg-5" style="max-width: 960px;">
  
  <!-- Header MUA Sederhana -->
  <div class="d-flex align-items-center justify-content-between mb-4">
    <div>
      <h4 class="fw-bold text-brand mb-0">Jadwal & Tugas MUA</h4>
      <p class="text-muted small mb-0">Kelola ketersediaan hari libur dan pesanan rias Anda</p>
    </div>
    <a href="{{ route('login_mua') }}" class="btn btn-outline-danger btn-sm">Keluar</a>
  </div>

  <div class="row g-4">
    <!-- Kolom Kiri: Atur Hari Libur -->
    <div class="col-md-5">
      <div class="card card-custom shadow-sm p-4">
        <h6 class="fw-bold text-brand mb-1">
          <i class="bi bi-calendar-x me-1"></i> Atur Hari Libur
        </h6>
        <p class="text-muted small mb-3">Tentukan tanggal saat Anda berhalangan menerima pesanan rias.</p>

        <form action="#" method="POST">
          @csrf
          <div class="mb-3">
            <label for="tgl_libur" class="form-label small fw-semibold">Pilih Tanggal Libur:</label>
            <input type="date" class="form-control form-control-sm" id="tgl_libur" required>
          </div>
          <div class="mb-3">
            <label for="alasan" class="form-label small fw-semibold">Keterangan / Alasan:</label>
            <input type="text" class="form-control form-control-sm" id="alasan" placeholder="Contoh: Acara keluarga / istirahat">
          </div>
          <button type="button" class="btn btn-custom btn-sm w-100 py-2">
            Simpan Hari Libur
          </button>
        </form>

        <hr class="my-3 text-muted">

        <span class="fw-bold small text-secondary d-block mb-2">Daftar Libur Anda:</span>
        <div class="d-flex flex-column gap-2">
          <div class="d-flex justify-content-between align-items-center p-2 rounded bg-light border small">
            <div>
              <strong>21 Nov 2026</strong>
              <div class="text-muted" style="font-size: 0.75rem;">Acara Pribadi</div>
            </div>
            <button class="btn btn-sm btn-outline-danger py-0 px-2" style="font-size: 0.75rem;">Hapus</button>
          </div>
          <div class="d-flex justify-content-between align-items-center p-2 rounded bg-light border small">
            <div>
              <strong>22 Nov 2026</strong>
              <div class="text-muted" style="font-size: 0.75rem;">Acara Pribadi</div>
            </div>
            <button class="btn btn-sm btn-outline-danger py-0 px-2" style="font-size: 0.75rem;">Hapus</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Kolom Kanan: Jadwal Pesanan Masuk -->
    <div class="col-md-7">
      <div class="card card-custom shadow-sm p-4">
        <h6 class="fw-bold text-brand mb-1">
          <i class="bi bi-calendar-check me-1"></i> Jadwal Pesanan Masuk
        </h6>
        <p class="text-muted small mb-3">Daftar pesanan aktif yang telah terkonfirmasi oleh Admin.</p>

        <!-- Pesanan 1 (Aktif) -->
        <div class="p-3 mb-3 rounded border bg-light">
          <div class="d-flex justify-content-between align-items-start mb-2">
            <div>
              <span class="badge bg-success small">Terkonfirmasi</span>
              <h6 class="fw-bold text-dark mt-1 mb-0">Rias Pengantin Standar</h6>
            </div>
            <span class="small text-muted fw-semibold">Jumat, 20 Nov 2026</span>
          </div>

          <div class="small text-secondary mb-3" style="line-height: 1.8;">
            <div>Jam: <strong>13.00 - 15.00 WIB</strong></div>
            <div>Pelanggan: <strong>Anisa Putri</strong> (0857-1234-567)</div>
            <div>Lokasi: Jl. Flamboyan No. 12, Kel. Sukamaju</div>
            <div class="text-muted fst-italic">Catatan: "Minta rias natural peach hijab"</div>
          </div>

          <div class="pt-2 border-top d-flex justify-content-end">
            <button type="button" class="btn btn-custom btn-sm px-3" onclick="alert('Pesanan telah ditandai selesai.');">
              <i class="bi bi-check2-circle me-1"></i> Tandai Layanan Selesai
            </button>
          </div>
        </div>

        <!-- Pesanan 2 (Selesai) -->
        <div class="p-3 rounded border" style="background-color: #fafafa;">
          <div class="d-flex justify-content-between align-items-start mb-1">
            <div>
              <span class="badge bg-secondary small">Layanan Telah Selesai</span>
              <h6 class="fw-semibold text-muted mt-1 mb-0">Paket 2 · Rias & Tata Rambut</h6>
            </div>
            <span class="small text-muted">05 Nov 2026</span>
          </div>
          <p class="small text-muted mb-0 mt-2">Pelanggan telah melunasi pembayaran.</p>
        </div>

      </div>
    </div>
  </div>

</div>
@endsection
