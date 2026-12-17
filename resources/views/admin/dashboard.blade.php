{{--
  Dashboard Admin SIPERI dalam satu halaman: statistik ringkas, lalu tab
  Verifikasi Pembayaran, Kelola Paket, Data MUA, Laporan Pendapatan, dan
  Galeri Beranda, ditambah modal tambah/edit/tolak di bagian bawah file.
  Data dari Controller: $totalPesanan, $perluVerifikasi, $totalPendapatan,
  $pakets, $muas, $laporans, dan $galeris.
--}}
@extends('layouts.app')

@section('title', 'Dashboard Admin - SIPERI')

@section('content')
<div class="container py-4 py-lg-5" style="max-width: 960px;">

  <div class="d-flex align-items-center justify-content-between mb-4">
    <div>
      <h4 class="fw-bold text-brand mb-0">Panel Admin SIPERI</h4>
      <p class="text-muted small mb-0">Verifikasi bukti pembayaran, kelola paket, MUA, dan pendapatan</p>
    </div>
    {{--
      Tombol Keluar: form method POST ke route logout dengan token @csrf.
    --}}
    <form action="{{ route('logout') }}" method="POST">
      @csrf
      <button type="submit" class="btn btn-outline-danger btn-sm">Keluar</button>
    </form>
  </div>

  {{--
    Pesan kilat sukses dari session setelah aksi Admin berhasil, dan di
    bawahnya pesan error validasi pertama jika ada isian yang tidak lolos.
  --}}
  @if (session('success'))
    <div class="alert alert-success small py-2 mb-3">{{ session('success') }}</div>
  @endif

  @if ($errors->any())
    <div class="alert alert-danger small py-2 mb-3">{{ $errors->first() }}</div>
  @endif

  {{--
    Tiga kartu statistik: total pesanan, jumlah pembayaran yang perlu
    diverifikasi (count dari $perluVerifikasi), dan total pendapatan yang
    diformat number_format. Operator ?? 0 menjaga angka tetap tampil 0 jika
    data dari Controller kosong.
  --}}
  <div class="row g-3 mb-4">
    <div class="col-sm-4">
      <div class="card card-custom shadow-sm p-3 text-center">
        <span class="text-muted small">Total Pesanan</span>
        <h4 class="fw-bold text-dark my-1">{{ $totalPesanan ?? 0 }}</h4>
      </div>
    </div>
    <div class="col-sm-4">
      <div class="card card-custom shadow-sm p-3 text-center">
        <span class="text-muted small">Perlu Verifikasi</span>
        <h4 class="fw-bold text-warning my-1">{{ isset($perluVerifikasi) ? $perluVerifikasi->count() : 0 }}</h4>
      </div>
    </div>
    <div class="col-sm-4">
      <div class="card card-custom shadow-sm p-3 text-center">
        <span class="text-muted small">Total Pendapatan</span>
        <h4 class="fw-bold text-brand my-1">Rp {{ number_format($totalPendapatan ?? 0, 0, ',', '.') }}</h4>
      </div>
    </div>
  </div>

  {{--
    Tombol tab Bootstrap: data-bs-target menunjuk panel tab di bawahnya
    (verifikasi, paket, mua, laporan, galeri), jadi berpindah tab tidak
    memuat halaman atau route baru. Tab verifikasi menampilkan jumlah
    pembayaran yang menunggu konfirmasi.
  --}}
  <ul class="nav nav-tabs mb-4" id="adminTab" role="tablist">
    <li class="nav-item">
      <button class="nav-link active small fw-semibold text-brand" id="verifikasi-tab" data-bs-toggle="tab" data-bs-target="#verifikasi" type="button">
        Verifikasi Pembayaran ({{ isset($perluVerifikasi) ? $perluVerifikasi->count() : 0 }})
      </button>
    </li>
    <li class="nav-item">
      <button class="nav-link small fw-semibold text-secondary" id="paket-tab" data-bs-toggle="tab" data-bs-target="#paket" type="button">
        Kelola Paket
      </button>
    </li>
    <li class="nav-item">
      <button class="nav-link small fw-semibold text-secondary" id="mua-tab" data-bs-toggle="tab" data-bs-target="#mua" type="button">
        Data MUA
      </button>
    </li>
    <li class="nav-item">
      <button class="nav-link small fw-semibold text-secondary" id="laporan-tab" data-bs-toggle="tab" data-bs-target="#laporan" type="button">
        Laporan Pendapatan
      </button>
    </li>
    <li class="nav-item">
      <button class="nav-link small fw-semibold text-secondary" id="galeri-tab" data-bs-toggle="tab" data-bs-target="#galeri" type="button">
        Galeri Beranda
      </button>
    </li>
  </ul>

  <div class="tab-content" id="adminTabContent">

    {{--
      Tab Verifikasi Pembayaran (tab yang aktif pertama kali): tabel bukti
      transfer DP dan pelunasan yang diunggah pelanggan dan menunggu keputusan
      Admin, karena pembayaran SIPERI manual lewat transfer dan unggah bukti.
    --}}
    <div class="tab-pane fade show active" id="verifikasi" role="tabpanel">
      <div class="card card-custom shadow-sm p-4">
        <h6 class="fw-bold text-brand mb-3">Daftar Bukti Pembayaran Menunggu Konfirmasi</h6>
        <div class="table-responsive">
          <table class="table table-hover align-middle small mb-0">
            <thead class="table-light">
              <tr>
                <th>No. Pesanan</th>
                <th>Pelanggan</th>
                <th>Paket</th>
                <th>Tipe Bayar</th>
                <th>Nominal</th>
                <th>Bukti</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              {{--
                Satu baris tabel per pesanan yang menunggu verifikasi. Variabel $isDp
                menentukan apakah yang diverifikasi DP atau pelunasan; dari situ dipilih
                badge tipe bayar, nominal yang ditampilkan (nominal_dp atau
                sisa_pelunasan), dan file bukti yang bisa dibuka lewat asset storage di
                tab baru. Bagian @empty tampil jika tidak ada yang perlu diverifikasi.
              --}}
              @forelse ($perluVerifikasi ?? [] as $pesanan)
                @php($isDp = $pesanan->status === 'menunggu_verifikasi_dp')
                @php($buktiPath = $isDp ? $pesanan->bukti_dp : $pesanan->bukti_pelunasan)
                <tr>
                  <td><strong>{{ $pesanan->no_pesanan }}</strong></td>
                  <td>{{ $pesanan->pelanggan?->nama_lengkap ?? '-' }}</td>
                  <td>{{ $pesanan->paket?->nama_paket ?? '-' }} ({{ $pesanan->mua?->nama_mua ?? '-' }})</td>
                  <td>
                    @if ($isDp)
                      <span class="badge bg-warning text-dark">DP (30%)</span>
                    @else
                      <span class="badge bg-info text-dark">Pelunasan</span>
                    @endif
                  </td>
                  <td class="fw-bold">
                    Rp {{ number_format($isDp ? $pesanan->nominal_dp : $pesanan->sisa_pelunasan, 0, ',', '.') }}
                  </td>
                  <td>
                    @if ($buktiPath)
                      <a href="{{ asset('storage/'.$buktiPath) }}" target="_blank" class="btn btn-sm btn-outline-secondary py-0 px-2" style="font-size: 0.75rem;">Lihat</a>
                    @else
                      <span class="text-muted">-</span>
                    @endif
                  </td>
                  <td>
                    {{--
                      Aksi verifikasi: tombol Konfirmasi mengirim form method POST ke route
                      admin.pesanan.konfirmasi dengan id pesanan dan token @csrf. Tombol Tolak
                      tidak langsung mengirim, melainkan membuka modal tolak milik pesanan ini
                      (modalTolak + id) untuk mengisi alasan penolakan.
                    --}}
                    <div class="d-flex gap-1">
                      <form action="{{ route('admin.pesanan.konfirmasi', $pesanan->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-success btn-sm py-1 px-2" style="font-size: 0.78rem;">Konfirmasi</button>
                      </form>
                      <button type="button" class="btn btn-outline-danger btn-sm py-1 px-2" style="font-size: 0.78rem;" data-bs-toggle="modal" data-bs-target="#modalTolak{{ $pesanan->id }}">Tolak</button>
                    </div>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="7" class="text-center text-muted py-3">Tidak ada pembayaran yang menunggu verifikasi.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>

    {{--
      Tab Kelola Paket: tabel daftar paket dan harga. Tombol Tambah Paket
      membuka modal modalTambahPaket di bagian bawah file.
    --}}
    <div class="tab-pane fade" id="paket" role="tabpanel">
      <div class="card card-custom shadow-sm p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h6 class="fw-bold text-brand mb-0">Daftar Paket & Harga</h6>
          <button type="button" class="btn btn-custom btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahPaket">+ Tambah Paket</button>
        </div>
        <div class="table-responsive">
          <table class="table table-hover align-middle small mb-0">
            <thead class="table-light">
              <tr>
                <th>Nama Paket</th>
                <th>Harga</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              {{--
                Satu baris per paket: nama dan deskripsi, harga terformat, serta badge
                status (hijau jika Aktif). Tombol Edit membuka modal edit milik paket ini
                (modalEditPaket + id), sedangkan Hapus berupa link ke route paket.hapus
                dengan konfirmasi JavaScript sebelum dijalankan.
              --}}
              @forelse ($pakets ?? [] as $paket)
                <tr>
                  <td><strong>{{ $paket->nama_paket }}</strong> - {{ $paket->deskripsi }}</td>
                  <td class="fw-bold">Rp {{ number_format($paket->harga, 0, ',', '.') }}</td>
                  <td>
                    <span class="badge {{ $paket->status === 'Aktif' ? 'bg-success' : 'bg-secondary' }}">{{ $paket->status }}</span>
                  </td>
                  <td>
                    <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" data-bs-toggle="modal" data-bs-target="#modalEditPaket{{ $paket->id }}">Edit</button>
                    <a href="{{ route('paket.hapus', $paket->id) }}" class="btn btn-sm btn-outline-danger py-0 px-2" onclick="return confirm('Hapus paket ini?')">Hapus</a>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="4" class="text-center text-muted py-3">Belum ada data paket.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>

    {{--
      Tab Data MUA: tabel mitra MUA. Tombol Tambah MUA membuka modal
      modalTambahMua; dari sinilah akun MUA dibuatkan oleh Admin.
    --}}
    <div class="tab-pane fade" id="mua" role="tabpanel">
      <div class="card card-custom shadow-sm p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h6 class="fw-bold text-brand mb-0">Data Mitra MUA</h6>
          <button type="button" class="btn btn-custom btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahMua">+ Tambah MUA</button>
        </div>
        <div class="table-responsive">
          <table class="table table-hover align-middle small mb-0">
            <thead class="table-light">
              <tr>
                <th>Nama MUA</th>
                <th>Spesialisasi</th>
                <th>Kontak</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              {{--
                Satu baris per MUA: nama, spesialisasi, kontak, dan badge status
                (hijau jika Tersedia). Tombol Edit membuka modal edit milik MUA ini
                (modalEditMua + id), Hapus berupa link ke route mua.hapus dengan
                konfirmasi JavaScript.
              --}}
              @forelse ($muas ?? [] as $mua)
                <tr>
                  <td><strong>{{ $mua->nama_mua }}</strong></td>
                  <td>{{ $mua->spesialisasi }}</td>
                  <td>{{ $mua->kontak }}</td>
                  <td>
                    <span class="badge {{ $mua->status === 'Tersedia' ? 'bg-success' : 'bg-warning text-dark' }}">{{ $mua->status }}</span>
                  </td>
                  <td>
                    <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" data-bs-toggle="modal" data-bs-target="#modalEditMua{{ $mua->id }}">Edit</button>
                    <a href="{{ route('mua.hapus', $mua->id) }}" class="btn btn-sm btn-outline-danger py-0 px-2" onclick="return confirm('Hapus data MUA ini?')">Hapus</a>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="5" class="text-center text-muted py-3">Belum ada data MUA.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>

    {{--
      Tab Laporan Pendapatan: tabel transaksi yang sudah lunas.
    --}}
    <div class="tab-pane fade" id="laporan" role="tabpanel">
      <div class="card card-custom shadow-sm p-4">
        <h6 class="fw-bold text-brand mb-3">Laporan Transaksi Pendapatan</h6>
        <div class="table-responsive">
          <table class="table table-bordered align-middle small mb-0">
            <thead class="table-light">
              <tr>
                <th>Tanggal</th>
                <th>No. Pesanan</th>
                <th>Pelanggan</th>
                <th>Paket</th>
                <th>Total Masuk</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              {{--
                Satu baris per transaksi lunas: tanggal dari updated_at pesanan yang
                diformat Carbon, nomor pesanan, pelanggan, paket, dan total masuk dari
                total_biaya. Badge Lunas ditulis statis karena tab ini hanya memuat
                transaksi lunas. Bagian @empty tampil jika belum ada transaksi lunas.
              --}}
              @forelse ($laporans ?? [] as $laporan)
                <tr>
                  <td>{{ \Carbon\Carbon::parse($laporan->updated_at)->translatedFormat('d M Y') }}</td>
                  <td>{{ $laporan->no_pesanan }}</td>
                  <td>{{ $laporan->pelanggan?->nama_lengkap ?? '-' }}</td>
                  <td>{{ $laporan->paket?->nama_paket ?? '-' }}</td>
                  <td class="fw-bold text-success">Rp {{ number_format($laporan->total_biaya, 0, ',', '.') }}</td>
                  <td><span class="badge bg-success">Lunas</span></td>
                </tr>
              @empty
                <tr>
                  <td colspan="6" class="text-center text-muted py-3">Belum ada transaksi lunas.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>

    {{--
      Tab Galeri Beranda: foto hasil rias yang diunggah di sini tampil pada
      bagian sambutan halaman beranda pelanggan.
    --}}
    <div class="tab-pane fade" id="galeri" role="tabpanel">
      <div class="card card-custom shadow-sm p-4">
        <h6 class="fw-bold text-brand mb-1">Upload Foto Hasil Rias untuk Halaman Beranda</h6>
        <p class="text-muted small mb-3">Foto yang diunggah di sini akan tampil di bawah sambutan "Selamat Datang di Website SIPERI".</p>

        {{--
          Form unggah foto galeri: method POST ke route admin.galeri.simpan dengan
          token @csrf dan enctype multipart/form-data; isinya file foto (wajib) dan
          keterangan opsional.
        --}}
        <form action="{{ route('admin.galeri.simpan') }}" method="POST" enctype="multipart/form-data" class="row g-2 align-items-end mb-4">
          @csrf
          <div class="col-md-5">
            <label class="form-label small fw-semibold">Pilih Foto Hasil Rias</label>
            <input type="file" name="foto" class="form-control form-control-sm" accept="image/*" required>
          </div>
          <div class="col-md-5">
            <label class="form-label small fw-semibold">Keterangan (Opsional)</label>
            <input type="text" name="keterangan" class="form-control form-control-sm" placeholder="Contoh: Rias Pengantin Adat Sunda">
          </div>
          <div class="col-md-2">
            <button type="submit" class="btn btn-custom btn-sm w-100">Upload</button>
          </div>
        </form>

        <div class="row g-3">
          {{--
            Grid foto galeri yang sudah diunggah: @forelse menampilkan tiap foto dari
            storage dan keterangannya, dengan link Hapus ke route admin.galeri.hapus
            plus konfirmasi JavaScript. Bagian @empty tampil jika galeri kosong.
          --}}
          @forelse ($galeris ?? [] as $galeri)
            <div class="col-6 col-md-3">
              <div class="border rounded p-2 bg-light text-center h-100 d-flex flex-column justify-content-between">
                <div>
                  <img src="{{ asset('storage/'.$galeri->foto) }}" alt="{{ $galeri->keterangan ?? 'Galeri SIPERI' }}"
                    class="rounded w-100 mb-2" style="height: 120px; object-fit: cover;">
                  @if ($galeri->keterangan)
                    <div class="small text-secondary mb-2">{{ $galeri->keterangan }}</div>
                  @endif
                </div>
                <a href="{{ route('admin.galeri.hapus', $galeri->id) }}" class="btn btn-sm btn-outline-danger py-0 px-2 w-100" onclick="return confirm('Hapus foto ini dari beranda?')">Hapus</a>
              </div>
            </div>
          @empty
            <div class="col-12 text-center text-muted small py-3">Belum ada foto galeri yang diunggah.</div>
          @endforelse
        </div>
      </div>
    </div>

  </div>

