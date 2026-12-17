{{--
  Halaman Pilih MUA, langkah 2 pemesanan setelah pelanggan memilih paket.
  Data dari Controller: $muas (daftar MUA) dan $paketId (paket yang dipilih
  di beranda, diteruskan ke langkah berikutnya).
--}}
@extends('layouts.app')

@section('title', 'Pilih MUA - SIPERI')

@section('content')
<div class="container py-5">
  <div class="text-center mb-5">
    <h3 class="fw-bold text-brand mb-1">Pilih MUA</h3>
    <p class="text-muted small">Langkah 2: Pilih Make Up Artist favorit untuk acara Anda</p>
  </div>

  <div class="row g-4 justify-content-center" style="max-width: 960px; margin: 0 auto;">
    {{--
      Kartu MUA dari database: @foreach membuat satu kartu per MUA berisi foto
      (dari storage; jika tidak ada foto tampil ikon orang), nama, spesialisasi,
      dan pengalaman.
    --}}
    @if (isset($muas) && $muas->isNotEmpty())
      @foreach ($muas as $mua)
        <div class="col-md-4">
          <div class="card card-custom shadow-sm p-4 text-center h-100 d-flex flex-column justify-content-between">
            <div>
              @if ($mua->foto)
                <img src="{{ asset('storage/'.$mua->foto) }}" alt="{{ $mua->nama_mua }}"
                  class="rounded-circle mx-auto mb-3 d-block border"
                  style="width: 80px; height: 80px; object-fit: cover;">
              @else
                <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px; background-color: #ede8dc; color: #633a3a;">
                  <i class="bi bi-person-fill fs-1"></i>
                </div>
              @endif
              <h5 class="fw-bold text-brand mb-1">{{ $mua->nama_mua }}</h5>
              <p class="text-muted small mb-2">{{ $mua->spesialisasi }}</p>
              <span class="badge bg-light text-secondary border small mb-3">{{ $mua->pengalaman }} Pengalaman</span>

              <div class="mb-3">
                {{--
                  Tombol Portofolio membuka modal Bootstrap milik MUA ini; targetnya memakai
                  id MUA (modalPortofolio + id) supaya tiap MUA punya modalnya sendiri.
                  Modalnya sendiri dibuat di bagian bawah file ini.
                --}}
                <button type="button" class="btn btn-sm btn-outline-custom px-3" data-bs-toggle="modal" data-bs-target="#modalPortofolio{{ $mua->id }}">
                  <i class="bi bi-briefcase me-1"></i> Portofolio
                </button>
              </div>
            </div>
            <div>
              {{--
                Tombol Pilih MUA menuju route atur-jadwal (langkah 3) membawa paket_id
                dan mua_id. Jika $paketId tidak dikirim Controller, diambil dari query
                paket_id di URL, dan jika itu pun tidak ada dipakai nilai bawaan 1.
              --}}
              <a href="{{ route('atur-jadwal', ['paket_id' => $paketId ?? request('paket_id', 1), 'mua_id' => $mua->id]) }}" class="btn btn-custom w-100 py-2">Pilih MUA</a>
            </div>
          </div>
        </div>
      @endforeach
    {{--
      Cadangan jika data MUA dari database kosong: tiga MUA statis (Sarah, Bella,
      Cindy) yang ditulis di view; tombolnya membawa mua_nama, bukan mua_id.
    --}}
    @else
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

  <div class="text-center mt-5">
    {{--
      Link kembali ke beranda untuk mengganti pilihan paket.
    --}}
    <a href="{{ route('beranda') }}" class="small text-decoration-none fw-semibold" style="color: #633a3a;">
      <i class="bi bi-arrow-left"></i> Kembali ke Pilihan Paket
    </a>
  </div>
</div>

