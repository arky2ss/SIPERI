{{--
  Halaman Profil Pelanggan: mengubah nama, email, dan nomor HP akun yang
  sedang login. Data dari Controller: $pelanggan milik session login.
--}}
@extends('layouts.app')

@section('title', 'Profil Pelanggan - SIPERI')

@section('content')
<div class="container py-5" style="max-width: 640px;">
  <div class="card card-custom shadow-sm p-4 p-md-5">
    <h3 class="fw-bold text-brand mb-1">Profil Pelanggan</h3>
    <p class="text-muted small mb-4">Ubah nama, email, dan nomor HP akun Anda.</p>

    {{--
      Pesan kilat sukses dari session setelah profil berhasil disimpan.
    --}}
    @if (session('success'))
      <div class="alert alert-success small py-2 mb-4">{{ session('success') }}</div>
    @endif

    {{--
      Daftar semua pesan error validasi lewat @foreach atas $errors->all(),
      satu baris untuk tiap error.
    --}}
    @if ($errors->any())
      <div class="alert alert-danger small py-2 mb-4">
        <ul class="mb-0 ps-3">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    {{--
      Form profil dikirim method POST ke route pelanggan.profil.update dengan
      token @csrf. Field nama_lengkap, email, dan no_hp terisi data pelanggan
      saat ini; pola old('field', nilai lama) mempertahankan isian terakhir
      jika validasi gagal. Email di sini adalah email untuk login Pelanggan.
      Form ini tidak memuat field password.
    --}}
    <form action="{{ route('pelanggan.profil.update') }}" method="POST">
      @csrf

      <div class="mb-3">
        <label for="nama_lengkap" class="form-label small fw-semibold">Nama Lengkap:</label>
        <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap"
          value="{{ old('nama_lengkap', $pelanggan->nama_lengkap) }}" required>
      </div>

      <div class="mb-3">
        <label for="email" class="form-label small fw-semibold">Email:</label>
        <input type="email" class="form-control" id="email" name="email"
          value="{{ old('email', $pelanggan->email) }}" required>
        <div class="form-text small">Email ini dipakai untuk masuk sebagai Pelanggan.</div>
      </div>

      <div class="mb-4">
        <label for="no_hp" class="form-label small fw-semibold">Nomor HP / WhatsApp:</label>
        <input type="text" class="form-control" id="no_hp" name="no_hp"
          value="{{ old('no_hp', $pelanggan->no_hp) }}" required>
      </div>

      <button type="submit" class="btn btn-custom w-100 py-2 fw-semibold">
        Simpan Profil
      </button>

      <div class="text-center mt-3">
        {{--
          Link kembali ke Pesanan Saya tanpa menyimpan perubahan.
        --}}
        <a href="{{ route('pesanan_saya') }}" class="small text-decoration-none fw-semibold" style="color: #633a3a;">
          <i class="bi bi-arrow-left"></i> Kembali ke Pesanan Saya
        </a>
      </div>
    </form>
  </div>
</div>
@endsection
