@extends('layouts.app')

@section('title', 'Atur Jadwal - SIPERI')

@section('content')
@php
  $fallbackPakets = [
      1 => ['nama' => 'Paket 1 · Rias Pengantin Standar', 'harga' => 750000],
      2 => ['nama' => 'Paket 2 · Rias & Tata Rambut / Hijab', 'harga' => 1500000],
      3 => ['nama' => 'Paket Komplit · Semua Kebutuhan Resepsi', 'harga' => 3500000],
  ];
  $selectedPaketId = $paket?->id ?? (int) request('paket_id', 1);
  $paketLabel = $paket
      ? $paket->nama_paket.' · '.$paket->deskripsi
      : ($fallbackPakets[$selectedPaketId]['nama'] ?? 'Paket 1 · Rias Pengantin Standar');
  $paketHarga = $paket?->harga ?? ($fallbackPakets[$selectedPaketId]['harga'] ?? 750000);
  $muaLabel = $mua?->nama_mua ?? request('mua_nama', 'MUA Sarah');
@endphp

<div class="container py-5 d-flex justify-content-center">
  <!-- Card Formulir Pemesanan Sederhana ala login_admin -->
  <div class="card card-custom shadow-sm p-4 w-100" style="max-width: 480px;">
    
    <div class="text-center mb-4">
      <h4 class="fw-bold text-brand mb-1">Atur Jadwal Acara</h4>
      <p class="text-muted small mb-0">Langkah 3: Lengkapi jadwal dan detail acara Anda</p>
    </div>

    @if (! session()->has('pelanggan_id'))
      <div class="alert alert-warning small py-2 mb-3">
        Anda belum masuk sebagai Pelanggan. Silakan <a href="{{ route('login_pelanggan') }}" class="fw-semibold text-decoration-none" style="color: #633a3a;">masuk di sini</a> terlebih dahulu.
      </div>
    @endif

    @if ($errors->any())
      <div class="alert alert-danger small py-2 mb-3">{{ $errors->first() }}</div>
    @endif

    <form action="{{ ($paket && $mua) ? route('pesanan.simpan') : route('bayar_dp') }}" method="{{ ($paket && $mua) ? 'POST' : 'GET' }}">
      @if ($paket && $mua)
        @csrf
        <input type="hidden" name="pelanggan_id" value="{{ session('pelanggan_id') }}">
        <input type="hidden" name="paket_id" value="{{ $paket->id }}">
        <input type="hidden" name="mua_id" value="{{ $mua->id }}">
      @endif

      <!-- Ringkasan Singkat Pilihan -->
      <div class="p-3 mb-3 rounded-2" style="background-color: #ede8dc; border: 1px solid #e0d8c8;">
        <div class="d-flex justify-content-between small mb-1">
          <span class="text-secondary">Paket:</span>
          <strong class="text-dark">{{ $paketLabel }}</strong>
        </div>
        <div class="d-flex justify-content-between small">
          <span class="text-secondary">MUA:</span>
          <strong class="text-dark">{{ $muaLabel }}</strong>
        </div>
      </div>

      <!-- Pilih Tanggal -->
      <div class="mb-3">
        <label for="tanggal" class="form-label small fw-semibold">Pilih Tanggal Acara:</label>
        <input type="date" class="form-control" id="tanggal" name="tanggal" value="{{ old('tanggal') }}" required>
      </div>

      <!-- Pilih Jam -->
      <div class="mb-3">
        <label for="jam" class="form-label small fw-semibold">Pilih Jam / Sesi:</label>
        <select class="form-select" id="jam" name="jam" required>
          <option value="" disabled @selected(! old('jam'))>-- Pilih Jam --</option>
          <option value="08.00-10.00" @selected(old('jam') === '08.00-10.00')>08.00 - 10.00 WIB (Pagi)</option>
          <option value="10.00-12.00" @selected(old('jam') === '10.00-12.00')>10.00 - 12.00 WIB (Siang)</option>
          <option value="13.00-15.00" @selected(old('jam') === '13.00-15.00')>13.00 - 15.00 WIB (Siang)</option>
          <option value="15.00-17.00" @selected(old('jam') === '15.00-17.00')>15.00 - 17.00 WIB (Sore)</option>
        </select>
      </div>

      <!-- Lokasi Acara -->
      <div class="mb-3">
        <label for="lokasi" class="form-label small fw-semibold">Lokasi Acara:</label>
        <input type="text" class="form-control" id="lokasi" name="lokasi" value="{{ old('lokasi') }}" placeholder="Masukkan alamat lengkap acara" required>
      </div>

      <!-- Catatan Opsional -->
      <div class="mb-3">
        <label for="catatan" class="form-label small fw-semibold">Catatan Tambahan (Opsional):</label>
        <input type="text" class="form-control" id="catatan" name="catatan" value="{{ old('catatan') }}" placeholder="Contoh: request warna tema rias">
      </div>

      <!-- Total Harga -->
      <div class="d-flex align-items-center justify-content-between my-4 pt-3 border-top">
        <span class="fw-semibold text-secondary">Total Biaya:</span>
        <span class="fs-4 fw-bold text-brand">Rp {{ number_format($paketHarga, 0, ',', '.') }}</span>
      </div>

      <!-- Tombol Submit -->
      <button type="submit" class="btn btn-custom w-100 py-2 fw-semibold">
        Konfirmasi Pesanan
      </button>

      <div class="text-center mt-3">
        <a href="{{ route('pilih-mua', ['paket_id' => $selectedPaketId]) }}" class="small text-decoration-none fw-semibold" style="color: #633a3a;">
          <i class="bi bi-arrow-left"></i> Kembali Pilih MUA
        </a>
      </div>
    </form>

  </div>
</div>
@endsection
