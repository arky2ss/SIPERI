{{--
  Halaman Pesanan Saya: daftar semua pesanan milik pelanggan yang sedang
  login. Data dari Controller: $pesanans, tiap pesanan berisi relasi paket
  dan MUA, jadwal, nominal, dan status pesanan yang menentukan tombol aksi.
--}}
@extends('layouts.app')

@section('title', 'Pesanan Saya - SIPERI')

@section('content')
<div class="container py-5" style="max-width: 760px;">
  
  <div class="d-flex align-items-center justify-content-between mb-4">
    <div>
      <h3 class="fw-bold text-brand mb-1">Pesanan Saya</h3>
      <p class="text-muted small mb-0">Pantau status pesanan, verifikasi DP, dan pelunasan pembayaran</p>
    </div>
    {{--
      Tombol Pesan Baru kembali ke beranda untuk memulai pemesanan dari awal.
    --}}
    <a href="{{ route('beranda') }}" class="btn btn-outline-custom btn-sm">
      <i class="bi bi-plus-lg me-1"></i> Pesan Baru
    </a>
  </div>

  {{--
    Pesan kilat sukses dari session, misalnya setelah batal/ubah jadwal atau
    setelah mengunggah bukti pembayaran.
  --}}
  @if (session('success'))
    <div class="alert alert-success small py-2 mb-4">{{ session('success') }}</div>
  @endif

  <div class="alert alert-light border shadow-sm p-3 mb-4 small text-secondary">
    <i class="bi bi-info-circle-fill text-brand me-1"></i>
    {{--
      Kotak informasi statis yang menjelaskan alur: unggah bukti DP untuk
      verifikasi Admin, lalu pelunasan setelah layanan selesai dilakukan MUA.
    --}}
    Unggah bukti DP agar admin dapat memverifikasi pesanan Anda. Setelah layanan selesai dilakukan MUA, silakan lakukan pelunasan.
  </div>

  {{--
    Peta status pesanan: tiap nilai status di database dipasangkan dengan
    label bahasa Indonesia dan warna badge Bootstrap, termasuk status
    dibatalkan untuk pesanan yang dibatalkan pelanggan.
  --}}
  @php
    $statusMap = [
      'menunggu_dp' => ['label' => 'Menunggu Pembayaran DP', 'badge' => 'bg-secondary text-white'],
      'menunggu_verifikasi_dp' => ['label' => 'Menunggu Verifikasi DP', 'badge' => 'bg-warning text-dark'],
      'terkonfirmasi' => ['label' => 'Terkonfirmasi', 'badge' => 'bg-info text-dark'],
      'layanan_selesai' => ['label' => 'Layanan Selesai', 'badge' => 'bg-primary text-white'],
      'menunggu_verifikasi_pelunasan' => ['label' => 'Menunggu Verifikasi Pelunasan', 'badge' => 'bg-warning text-dark'],
      'lunas' => ['label' => 'Selesai & Lunas', 'badge' => 'bg-success text-white'],
      'ditolak' => ['label' => 'Pembayaran Ditolak', 'badge' => 'bg-danger text-white'],
      'dibatalkan' => ['label' => 'Dibatalkan', 'badge' => 'bg-dark text-white'],
    ];
  @endphp

  {{--
    @forelse mengulang satu kartu untuk tiap pesanan; jika daftar kosong,
    bagian @empty di bawah yang tampil. Badge status diambil dari $statusMap;
    status yang tidak dikenal memakai label dari ucfirst status itu sendiri.
    Kartu pesanan lunas diberi latar lebih redup.
  --}}
  @forelse ($pesanans ?? [] as $pesanan)
    @php($badge = $statusMap[$pesanan->status] ?? ['label' => ucfirst($pesanan->status), 'badge' => 'bg-secondary text-white'])
    <div class="card card-custom shadow-sm p-4 mb-3" @if ($pesanan->status === 'lunas') style="background-color: #fafafa;" @endif>
      <div class="d-flex justify-content-between align-items-start mb-3 border-bottom pb-3">
        <div>
          <span class="text-muted small">No. Pesanan: {{ $pesanan->no_pesanan }}</span>
          <h5 class="fw-bold {{ $pesanan->status === 'lunas' ? 'text-muted' : 'text-brand' }} mb-0 mt-1">
            {{ $pesanan->paket?->nama_paket ?? 'Paket Rias' }}
            @if ($pesanan->paket?->deskripsi)
              · {{ $pesanan->paket->deskripsi }}
            @endif
          </h5>
        </div>
        <span class="badge {{ $badge['badge'] }} px-3 py-2 small">{{ $badge['label'] }}</span>
      </div>

      {{--
        Detail pesanan: nama MUA, jadwal acara (tanggal diformat Carbon plus jam
        sesi), total biaya, dan DP 30 persen. Selama belum lunas ditampilkan sisa
        pelunasan; jika status lunas, diganti keterangan pembayaran tuntas.
      --}}
      <div class="row g-2 small mb-3">
        <div class="col-sm-6 text-muted">Perias: <strong class="text-dark">{{ $pesanan->mua?->nama_mua ?? '-' }}</strong></div>
        <div class="col-sm-6 text-muted">Jadwal: <strong class="text-dark">{{ \Carbon\Carbon::parse($pesanan->tanggal_acara)->translatedFormat('d F Y') }} ({{ $pesanan->jam_sesi }})</strong></div>
        <div class="col-sm-6 text-muted">Total: <strong class="text-dark">Rp {{ number_format($pesanan->total_biaya, 0, ',', '.') }}</strong></div>
        <div class="col-sm-6 text-muted">DP (30%): <strong class="text-dark">Rp {{ number_format($pesanan->nominal_dp, 0, ',', '.') }}</strong></div>
        @if ($pesanan->status !== 'lunas')
          <div class="col-sm-12 text-muted mt-1">Sisa Pelunasan: <span class="text-danger fw-bold fs-6">Rp {{ number_format($pesanan->sisa_pelunasan, 0, ',', '.') }}</span></div>
        @else
          <div class="col-sm-12 text-success fw-semibold mt-1"><i class="bi bi-check-circle me-1"></i> Seluruh pembayaran dan layanan telah tuntas.</div>
        @endif
      </div>

      {{--
        Jika pembayaran ditolak Admin dan ada alasan penolakan, alasan itu
        ditampilkan di kartu pesanan agar pelanggan tahu penyebabnya.
      --}}
      @if ($pesanan->status === 'ditolak' && $pesanan->alasan_penolakan)
        <div class="alert alert-danger small py-2 px-3 mb-2">
          <strong>Alasan Ditolak:</strong> {{ $pesanan->alasan_penolakan }}
        </div>
      @endif

      {{--
        Tombol aksi untuk status menunggu_dp, menunggu_verifikasi_dp, dan
        terkonfirmasi: Ubah Jadwal menuju route pesanan.ubah_jadwal, dan Batalkan
        mengirim form method POST ke route pesanan.batal dengan token @csrf setelah
        konfirmasi JavaScript. Pembatalan mengubah status pesanan menjadi
        dibatalkan, bukan menghapus data pesanan. Tombol Bayar DP Sekarang hanya
        muncul pada status menunggu_dp dan menuju route bayar_dp dengan id pesanan.
      --}}
      @if (in_array($pesanan->status, ['menunggu_dp', 'menunggu_verifikasi_dp', 'terkonfirmasi']))
        <div class="d-flex justify-content-end gap-2 pt-2 border-top">
          <a href="{{ route('pesanan.ubah_jadwal', $pesanan->id) }}" class="btn btn-outline-custom btn-sm px-3">
            Ubah Jadwal
          </a>
          <form action="{{ route('pesanan.batal', $pesanan->id) }}" method="POST"
            onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')">
            @csrf
            <button type="submit" class="btn btn-outline-danger btn-sm px-3">Batalkan</button>
          </form>
          @if ($pesanan->status === 'menunggu_dp')
            <a href="{{ route('bayar_dp', ['id' => $pesanan->id]) }}" class="btn btn-custom btn-sm px-4">
              Bayar DP Sekarang
            </a>
          @endif
        </div>
      {{--
        Jika layanan sudah selesai dilakukan MUA, muncul tombol Bayar Pelunasan
        Sekarang menuju route pelunasan dengan id pesanan ini.
      --}}
      @elseif ($pesanan->status === 'layanan_selesai')
        <div class="d-flex justify-content-end gap-2 pt-2 border-top">
          <a href="{{ route('pelunasan', ['id' => $pesanan->id]) }}" class="btn btn-custom btn-sm px-4">
            Bayar Pelunasan Sekarang
          </a>
        </div>
      @endif
    </div>
  {{--
    Tampilan jika pelanggan belum punya pesanan sama sekali, dengan link ke
    Beranda untuk mulai memesan.
  --}}
  @empty
    <div class="card card-custom shadow-sm p-4 text-center text-muted small">
      Belum ada pesanan. Silakan pilih paket di <a href="{{ route('beranda') }}" class="fw-semibold text-decoration-none" style="color: #633a3a;">Beranda</a> untuk mulai memesan.
    </div>
  @endforelse

</div>
@endsection