</div>

{{--
  Modal Tambah Paket: form di dalam modal dikirim method POST ke route
  paket.simpan dengan token @csrf. Field-nya nama_paket, deskripsi, detail,
  harga, dan status (Aktif/Nonaktif). Tombol Batal menutup modal tanpa
  mengirim form.
--}}
<div class="modal fade" id="modalTambahPaket" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form action="{{ route('paket.simpan') }}" method="POST" class="modal-content">
      @csrf
      <div class="modal-header">
        <h6 class="modal-title fw-bold text-brand">Tambah Paket Baru</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body small">
        <div class="mb-2">
          <label class="form-label fw-semibold">Nama Paket</label>
          <input type="text" name="nama_paket" class="form-control form-control-sm" required>
        </div>
        <div class="mb-2">
          <label class="form-label fw-semibold">Deskripsi Singkat</label>
          <input type="text" name="deskripsi" class="form-control form-control-sm" required>
        </div>
        <div class="mb-2">
          <label class="form-label fw-semibold">Detail Layanan</label>
          <textarea name="detail" class="form-control form-control-sm" rows="2"></textarea>
        </div>
        <div class="mb-2">
          <label class="form-label fw-semibold">Harga (Rp)</label>
          <input type="number" name="harga" class="form-control form-control-sm" min="1000" required>
        </div>
        <div class="mb-2">
          <label class="form-label fw-semibold">Status</label>
          <select name="status" class="form-select form-select-sm" required>
            <option value="Aktif">Aktif</option>
            <option value="Nonaktif">Nonaktif</option>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-sm btn-custom">Simpan</button>
      </div>
    </form>
  </div>
