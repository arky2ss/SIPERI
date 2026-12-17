<!DOCTYPE html>
<html lang="en">

<head>
  <title>Login - SIPERI</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  <style>
    body {
      background-color: #f7f9f2;
      height: 100vh;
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
    Halaman Login Admin: halaman HTML utuh dengan head dan Bootstrap sendiri
    (tidak memakai @extends layouts.app), navbar disisipkan lewat @include.
    Tidak ada link daftar di sini karena akun Admin tidak dibuat lewat
    pendaftaran publik.
  --}}
  @include('layouts.navbar')
  <div class="card shadow-sm p-4 m-auto" style="width: 100%; max-width: 380px; border-radius: 10px;">
    <div class="text-center mb-4">
      <h4 class="fw-bold" style="color: #4e2d2d;">SIPERI</h4>
      <p class="text-muted small m-0">Silahkan masuk ke akun Admin</p>
    </div>

    {{--
      Pesan kilat sukses dari session, misalnya setelah logout, tampil sekali.
    --}}
    @if (session('success'))
      <div class="alert alert-success small py-2 mb-3">{{ session('success') }}</div>
    @endif

    {{--
      Pesan error jika login Admin gagal; ditampilkan pesan pertama saja.
    --}}
    @if ($errors->any())
      <div class="alert alert-danger small py-2 mb-3">{{ $errors->first() }}</div>
    @endif

    {{--
      Form login Admin dikirim method POST ke route admin.login.submit dengan
      token @csrf. Field email memakai old('email'); field password bernama
      pswd (id-nya pwd). Perhatikan: input password Admin ini tidak memakai
      atribut required, berbeda dari form login Pelanggan dan MUA.
    --}}
    <form action="{{ route('admin.login.submit') }}" method="POST">
      @csrf
      <div class="mb-3 mt-3">
        <label for="email">Email:</label>
        <input type="email" class="form-control" id="email" placeholder="Enter email" name="email" value="{{ old('email') }}" required>
      </div>

      <div class="mb-3">
        <label for="pwd">Password:</label>
        <input type="password" class="form-control" id="pwd" placeholder="Enter password" name="pswd">
      </div>

      <button type="submit" class="btn btn-custom btn-sm w-100 py-2 fw-semibold">MASUK</button>
    </form>
  </div>

</body>

</html>
