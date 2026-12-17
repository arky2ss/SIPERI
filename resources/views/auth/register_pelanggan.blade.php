<!DOCTYPE html>
<html lang="en">

<head>
  <title>Daftar Pelanggan - SIPERI</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  <style>
    body {
      background-color: #f7f9f2;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    .btn-custom {
      background-color: #633a3a !important;
      border-color: #633a3a !important;
      color: #ffffff !important;
    }

    .btn-custom:hover,
    .btn-custom:focus {
      background-color: #4e2d2d !important;
      border-color: #4e2d2d !important;
      color: #ffffff !important;
    }
  </style>
</head>

<body>
  {{--
    Halaman Daftar (Register) Pelanggan: halaman HTML utuh dengan head dan
    Bootstrap sendiri (tidak memakai @extends layouts.app), navbar disisipkan
    lewat @include. Hanya Pelanggan yang bisa mendaftar sendiri; akun Admin
    dan MUA tidak dibuat lewat halaman publik seperti ini.
  --}}
  @include('layouts.navbar')

  <div class="card shadow-sm p-4 m-auto my-4" style="width: 100%; max-width: 400px; border-radius: 10px;">
    <div class="text-center mb-4">
      <h4 class="fw-bold" style="color: #4e2d2d;">SIPERI</h4>
      <p class="text-muted small m-0">Silahkan daftar akun Pelanggan baru</p>
    </div>

    {{--
      Pesan error validasi pendaftaran (misalnya email sudah dipakai);
      ditampilkan pesan pertama saja.
    --}}
    @if ($errors->any())
      <div class="alert alert-danger small py-2 mb-3">{{ $errors->first() }}</div>
    @endif

    {{--
      Form pendaftaran dikirim method POST ke route pelanggan.register.submit
      dengan token @csrf. Field name, email, dan phone memakai old() agar isian
      bertahan setelah gagal validasi. Field password bernama pswd (id-nya pwd)
      dan tidak diisi ulang; pengamanan (hash) password dilakukan di sisi
      server, bukan di view ini.
    --}}
    <form action="{{ route('pelanggan.register.submit') }}" method="POST">
      @csrf
      <div class="mb-3">
        <label for="name">Nama Lengkap:</label>
        <input type="text" class="form-control" id="name" placeholder="Enter name" name="name" value="{{ old('name') }}" required>
      </div>

      <div class="mb-3">
        <label for="email">Email:</label>
        <input type="email" class="form-control" id="email" placeholder="Enter email" name="email" value="{{ old('email') }}" required>
      </div>

      <div class="mb-3">
        <label for="phone">Nomor HP / WhatsApp:</label>
        <input type="tel" class="form-control" id="phone" placeholder="Enter phone number" name="phone" value="{{ old('phone') }}" required>
      </div>

      <div class="mb-3">
        <label for="pwd">Password:</label>
        <input type="password" class="form-control" id="pwd" placeholder="Enter password" name="pswd" required>
      </div>

      <button type="submit" class="btn btn-custom btn-sm w-100 py-2 fw-semibold">DAFTAR</button>

      <div class="text-center mt-3 small text-muted">
        {{--
          Link Masuk menuju halaman login_pelanggan bagi yang sudah punya akun.
        --}}
        Sudah punya akun? <a href="{{ route('login_pelanggan') }}" class="text-decoration-none fw-semibold" style="color: #633a3a;">Masuk</a>
      </div>
    </form>
  </div>

</body>

</html>