</div>

{{--
  Modal Edit Paket dibuat satu per paket lewat @foreach, id-nya disamakan
  dengan target tombol Edit di tabel. Form method POST ke route
  paket.update dengan id paket dan token @csrf; tiap field terisi nilai
  paket saat ini dan @selected menandai status yang sedang berlaku.
--}}
@foreach ($pakets ?? [] as $paket)
  <div class="modal fade" id="modalEditPaket{{ $paket->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <form action="{{ route('paket.update', $paket->id) }}" method="POST" class="modal-content">
        @csrf
        <div class="modal-header">
          <h6 class="modal-title fw-bold text-brand">Edit Paket</h6>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body small">
          <div class="mb-2">
            <label class="form-label fw-semibold">Nama Paket</label>
            <input type="text" name="nama_paket" class="form-control form-control-sm" value="{{ $paket->nama_paket }}" required>
          </div>
          <div class="mb-2">
            <label class="form-label fw-semibold">Deskripsi Singkat</label>
            <input type="text" name="deskripsi" class="form-control form-control-sm" value="{{ $paket->deskripsi }}" required>
          </div>
          <div class="mb-2">
            <label class="form-label fw-semibold">Detail Layanan</label>
            <textarea name="detail" class="form-control form-control-sm" rows="2">{{ $paket->detail }}</textarea>
          </div>
          <div class="mb-2">
            <label class="form-label fw-semibold">Harga (Rp)</label>
            <input type="number" name="harga" class="form-control form-control-sm" value="{{ $paket->harga }}" min="1000" required>
          </div>
          <div class="mb-2">
            <label class="form-label fw-semibold">Status</label>
            <select name="status" class="form-select form-select-sm" required>
              <option value="Aktif" @selected($paket->status === 'Aktif')>Aktif</option>
              <option value="Nonaktif" @selected($paket->status === 'Nonaktif')>Nonaktif</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-sm btn-custom">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
