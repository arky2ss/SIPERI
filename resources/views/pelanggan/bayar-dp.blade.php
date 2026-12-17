{{--
  Halaman Pembayaran DP, langkah 4 pemesanan. Pembayaran dilakukan manual:
  pelanggan transfer ke rekening yang ditampilkan lalu mengunggah foto bukti
  transfer untuk diverifikasi Admin (bukan payment gateway otomatis).
  Data dari Controller: $pesanan yang menunggu pembayaran DP (bisa kosong).
--}}
@extends('layouts.app')

@section('title', 'Pembayaran DP - SIPERI')

@section('content')
<div class="container py-5 d-flex justify-content-center">
  <div class="card card-custom shadow-sm p-4 w-100" style="max-width: 520px;">
    
    <div class="text-center mb-4">
      <h4 class="fw-bold text-brand mb-1">Pembayaran Uang Muka (DP)</h4>
      <p class="text-muted small mb-0">Langkah 4: Transfer DP dan unggah bukti pembayaran Anda</p>
    </div>

    {{--
      Pesan kilat sukses dari session setelah redirect, tampil satu kali.
    --}}
    @if (session('success'))
      <div class="alert alert-success small py-2 mb-3">{{ session('success') }}</div>
    @endif

    {{--
      Peringatan jika tidak ada pesanan yang menunggu DP, dengan link ke Beranda
      untuk membuat pesanan atau ke Pesanan Saya untuk membuka pesanan yang ada.
    --}}
    @if (! $pesanan)
      <div class="alert alert-warning small py-2 mb-3">
        Belum ada pesanan yang menunggu pembayaran DP. Silakan buat pesanan di <a href="{{ route('beranda') }}" class="fw-semibold text-decoration-none" style="color: #633a3a;">Beranda</a> atau buka dari <a href="{{ route('pesanan_saya') }}" class="fw-semibold text-decoration-none" style="color: #633a3a;">Pesanan Saya</a>.
      </div>
    @endif

    {{--
      Pesan error validasi (misalnya bukti transfer belum diunggah atau format
      file tidak sesuai); ditampilkan pesan pertama saja.
    --}}
    @if ($errors->any())
      <div class="alert alert-danger small py-2 mb-3">{{ $errors->first() }}</div>
    @endif

    {{--
      Ringkasan pesanan dari relasi paket dan MUA, jadwal acara diformat Carbon,
      total biaya, dan nominal DP 30 persen ($pesanan->nominal_dp). Jika
      $pesanan kosong, nilai contoh statis dipakai sebagai cadangan tampilan.
    --}}
    <div class="p-3 mb-4 rounded-2" style="background-color: #ede8dc; border: 1px solid #e0d8c8;">
      <div class="d-flex justify-content-between small mb-1">
        <span class="text-secondary">Paket:</span>
        <strong class="text-dark">{{ $pesanan ? $pesanan->paket->nama_paket.' · '.$pesanan->paket->deskripsi : 'Paket 1 · Rias Standar' }}</strong>
      </div>
      <div class="d-flex justify-content-between small mb-1">
        <span class="text-secondary">MUA:</span>
        <strong class="text-dark">{{ $pesanan?->mua?->nama_mua ?? 'MUA Sarah' }}</strong>
      </div>
      <div class="d-flex justify-content-between small mb-1">
        <span class="text-secondary">Jadwal Acara:</span>
        <strong class="text-dark">
          {{ $pesanan ? \Carbon\Carbon::parse($pesanan->tanggal_acara)->translatedFormat('d F Y').' ('.$pesanan->jam_sesi.')' : '20 November 2026 (13.00 - 15.00 WIB)' }}
        </strong>
      </div>
      <div class="d-flex justify-content-between small mb-1">
        <span class="text-secondary">Total Biaya:</span>
        <strong class="text-dark">Rp {{ number_format($pesanan?->total_biaya ?? 750000, 0, ',', '.') }}</strong>
      </div>
      <div class="d-flex justify-content-between small pt-2 border-top mt-2">
        <span class="fw-bold text-brand">Wajib Bayar DP (30%):</span>
        <span class="fw-bold text-brand fs-5">Rp {{ number_format($pesanan?->nominal_dp ?? 225000, 0, ',', '.') }}</span>
      </div>
    </div>

    <div class="card p-3 mb-4 bg-light border-0">
      {{--
        Rekening tujuan transfer yang ditulis langsung (statis) di view ini;
        pelanggan transfer manual ke rekening tersebut.
      --}}
      <div class="small fw-semibold text-secondary mb-1">Tujuan Transfer Bank:</div>
      <div class="d-flex justify-content-between align-items-center">
        <div>
          <strong class="d-block text-dark">Bank Central Asia (BCA)</strong>
          <span class="text-muted small">No. Rekening: <strong>123-456-7890</strong></span>
          <span class="d-block text-muted small">a.n. SIPERI Wedding Organizer</span>
        </div>
      </div>
    </div>

    {{--
      Form unggah bukti DP. Jika ada pesanan, dikirim method POST ke route
      pesanan.simpan_dp dengan id pesanan, token @csrf, dan
      enctype multipart/form-data karena ada unggahan file. Isinya bank_pengirim
      (memakai old() agar isian bertahan setelah gagal validasi) dan file
      bukti_dp berupa gambar. Jika tidak ada pesanan, form hanya GET ke
      pesanan_saya dan tombol kirim di bawah dinonaktifkan (disabled).
    --}}
    <form action="{{ $pesanan ? route('pesanan.simpan_dp', $pesanan->id) : route('pesanan_saya') }}"
      method="{{ $pesanan ? 'POST' : 'GET' }}"
      enctype="multipart/form-data">
      @if ($pesanan)
        @csrf
      @endif
      <div class="mb-3">
        <label for="bank_pengirim" class="form-label small fw-semibold">Bank Pengirim / Atas Nama:</label>
        <input type="text" class="form-control" id="bank_pengirim" name="bank_pengirim" value="{{ old('bank_pengirim') }}" placeholder="Contoh: BCA / Rina Melati" required>
      </div>

      <div class="mb-3">
        <label for="bukti_dp" class="form-label small fw-semibold">Unggah Foto Bukti Transfer DP:</label>
        <input type="file" class="form-control" id="bukti_dp" name="bukti_dp" accept="image/*" required>
        <div class="form-text small">Format file: JPG atau PNG (maksimal 2MB).</div>
      </div>

      {{--
        Tombol kirim bukti DP; atribut disabled ditambahkan saat tidak ada pesanan
        sehingga tidak bisa diklik.
      --}}
      <button type="submit" class="btn btn-custom w-100 py-2 fw-semibold mt-3" @if (! $pesanan) disabled @endif>
        Kirim Bukti Pembayaran DP
      </button>

      <div class="text-center mt-3">
        {{--
          Link kembali ke halaman atur-jadwal (tanpa membawa parameter paket/MUA).
        --}}
        <a href="{{ route('atur-jadwal') }}" class="small text-decoration-none fw-semibold" style="color: #633a3a;">
          <i class="bi bi-arrow-left"></i> Kembali ke Atur Jadwal
        </a>
      </div>
    </form>

  </div>
</div>
@endsection
