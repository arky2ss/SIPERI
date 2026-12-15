@extends('layouts.app')

@section('title', 'Beranda - SIPERI')

@section('content')
  <div class="container py-5" style="max-width: 1000px;">

  @if (session('success'))
    <div class="alert alert-success small py-2 mb-4">{{ session('success') }}</div>
  @endif

    <div class="card card-custom shadow-sm mb-5 overflow-hidden text-center">
      <img src="{{ asset('images/banner-siperi.webp') }}" alt="Selamat Datang di Website SIPERI"
        class="w-100" style="display: block; object-fit: cover;">
      <div class="p-4">
        <h2 class="visually-hidden">Selamat Datang di Website SIPERI</h2>
        <p class="text-muted small mb-0 mx-auto" style="max-width: 620px;">
          Sistem Informasi Pemesanan Paket Rias dan Resepsi Pernikahan. Temukan hasil riasan terbaik dari tim MUA profesional kami sebelum memilih paket acara Anda.
        </p>
      </div>
    </div>

    <div id="paket" class="text-center mb-4">
      <h2 class="fw-bold text-brand mb-1">Pilihan Paket Rias</h2>
      <p class="text-muted small mb-0">Pilih paket yang sesuai dengan kebutuhan acara pernikahan Anda</p>
    </div>

    <div class="row g-4 justify-content-center mb-5">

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


    @if (isset($galeris) && $galeris->isNotEmpty())
    <div class="text-center mb-4">
      <h2 class="fw-bold text-brand mb-1">Galeri Hasil Rias</h2>
      <p class="text-muted small mb-0">Hasil riasan terbaik dari tim MUA profesional kami</p>
    </div>

    <div class="card card-custom shadow-sm p-4 p-md-5 mb-5 text-center">
        <div class="row g-3 justify-content-center ">
          @foreach ($galeris as $galeri)
            <div class="col-6 col-md-3">
              <div class="border rounded bg-light p-2 h-100">
                <a href="{{ asset('storage/'.$galeri->foto) }}" target="_blank" title="Klik untuk lihat gambar full">
                  <img src="{{ asset('storage/'.$galeri->foto) }}" alt="{{ $galeri->keterangan ?? 'Hasil Rias SIPERI' }}"
                    class="rounded w-100" style="height: 200px; object-fit: contain; background-color: #f8f9fa;">
                </a>
                @if ($galeri->keterangan)
                  <div class="small text-secondary mt-2">{{ $galeri->keterangan }}</div>
                @endif
              </div>
            </div>
          @endforeach
        </div>
    </div>
    @endif

  </div>
@endsection