@endforeach

{{--
  Modal Tambah MUA: form method POST ke route mua.simpan dengan token @csrf
  dan enctype multipart/form-data karena bisa mengunggah foto MUA. Field
  password di modal ini bernama password (berbeda dari field pswd pada form
  login), dan status MUA dipilih Tersedia atau Libur.
--}}
<div class="modal fade" id="modalTambahMua" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form action="{{ route('mua.simpan') }}" method="POST" enctype="multipart/form-data" class="modal-content">
      @csrf
      <div class="modal-header">
        <h6 class="modal-title fw-bold text-brand">Tambah Mitra MUA</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body small">
        <div class="mb-2">
          <label class="form-label fw-semibold">Foto MUA (Opsional)</label>
          <input type="file" name="foto" class="form-control form-control-sm" accept="image/*">
        </div>
        <div class="mb-2">
          <label class="form-label fw-semibold">Nama MUA</label>
          <input type="text" name="nama_mua" class="form-control form-control-sm" required>
        </div>
        <div class="mb-2">
          <label class="form-label fw-semibold">Email</label>
          <input type="email" name="email" class="form-control form-control-sm" required>
        </div>
        <div class="mb-2">
          <label class="form-label fw-semibold">Password</label>
          <input type="password" name="password" class="form-control form-control-sm" minlength="6" required>
        </div>
        <div class="mb-2">
          <label class="form-label fw-semibold">Spesialisasi</label>
          <input type="text" name="spesialisasi" class="form-control form-control-sm" required>
        </div>
        <div class="mb-2">
          <label class="form-label fw-semibold">Pengalaman</label>
          <input type="text" name="pengalaman" class="form-control form-control-sm" placeholder="Contoh: 5 Tahun" required>
        </div>
        <div class="mb-2">
          <label class="form-label fw-semibold">Kontak</label>
          <input type="text" name="kontak" class="form-control form-control-sm" required>
        </div>
        <div class="mb-2">
          <label class="form-label fw-semibold">Status</label>
          <select name="status" class="form-select form-select-sm" required>
            <option value="Tersedia">Tersedia</option>
            <option value="Libur">Libur</option>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-sm btn-custom">Simpan</button>
      </div>
    </form>
  </div>
