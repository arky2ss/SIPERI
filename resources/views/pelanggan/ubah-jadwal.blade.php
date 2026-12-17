@extends('layouts.app')

@section('title', 'Ubah Jadwal Pesanan - SIPERI')

@section('content')
<div class="container py-5" style="max-width: 640px;">
  <div class="card card-custom shadow-sm p-4 p-md-5">
    <h3 class="fw-bold text-brand mb-1">Ubah Jadwal Pesanan</h3>
    <p class="text-muted small mb-4">Geser tanggal, jam, atau lokasi acara pesanan Anda.</p>

    @if ($errors->any())
      <div class="alert alert-danger small py-2 mb-4">
        <ul class="mb-0 ps-3">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <div class="p-3 mb-3 rounded-2" style="background-color: #ede8dc; border: 1px solid #e0d8c8;">
      <div class="d-flex justify-content-between small mb-1">
        <span class="text-secondary">No. Pesanan:</span>
        <strong class="text-dark">{{ $pesanan->no_pesanan }}</strong>
      </div>
      <div class="d-flex justify-content-between small mb-1">
        <span class="text-secondary">Paket:</span>
        <strong class="text-dark">{{ $pesanan->paket?->nama_paket ?? 'Paket Rias' }}</strong>
      </div>
      <div class="d-flex justify-content-between small">
        <span class="text-secondary">MUA:</span>
        <strong class="text-dark">{{ $pesanan->mua?->nama_mua ?? '-' }}</strong>
      </div>
    </div>

    <form action="{{ route('pesanan.simpan_ubah_jadwal', $pesanan->id) }}" method="POST">
      @csrf

      <div class="mb-3">
        <label for="tanggal" class="form-label small fw-semibold">Pilih Tanggal Acara:</label>
        <input type="date" class="form-control" id="tanggal" name="tanggal"
          value="{{ old('tanggal', \Carbon\Carbon::parse($pesanan->tanggal_acara)->format('Y-m-d')) }}" required>
      </div>

      <div class="mb-3">
        <label for="jam" class="form-label small fw-semibold">Pilih Jam / Sesi:</label>
        <select class="form-select" id="jam" name="jam" required>
          @foreach (['08.00-10.00' => '08.00 - 10.00 WIB (Pagi)', '10.00-12.00' => '10.00 - 12.00 WIB (Siang)', '13.00-15.00' => '13.00 - 15.00 WIB (Siang)', '15.00-17.00' => '15.00 - 17.00 WIB (Sore)'] as $value => $label)
            <option value="{{ $value }}" @selected(old('jam', $pesanan->jam_sesi) === $value)>{{ $label }}</option>
          @endforeach
        </select>
      </div>

      <div class="mb-3">
        <label for="lokasi" class="form-label small fw-semibold">Lokasi Acara:</label>
        <input type="text" class="form-control" id="lokasi" name="lokasi"
          value="{{ old('lokasi', $pesanan->lokasi_acara) }}" placeholder="Masukkan alamat lengkap acara" required>
      </div>

      <div class="mb-4">
        <label for="catatan" class="form-label small fw-semibold">Catatan Tambahan (Opsional):</label>
        <input type="text" class="form-control" id="catatan" name="catatan"
          value="{{ old('catatan', $pesanan->catatan) }}" placeholder="Contoh: request warna tema rias">
      </div>

      <button type="submit" class="btn btn-custom w-100 py-2 fw-semibold">
        Simpan Jadwal Baru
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
