@extends('layouts.app')

@section('title', 'Beranda - SIPERI')

@section('content')
  <div class="container py-5" style="max-width: 1000px;">

  @if (session('success'))
    <div class="alert alert-success small py-2 mb-4">{{ session('success') }}</div>
  @endif

  <!-- Header Sederhana -->
    <div class="text-center mb-5">
      <h2 class="fw-bold text-brand mb-1">Pilihan Paket Rias</h2>
      <p class="text-muted small mb-0">Pilih paket yang sesuai dengan kebutuhan acara pernikahan Anda</p>
    </div>

    <!-- 3 Kartu Paket (Sesuai Tampilan Bersih) -->
    <div id="paket" class="row g-4 justify-content-center">

      @if (isset($pakets) && $pakets->isNotEmpty())
        @foreach ($pakets as $paket)
          <div class="col-md-4">
            <div class="card card-custom shadow-sm p-4 h-100 text-center d-flex flex-column justify-content-between">
              <div>
                <h5 class="fw-bold text-brand mb-1">{{ $paket->nama_paket }}</h5>
                <p class="text-muted small mb-3">{{ $paket->deskripsi }}</p>
                <div class="fs-4 fw-bold text-brand mb-3">Rp {{ number_format($paket->harga, 0, ',', '.') }}</div>
                <p class="text-secondary small mb-4" style="line-height: 1.6;">
                  {{ $paket->detail ?: $paket->deskripsi }}
                </p>
              </div>
              <div>
                <a href="{{ session()->has('pelanggan_id') ? route('pilih-mua', ['paket_id' => $paket->id]) : route('login_pelanggan') }}"
                  class="btn btn-outline-custom w-100 py-2">
                  Pilih {{ $paket->nama_paket }}
                </a>
              </div>
            </div>
          </div>
        @endforeach
      @else
        <!-- Paket 1 -->
        <div class="col-md-4">
          <div class="card card-custom shadow-sm p-4 h-100 text-center d-flex flex-column justify-content-between">
            <div>
              <h5 class="fw-bold text-brand mb-1">Paket 1</h5>
              <p class="text-muted small mb-3">Rias Pengantin Standar</p>
              <div class="fs-4 fw-bold text-brand mb-3">Rp 750.000</div>
              <p class="text-secondary small mb-4" style="line-height: 1.6;">
                Termasuk makeup oleh MUA pilihan, touch up saat acara, dan konsultasi gaya rias.
              </p>
            </div>
            <div>
              <a href="{{ session()->has('pelanggan_id') ? route('pilih-mua', ['paket_id' => 1]) : route('login_pelanggan') }}"
                class="btn btn-outline-custom w-100 py-2">
                Pilih Paket 1
              </a>
            </div>
          </div>
        </div>

        <!-- Paket 2 -->
        <div class="col-md-4">
          <div class="card card-custom shadow-sm p-4 h-100 text-center d-flex flex-column justify-content-between">
            <div>
              <h5 class="fw-bold text-brand mb-1">Paket 2</h5>
              <p class="text-muted small mb-3">Rias & Tata Rambut / Hijab</p>
              <div class="fs-4 fw-bold text-brand mb-3">Rp 1.500.000</div>
              <p class="text-secondary small mb-4" style="line-height: 1.6;">
                Makeup lengkap oleh MUA pilihan, penataan rambut/hijab stylist, dan sewa aksesoris.
              </p>
            </div>
            <div>
              <a href="{{ session()->has('pelanggan_id') ? route('pilih-mua', ['paket_id' => 2]) : route('login_pelanggan') }}"
                class="btn btn-outline-custom w-100 py-2">
                Pilih Paket 2
              </a>
            </div>
          </div>
        </div>

        <!-- Paket Komplit -->
        <div class="col-md-4">
          <div class="card card-custom shadow-sm p-4 h-100 text-center d-flex flex-column justify-content-between">
            <div>
              <h5 class="fw-bold text-brand mb-1">Paket Komplit</h5>
              <p class="text-muted small mb-3">Semua Kebutuhan Resepsi</p>
              <div class="fs-4 fw-bold text-brand mb-3">Rp 3.500.000</div>
              <p class="text-secondary small mb-4" style="line-height: 1.6;">
                Rias lengkap pengantin & orang tua, gaun pengantin, tata rias hijab/hairdo, serta dekorasi panggung.
              </p>
            </div>
            <div>
              <a href="{{ session()->has('pelanggan_id') ? route('pilih-mua', ['paket_id' => 3]) : route('login_pelanggan') }}"
                class="btn btn-outline-custom w-100 py-2">
                Pilih Paket Komplit
              </a>
            </div>
          </div>
        </div>
      @endif

    </div>

  </div>
@endsection