</div>

{{--
  Modal Edit MUA dibuat satu per MUA lewat @foreach. Form method POST ke
  route mua.update dengan id MUA, token @csrf, dan multipart/form-data untuk
  foto pengganti opsional; field terisi data MUA saat ini, @selected
  menandai statusnya, dan tidak ada field password pada form edit ini.
--}}
@foreach ($muas ?? [] as $mua)
  <div class="modal fade" id="modalEditMua{{ $mua->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <form action="{{ route('mua.update', $mua->id) }}" method="POST" enctype="multipart/form-data" class="modal-content">
        @csrf
        <div class="modal-header">
          <h6 class="modal-title fw-bold text-brand">Edit Mitra MUA</h6>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body small">
          <div class="mb-2">
            <label class="form-label fw-semibold">Foto MUA (Opsional)</label>
            <input type="file" name="foto" class="form-control form-control-sm" accept="image/*">
          </div>
          <div class="mb-2">
            <label class="form-label fw-semibold">Nama MUA</label>
            <input type="text" name="nama_mua" class="form-control form-control-sm" value="{{ $mua->nama_mua }}" required>
          </div>
          <div class="mb-2">
            <label class="form-label fw-semibold">Email</label>
            <input type="email" name="email" class="form-control form-control-sm" value="{{ $mua->email }}" required>
          </div>
          <div class="mb-2">
            <label class="form-label fw-semibold">Spesialisasi</label>
            <input type="text" name="spesialisasi" class="form-control form-control-sm" value="{{ $mua->spesialisasi }}" required>
          </div>
          <div class="mb-2">
            <label class="form-label fw-semibold">Pengalaman</label>
            <input type="text" name="pengalaman" class="form-control form-control-sm" value="{{ $mua->pengalaman }}" required>
          </div>
          <div class="mb-2">
            <label class="form-label fw-semibold">Kontak</label>
            <input type="text" name="kontak" class="form-control form-control-sm" value="{{ $mua->kontak }}" required>
          </div>
          <div class="mb-2">
            <label class="form-label fw-semibold">Status</label>
            <select name="status" class="form-select form-select-sm" required>
              <option value="Tersedia" @selected($mua->status === 'Tersedia')>Tersedia</option>
              <option value="Libur" @selected($mua->status === 'Libur')>Libur</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-sm btn-custom">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
