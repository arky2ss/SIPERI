{{--
  Dashboard MUA: mengelola foto dan portofolio, hari libur, serta jadwal
  pesanan masuk. Data dari Controller: $mua yang sedang login, $portofolios
  (foto hasil rias), $liburs (hari libur), dan $pesanans (pesanan untuk MUA
  ini). Nama MUA pada judul memakai ?-> dan ?? agar aman jika belum login.
--}}
@extends('layouts.app')

@section('title', 'Dashboard MUA - SIPERI')

@section('content')
<div class="container py-4 py-lg-5" style="max-width: 960px;">
  
  <div class="d-flex align-items-center justify-content-between mb-4">
    <div>
      <h4 class="fw-bold text-brand mb-0">Jadwal & Tugas {{ $mua?->nama_mua ?? 'MUA' }}</h4>
      <p class="text-muted small mb-0">Kelola ketersediaan hari libur dan pesanan rias Anda</p>
    </div>
    {{--
      Tombol Keluar: form method POST ke route logout dengan token @csrf
      (logout tidak memakai link GET biasa).
    --}}
    <form action="{{ route('logout') }}" method="POST">
      @csrf
      <button type="submit" class="btn btn-outline-danger btn-sm">Keluar</button>
    </form>
  </div>

  {{--
    Peringatan jika halaman dibuka tanpa login sebagai MUA, dengan link ke
    halaman login_mua.
  --}}
  @if (! ($mua ?? null))
    <div class="alert alert-warning small py-2 mb-3">
      Anda belum login sebagai MUA. Silakan <a href="{{ route('login_mua') }}" class="fw-semibold text-decoration-none" style="color: #633a3a;">masuk di sini</a> terlebih dahulu.
    </div>
  @endif

  {{--
    Pesan kilat sukses dari session setelah aksi MUA berhasil, dan di bawahnya
    pesan error validasi pertama jika ada isian yang tidak lolos.
  --}}
  @if (session('success'))
    <div class="alert alert-success small py-2 mb-3">{{ session('success') }}</div>
  @endif

  @if ($errors->any())
    <div class="alert alert-danger small py-2 mb-3">{{ $errors->first() }}</div>
  @endif

  <div class="row g-4">
    {{--
      Kolom kiri dashboard: kartu Foto & Portofolio MUA dan kartu Atur Hari
      Libur. Kolom kanan berisi jadwal pesanan masuk.
    --}}
    <div class="col-md-5">
      <div class="card card-custom shadow-sm p-4 mb-4">
        <h6 class="fw-bold text-brand mb-1">
          <i class="bi bi-person-badge me-1"></i> Foto & Portofolio MUA
        </h6>
        <p class="text-muted small mb-3">Unggah foto profil dan catatan portofolio agar tampil di pilihan pelanggan.</p>

        {{--
          Foto profil MUA yang sudah tersimpan (dari storage) beserta form hapus
          foto: method POST ke route mua.profil.hapus_foto dengan token @csrf.
        --}}
        @if (($mua ?? null) && $mua->foto)
          <div class="text-center mb-3">
            <img src="{{ asset('storage/'.$mua->foto) }}" alt="{{ $mua->nama_mua }}"
              class="rounded-circle border" style="width: 80px; height: 80px; object-fit: cover;">
            <form action="{{ route('mua.profil.hapus_foto') }}" method="POST" class="mt-2">
              @csrf
              <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2" style="font-size: 0.75rem;">Hapus Foto</button>
            </form>
          </div>
        @endif

        {{--
          Form simpan foto profil dan catatan portofolio: method POST ke route
          mua.profil.update dengan token @csrf dan enctype multipart/form-data
          karena mengunggah file foto. Textarea portofolio terisi catatan lama dan
          memakai old() agar isian bertahan setelah gagal validasi. Foto dan
          catatan ini tampil di halaman Pilih MUA milik pelanggan.
        --}}
        <form action="{{ route('mua.profil.update') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="mb-3">
            <label for="foto_mua" class="form-label small fw-semibold">Foto Profil MUA:</label>
            <input type="file" class="form-control form-control-sm" id="foto_mua" name="foto" accept="image/*">
          </div>
          <div class="mb-3">
            <label for="portofolio_mua" class="form-label small fw-semibold">Portofolio / Riwayat Keahlian:</label>
            <textarea class="form-control form-control-sm" id="portofolio_mua" name="portofolio" rows="2" placeholder="Contoh: Berpengalaman rias pengantin adat & modern, 50+ acara">{{ old('portofolio', $mua?->portofolio ?? '') }}</textarea>
          </div>
          <button type="submit" class="btn btn-outline-custom btn-sm w-100 py-2">
            Simpan Foto & Portofolio
          </button>
        </form>

        <hr class="my-3 text-muted">

        <span class="fw-bold small text-brand d-block mb-2">Upload Foto Pelanggan yang Pernah Dirias:</span>
        {{--
          Form unggah foto pelanggan yang pernah dirias: method POST ke route
          mua.portofolio.simpan dengan token @csrf dan multipart/form-data; isinya
          file foto (wajib) dan keterangan opsional.
        --}}
        <form action="{{ route('mua.portofolio.simpan') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="mb-2">
            <input type="file" class="form-control form-control-sm" name="foto" accept="image/*" required>
          </div>
          <div class="mb-2">
            <input type="text" class="form-control form-control-sm" name="keterangan" placeholder="Keterangan (misal: Rias Akad - Anisa)">
          </div>
          <button type="submit" class="btn btn-custom btn-sm w-100 py-2">
            Upload Foto Portofolio
          </button>
        </form>

        {{--
          Galeri foto portofolio yang sudah diunggah: @foreach menampilkan tiap
          foto dari storage dan keterangannya. Tombol Hapus di sini berupa link ke
          route mua.portofolio.hapus dengan id foto tersebut.
        --}}
        @if (($portofolios ?? collect())->isNotEmpty())
          <div class="row g-2 mt-3">
            @foreach ($portofolios as $item)
              <div class="col-6">
                <div class="border rounded p-1 bg-light text-center">
                  <img src="{{ asset('storage/'.$item->foto) }}" alt="{{ $item->keterangan ?? 'Portofolio' }}"
                    class="rounded w-100 mb-1" style="height: 85px; object-fit: cover;">
                  @if ($item->keterangan)
                    <div class="text-muted text-truncate px-1 mb-1" style="font-size: 0.72rem;">{{ $item->keterangan }}</div>
                  @endif
                  <a href="{{ route('mua.portofolio.hapus', $item->id) }}" class="btn btn-sm btn-outline-danger py-0 px-2 w-100" style="font-size: 0.72rem;">Hapus</a>
                </div>
              </div>
            @endforeach
          </div>
        @endif
      </div>

      <div class="card card-custom shadow-sm p-4">
        <h6 class="fw-bold text-brand mb-1">
          <i class="bi bi-calendar-x me-1"></i> Atur Hari Libur
        </h6>
        <p class="text-muted small mb-3">Tentukan tanggal saat Anda berhalangan menerima pesanan rias.</p>

        {{--
          Form tambah hari libur: method POST ke route mua.libur.simpan dengan token
          @csrf dan input hidden mua_id dari session. Input tanggal tgl_libur
          memakai old() dan atribut min tanggal hari ini agar tanggal lampau tidak
          bisa dipilih; alasan memakai old() juga.
        --}}
        <form action="{{ route('mua.libur.simpan') }}" method="POST">
          @csrf
          <input type="hidden" name="mua_id" value="{{ session('mua_id') }}">
          <div class="mb-3">
            <label for="tgl_libur" class="form-label small fw-semibold">Pilih Tanggal Libur:</label>
            <input type="date" class="form-control form-control-sm" id="tgl_libur" name="tgl_libur" value="{{ old('tgl_libur') }}" min="{{ date('Y-m-d') }}" required>
          </div>
          <div class="mb-3">
            <label for="alasan" class="form-label small fw-semibold">Keterangan / Alasan:</label>
            <input type="text" class="form-control form-control-sm" id="alasan" name="alasan" value="{{ old('alasan') }}" placeholder="Contoh: Acara keluarga / istirahat">
          </div>
          <button type="submit" class="btn btn-custom btn-sm w-100 py-2">
            Simpan Hari Libur
          </button>
        </form>

        <hr class="my-3 text-muted">

        <span class="fw-bold small text-secondary d-block mb-2">Daftar Libur Anda:</span>
        <div class="d-flex flex-column gap-2">
          {{--
            Daftar hari libur MUA: @forelse menampilkan tiap tanggal libur (diformat
            Carbon) dan alasannya, dengan link Hapus ke route mua.libur.hapus;
            bagian @empty tampil jika belum ada hari libur.
          --}}
          @forelse ($liburs ?? [] as $libur)
            <div class="d-flex justify-content-between align-items-center p-2 rounded bg-light border small">
              <div>
                <strong>{{ \Carbon\Carbon::parse($libur->tanggal_libur)->translatedFormat('d M Y') }}</strong>
                <div class="text-muted" style="font-size: 0.75rem;">{{ $libur->alasan ?: 'Hari Libur' }}</div>
              </div>
              <a href="{{ route('mua.libur.hapus', $libur->id) }}" class="btn btn-sm btn-outline-danger py-0 px-2" style="font-size: 0.75rem;">Hapus</a>
            </div>
          @empty
            <div class="text-muted small">Belum ada hari libur yang dijadwalkan.</div>
          @endforelse
        </div>
      </div>
    </div>

    <div class="col-md-7">
      <div class="card card-custom shadow-sm p-4">
        <h6 class="fw-bold text-brand mb-1">
          <i class="bi bi-calendar-check me-1"></i> Jadwal Pesanan Masuk
        </h6>
        <p class="text-muted small mb-3">Daftar pesanan aktif yang telah terkonfirmasi oleh Admin.</p>

        {{--
          Jadwal pesanan masuk di kolom kanan: @forelse mengulang tiap pesanan
          untuk MUA ini, dan tampilannya dibedakan menurut status pesanan.
          Bagian @empty tampil jika belum ada pesanan masuk.
        --}}
        @forelse ($pesanans ?? [] as $pesanan)
          {{--
            Pesanan terkonfirmasi (DP sudah diverifikasi Admin) ditampilkan lengkap:
            paket, tanggal dan jam sesi, nama serta nomor HP pelanggan, lokasi, dan
            catatan jika ada. Tombol Tandai Layanan Selesai mengirim form method POST
            ke route mua.pesanan.selesai dengan id pesanan dan token @csrf; setelah
            itu pelanggan bisa melakukan pelunasan.
          --}}
          @if ($pesanan->status === 'terkonfirmasi')
            <div class="p-3 mb-3 rounded border bg-light">
              <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                  <span class="badge bg-success small">Terkonfirmasi</span>
                  <h6 class="fw-bold text-dark mt-1 mb-0">{{ $pesanan->paket->nama_paket ?? 'Paket Rias' }}</h6>
                </div>
                <span class="small text-muted fw-semibold">{{ \Carbon\Carbon::parse($pesanan->tanggal_acara)->translatedFormat('l, d M Y') }}</span>
              </div>

              <div class="small text-secondary mb-3" style="line-height: 1.8;">
                <div>Jam: <strong>{{ $pesanan->jam_sesi }}</strong></div>
                <div>Pelanggan: <strong>{{ $pesanan->pelanggan->nama_lengkap ?? '-' }}</strong> ({{ $pesanan->pelanggan->no_hp ?? '-' }})</div>
                <div>Lokasi: {{ $pesanan->lokasi_acara }}</div>
                @if ($pesanan->catatan)
                  <div class="text-muted fst-italic">Catatan: "{{ $pesanan->catatan }}"</div>
                @endif
              </div>

              <div class="pt-2 border-top d-flex justify-content-end">
                <form action="{{ route('mua.pesanan.selesai', $pesanan->id) }}" method="POST">
                  @csrf
                  <button type="submit" class="btn btn-custom btn-sm px-3">
                    <i class="bi bi-check2-circle me-1"></i> Tandai Layanan Selesai
                  </button>
                </form>
              </div>
            </div>
          @else
            {{--
              Pesanan yang bukan terkonfirmasi (layanan sudah selesai atau sudah lunas)
              ditampilkan ringkas dan redup: badge serta keterangan dipilih dengan
              operator ternary berdasarkan apakah statusnya lunas.
            --}}
            <div class="p-3 mb-3 rounded border" style="background-color: #fafafa;">
              <div class="d-flex justify-content-between align-items-start mb-1">
                <div>
                  <span class="badge bg-secondary small">{{ $pesanan->status === 'lunas' ? 'Lunas' : 'Layanan Telah Selesai' }}</span>
                  <h6 class="fw-semibold text-muted mt-1 mb-0">{{ $pesanan->paket->nama_paket ?? 'Paket Rias' }}</h6>
                </div>
                <span class="small text-muted">{{ \Carbon\Carbon::parse($pesanan->tanggal_acara)->translatedFormat('d M Y') }}</span>
              </div>
              <p class="small text-muted mb-0 mt-2">
                {{ $pesanan->status === 'lunas' ? 'Pelanggan telah melunasi pembayaran.' : 'Menunggu pelunasan dari pelanggan.' }}
              </p>
            </div>
          @endif
        @empty
          <div class="text-muted small">Belum ada jadwal pesanan masuk saat ini.</div>
        @endforelse

      </div>
    </div>
  </div>

</div>
@endsection