@if (isset($muas) && $muas->isNotEmpty())
  @foreach ($muas as $mua)
    {{--
      Modal portofolio: dibuat satu per MUA lewat @foreach di bawah daftar kartu,
      id-nya disamakan dengan target tombol Portofolio di kartu MUA tersebut.
      Isinya: catatan portofolio MUA, galeri foto pelanggan yang pernah dirias,
      dan riwayat pekerjaan yang sudah selesai.
    --}}
    <div class="modal fade" id="modalPortofolio{{ $mua->id }}" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h6 class="modal-title fw-bold text-brand">Portofolio {{ $mua->nama_mua }}</h6>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body small">
            <div class="mb-3">
              <div class="fw-semibold text-brand mb-1">Catatan Portofolio</div>
              @if ($mua->portofolio)
                <p class="text-secondary mb-0" style="white-space: pre-line;">{{ $mua->portofolio }}</p>
              @else
                <p class="text-muted mb-0">MUA belum menambahkan catatan portofolio.</p>
              @endif
            </div>

            <hr class="my-3">

            <div class="mb-3">
              {{--
                Galeri portofolio MUA: judul menampilkan jumlah foto (count relasi
                portofolios), lalu @foreach menampilkan tiap foto dari storage beserta
                keterangannya jika ada; jika kosong tampil teks pemberitahuan.
              --}}
              <div class="fw-semibold text-brand mb-2">Galeri Pelanggan yang Pernah Dirias ({{ $mua->portofolios->count() }})</div>
              @if ($mua->portofolios->isNotEmpty())
                <div class="row g-2">
                  @foreach ($mua->portofolios as $item)
                    <div class="col-6">
                      <div class="border rounded p-1 bg-light text-center">
                        <a href="{{ asset('storage/'.$item->foto) }}" target="_blank" title="Klik untuk lihat gambar full">
                          <img src="{{ asset('storage/'.$item->foto) }}" alt="{{ $item->keterangan ?? 'Hasil Rias' }}"
                            class="rounded w-100" style="height: 180px; object-fit: contain; background-color: #f8f9fa;">
                        </a>
                        @if ($item->keterangan)
                          <div class="text-muted mt-1 px-1" style="font-size: 0.75rem;">{{ $item->keterangan }}</div>
                        @endif
                      </div>
                    </div>
                  @endforeach
                </div>
              @else
                <p class="text-muted mb-0">MUA belum mengunggah foto hasil rias pelanggan.</p>
              @endif
            </div>

            <hr class="my-3">

            <div>
              {{--
                Riwayat pekerjaan: @foreach atas relasi pesanans milik MUA yang sudah
                selesai. Nama paket memakai operator ?-> (aman jika relasi paket kosong)
                dan tanggal acara diformat Carbon translatedFormat menjadi format Indonesia.
              --}}
              <div class="fw-semibold text-brand mb-1">Riwayat Pekerjaan Selesai ({{ $mua->pesanans->count() }})</div>
              @if ($mua->pesanans->isNotEmpty())
                <ul class="ps-3 mb-0 text-secondary">
                  @foreach ($mua->pesanans as $riwayat)
                    <li class="mb-1">
                      <strong>{{ $riwayat->paket?->nama_paket ?? 'Paket Rias' }}</strong>
                      — {{ \Carbon\Carbon::parse($riwayat->tanggal_acara)->translatedFormat('d M Y') }}
                    </li>
                  @endforeach
                </ul>
              @else
                <p class="text-muted mb-0">Belum ada riwayat pekerjaan selesai.</p>
              @endif
            </div>
          </div>
          {{--
            Kaki modal: tombol Tutup menutup modal (data-bs-dismiss), sedangkan tombol
            Pilih langsung menuju atur-jadwal dengan paket_id dan mua_id MUA ini.
          --}}
          <div class="modal-footer">
            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
            <a href="{{ route('atur-jadwal', ['paket_id' => $paketId ?? request('paket_id', 1), 'mua_id' => $mua->id]) }}" class="btn btn-sm btn-custom">Pilih {{ $mua->nama_mua }}</a>
          </div>
        </div>
      </div>
    </div>
  @endforeach
@endif
@endsection
