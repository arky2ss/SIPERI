<!DOCTYPE html>
<html lang="en">

<head>
  <title>Daftar Pelanggan - SIPERI</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap 5 CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  <style>
    body {
      background-color: #f7f9f2;
      /* Warna latar belakang halaman */
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    /* Style tombol masuk */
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
  @include('layouts.navbar')

  <div class="card shadow-sm p-4 m-auto my-4" style="width: 100%; max-width: 400px; border-radius: 10px;">
    <div class="text-center mb-4">
      <h4 class="fw-bold" style="color: #4e2d2d;">SIPERI</h4>
      <p class="text-muted small m-0">Silahkan daftar akun Pelanggan baru</p>
    </div>

    @if ($errors->any())
      <div class="alert alert-danger small py-2 mb-3">{{ $errors->first() }}</div>
    @endif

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
        Sudah punya akun? <a href="{{ route('login_pelanggan') }}" class="text-decoration-none fw-semibold" style="color: #633a3a;">Masuk</a>
      </div>
    </form>
  </div>

</body>

</html>
