@extends('layouts.app')

@section('title', 'Pilih MUA - SIPERI')

@section('content')
<div class="container py-5">
  <!-- Judul Halaman Sederhana -->
  <div class="text-center mb-5">
    <h3 class="fw-bold text-brand mb-1">Pilih MUA</h3>
    <p class="text-muted small">Langkah 2: Pilih Make Up Artist favorit untuk acara Anda</p>
  </div>

  <!-- Daftar Kartu MUA -->
  <div class="row g-4 justify-content-center" style="max-width: 960px; margin: 0 auto;">
    @if (isset($muas) && $muas->isNotEmpty())
      @foreach ($muas as $mua)
        <div class="col-md-4">
          <div class="card card-custom shadow-sm p-4 text-center h-100 d-flex flex-column justify-content-between">
            <div>
              <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px; background-color: #ede8dc; color: #633a3a;">
                <i class="bi bi-person-fill fs-1"></i>
              </div>
              <h5 class="fw-bold text-brand mb-1">{{ $mua->nama_mua }}</h5>
              <p class="text-muted small mb-2">{{ $mua->spesialisasi }}</p>
              <span class="badge bg-light text-secondary border small mb-4">{{ $mua->pengalaman }} Pengalaman</span>
            </div>
            <div>
              <a href="{{ route('atur-jadwal', ['paket_id' => $paketId ?? request('paket_id', 1), 'mua_id' => $mua->id]) }}" class="btn btn-custom w-100 py-2">Pilih MUA</a>
            </div>
          </div>
        </div>
      @endforeach
    @else
      <!-- MUA 1 -->
      <div class="col-md-4">
        <div class="card card-custom shadow-sm p-4 text-center h-100 d-flex flex-column justify-content-between">
          <div>
            <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px; background-color: #ede8dc; color: #633a3a;">
              <i class="bi bi-person-fill fs-1"></i>
            </div>
            <h5 class="fw-bold text-brand mb-1">MUA Sarah</h5>
            <p class="text-muted small mb-2">Natural Glam & Hijab Bride</p>
            <span class="badge bg-light text-secondary border small mb-4">5 Tahun Pengalaman</span>
          </div>
          <div>
            <a href="{{ route('atur-jadwal', ['paket_id' => $paketId ?? request('paket_id', 1), 'mua_nama' => 'MUA Sarah']) }}" class="btn btn-custom w-100 py-2">Pilih MUA</a>
          </div>
        </div>
      </div>

      <!-- MUA 2 -->
      <div class="col-md-4">
        <div class="card card-custom shadow-sm p-4 text-center h-100 d-flex flex-column justify-content-between">
          <div>
            <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px; background-color: #ede8dc; color: #633a3a;">
              <i class="bi bi-person-fill fs-1"></i>
            </div>
            <h5 class="fw-bold text-brand mb-1">MUA Bella</h5>
            <p class="text-muted small mb-2">Adat Jawa, Sunda & Tradisional</p>
            <span class="badge bg-light text-secondary border small mb-4">7 Tahun Pengalaman</span>
          </div>
          <div>
            <a href="{{ route('atur-jadwal', ['paket_id' => $paketId ?? request('paket_id', 1), 'mua_nama' => 'MUA Bella']) }}" class="btn btn-custom w-100 py-2">Pilih MUA</a>
          </div>
        </div>
      </div>

      <!-- MUA 3 -->
      <div class="col-md-4">
        <div class="card card-custom shadow-sm p-4 text-center h-100 d-flex flex-column justify-content-between">
          <div>
            <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px; background-color: #ede8dc; color: #633a3a;">
              <i class="bi bi-person-fill fs-1"></i>
            </div>
            <h5 class="fw-bold text-brand mb-1">MUA Cindy</h5>
            <p class="text-muted small mb-2">Modern Western & Soft Glow</p>
            <span class="badge bg-light text-secondary border small mb-4">4 Tahun Pengalaman</span>
          </div>
          <div>
            <a href="{{ route('atur-jadwal', ['paket_id' => $paketId ?? request('paket_id', 1), 'mua_nama' => 'MUA Cindy']) }}" class="btn btn-custom w-100 py-2">Pilih MUA</a>
          </div>
        </div>
      </div>
    @endif
  </div>

  <!-- Tombol Kembali Sederhana -->
  <div class="text-center mt-5">
    <a href="{{ route('beranda') }}" class="small text-decoration-none fw-semibold" style="color: #633a3a;">
      <i class="bi bi-arrow-left"></i> Kembali ke Pilihan Paket
    </a>
  </div>
</div>
@endsection
