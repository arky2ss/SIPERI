{{--
  Halaman Pelunasan, langkah 6: setelah layanan selesai, pelanggan transfer
  sisa pembayaran secara manual lalu mengunggah bukti transfer untuk
  diverifikasi Admin (bukan payment gateway otomatis). Data dari Controller:
  $pesanan yang siap dilunasi (bisa kosong).
--}}
@extends('layouts.app')

@section('title', 'Pelunasan Pembayaran - SIPERI')

@section('content')
<div class="container py-5 d-flex justify-content-center">
  <div class="card card-custom shadow-sm p-4 w-100" style="max-width: 520px;">
    
    <div class="text-center mb-4">
      <h4 class="fw-bold text-brand mb-1">Pelunasan Pembayaran</h4>
      <p class="text-muted small mb-0">Langkah 6: Unggah bukti pelunasan setelah layanan selesai dilakukan</p>
    </div>

    {{--
      Pesan kilat sukses dari session setelah redirect, tampil satu kali.
    --}}
    @if (session('success'))
      <div class="alert alert-success small py-2 mb-3">{{ session('success') }}</div>
    @endif

    {{--
      Peringatan jika belum ada pesanan yang siap dilunasi, dengan link ke
      Pesanan Saya untuk memeriksa status pesanan.
    --}}
    @if (! $pesanan)
      <div class="alert alert-warning small py-2 mb-3">
        Belum ada pesanan yang siap dilunasi. Silakan cek status pesanan Anda di <a href="{{ route('pesanan_saya') }}" class="fw-semibold text-decoration-none" style="color: #633a3a;">Pesanan Saya</a>.
      </div>
    @endif

    {{--
      Pesan error validasi unggahan bukti pelunasan; ditampilkan pesan pertama.
    --}}
    @if ($errors->any())
      <div class="alert alert-danger small py-2 mb-3">{{ $errors->first() }}</div>
    @endif

    {{--
      Ringkasan tagihan: nomor pesanan, layanan (paket dan MUA), total biaya,
      DP yang sudah dibayar, dan sisa pelunasan ($pesanan->sisa_pelunasan).
      Jika $pesanan kosong, nilai contoh statis dipakai sebagai cadangan.
    --}}
    <div class="p-3 mb-4 rounded-2" style="background-color: #ede8dc; border: 1px solid #e0d8c8;">
      <div class="d-flex justify-content-between small mb-1">
        <span class="text-secondary">No. Pesanan:</span>
        <strong class="text-dark">{{ $pesanan?->no_pesanan ?? '#ORD-202611-001' }}</strong>
      </div>
      <div class="d-flex justify-content-between small mb-1">
        <span class="text-secondary">Layanan:</span>
        <strong class="text-dark">
          {{ $pesanan ? ($pesanan->paket?->nama_paket ?? 'Paket').' ('.($pesanan->mua?->nama_mua ?? '-').')' : 'Paket 1 (MUA Sarah)' }}
        </strong>
      </div>
      <div class="d-flex justify-content-between small mb-1">
        <span class="text-secondary">Total Biaya Layanan:</span>
        <span class="text-dark">Rp {{ number_format($pesanan?->total_biaya ?? 750000, 0, ',', '.') }}</span>
      </div>
      <div class="d-flex justify-content-between small mb-1">
        <span class="text-secondary">DP Sudah Dibayar:</span>
        <span class="text-success fw-semibold">- Rp {{ number_format($pesanan?->nominal_dp ?? 225000, 0, ',', '.') }}</span>
      </div>
      <div class="d-flex justify-content-between small pt-2 border-top mt-2">
        <span class="fw-bold text-brand">Sisa Pelunasan:</span>
        <span class="fw-bold text-brand fs-5">Rp {{ number_format($pesanan?->sisa_pelunasan ?? 525000, 0, ',', '.') }}</span>
      </div>
    </div>

    <div class="card p-3 mb-4 bg-light border-0 small">
      {{--
        Rekening tujuan transfer pelunasan yang ditulis statis di view ini.
      --}}
      <div class="text-secondary mb-1">Transfer Pelunasan ke Rekening:</div>
      <strong>BCA: 123-456-7890 (a.n. SIPERI Wedding Organizer)</strong>
    </div>

    {{--
      Form unggah bukti pelunasan. Jika ada pesanan, dikirim method POST ke
      route pesanan.simpan_pelunasan dengan id pesanan, token @csrf, dan
      enctype multipart/form-data untuk file bukti_pelunasan; bank_pengirim
      memakai old() agar isian bertahan setelah gagal validasi. Jika tidak ada
      pesanan, form hanya GET ke pesanan_saya dan tombol kirim dinonaktifkan.
    --}}
    <form action="{{ $pesanan ? route('pesanan.simpan_pelunasan', $pesanan->id) : route('pesanan_saya') }}"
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
        <label for="bukti_pelunasan" class="form-label small fw-semibold">Unggah Bukti Pelunasan:</label>
        <input type="file" class="form-control" id="bukti_pelunasan" name="bukti_pelunasan" accept="image/*" required>
        <div class="form-text small">Unggah struk atau bukti transfer sisa pembayaran.</div>
      </div>

      {{--
        Tombol kirim bukti pelunasan; disabled saat tidak ada pesanan yang
        siap dilunasi.
      --}}
      <button type="submit" class="btn btn-custom w-100 py-2 fw-semibold mt-3" @if (! $pesanan) disabled @endif>
        Kirim Bukti Pelunasan
      </button>

      <div class="text-center mt-3">
        {{--
          Link kembali ke daftar Pesanan Saya.
        --}}
        <a href="{{ route('pesanan_saya') }}" class="small text-decoration-none fw-semibold" style="color: #633a3a;">
          <i class="bi bi-arrow-left"></i> Kembali ke Pesanan Saya
        </a>
      </div>
    </form>

  </div>
</div>
@endsection
