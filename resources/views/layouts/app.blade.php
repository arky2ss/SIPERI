{{--
  Layout utama SIPERI: kerangka HTML bersama untuk halaman Pelanggan,
  dashboard Admin, dan dashboard MUA. Halaman yang memakai @extends
  layouts.app mengisi judul lewat section title dan isi lewat section
  content; CSS/JS tambahan per halaman bisa dititipkan lewat stack styles
  dan stack scripts.
--}}
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  {{--
    Judul tab browser diambil dari section title halaman; teks kedua adalah
    judul bawaan jika halaman tidak mengisi section title.
  --}}
  <title>@yield('title', 'SIPERI - Sistem Pemesanan Paket Rias dan Resepsi')</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <style>
    body {
      background-color: #f7f9f2;
      color: #2d2d2d;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    .main-content {
      flex: 1;
    }

    .text-brand {
      color: #4e2d2d !important;
    }

    .bg-brand {
      background-color: #633a3a !important;
    }

    .btn-custom {
      background-color: #633a3a !important;
      border-color: #633a3a !important;
      color: #ffffff !important;
      border-radius: 8px;
      font-weight: 600;
      transition: background-color 0.15s ease, border-color 0.15s ease;
    }

    .btn-custom:hover,
    .btn-custom:focus {
      background-color: #4e2d2d !important;
      border-color: #4e2d2d !important;
      color: #ffffff !important;
    }

    .btn-outline-custom {
      background-color: transparent !important;
      border: 1.5px solid #633a3a !important;
      color: #633a3a !important;
      border-radius: 8px;
      font-weight: 600;
      transition: all 0.15s ease;
    }

    .btn-outline-custom:hover {
      background-color: #633a3a !important;
      color: #ffffff !important;
    }

    .card-custom {
      background-color: #ffffff;
      border: 1px solid #e5e7eb;
      border-radius: 10px;
    }
  </style>
  {{--
    Tempat CSS tambahan yang dititipkan halaman lewat @push('styles').
  --}}
  @stack('styles')
</head>
<body>

  {{--
    Navbar bersama disisipkan dari layouts.navbar, lalu isi halaman dari
    section content ditampilkan di dalam main lewat @yield('content').
  --}}
  @include('layouts.navbar')

  <main class="main-content">
    @yield('content')
  </main>

  {{--
    Kaki halaman: tahun berjalan dari date('Y') serta link Portal MUA dan
    Portal Admin menuju halaman login masing-masing role.
  --}}
  <footer class="py-4 mt-auto border-top text-center text-muted small" style="border-color: #e5e7eb !important;">
    <div class="container">
      <div class="row align-items-center gy-2">
        <div class="col-md-6 text-md-start">
          <span>&copy; {{ date('Y') }} <strong>SIPERI</strong> - Sistem Pemesanan Paket Rias dan Resepsi</span>
        </div>
        <div class="col-md-6 text-md-end">
          <a href="{{ route('login_mua') }}" class="text-decoration-none text-secondary me-2 hover-opacity">
            <i class="bi bi-brush me-1"></i>Portal MUA
          </a>
          <span class="text-muted me-2">·</span>
          <a href="{{ route('login_admin') }}" class="text-decoration-none text-secondary hover-opacity">
            <i class="bi bi-shield-lock me-1"></i>Portal Admin
          </a>
        </div>
      </div>
    </div>
  </footer>

  {{--
    JavaScript Bootstrap (untuk tab, modal, dan komponen interaktif lain),
    lalu stack scripts untuk JS tambahan titipan halaman.
  --}}
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  @stack('scripts')
</body>
</html>