@endforeach

{{--
  Modal Tolak Pembayaran dibuat satu per pesanan yang menunggu verifikasi,
  id-nya disamakan dengan target tombol Tolak di tabel. Form method POST ke
  route admin.pesanan.tolak dengan id pesanan dan token @csrf; alasan
  penolakan wajib diisi dan nantinya tampil di kartu pesanan pelanggan.
--}}
@foreach ($perluVerifikasi ?? [] as $pesanan)
  <div class="modal fade" id="modalTolak{{ $pesanan->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <form action="{{ route('admin.pesanan.tolak', $pesanan->id) }}" method="POST" class="modal-content">
        @csrf
        <div class="modal-header">
          <h6 class="modal-title fw-bold text-danger">Tolak Pembayaran ({{ $pesanan->no_pesanan }})</h6>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body small">
          <div class="mb-2">
            <label for="alasan_penolakan_{{ $pesanan->id }}" class="form-label fw-semibold">Alasan Penolakan:</label>
            <textarea id="alasan_penolakan_{{ $pesanan->id }}" name="alasan_penolakan" class="form-control form-control-sm" rows="3" placeholder="Contoh: Bukti transfer buram atau nominal tidak sesuai" required></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-sm btn-danger">Kirim Penolakan</button>
        </div>
      </form>
    </div>
  </div>
@endforeach
@endsection
