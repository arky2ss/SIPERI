<style>
  html {
    scroll-behavior: smooth;
  }

  #paket {
    scroll-margin-top: 90px;
  }

  .navbar-custom {
    background-color: #633a3a !important;
  }

  .navbar-custom .navbar-brand {
    color: #f7f9f2 !important;
    font-weight: 700;
    letter-spacing: 1px;
  }

  .navbar-custom .nav-link {
    color: #f7f9f2 !important;
    font-weight: 500;
    padding: 0.5rem 1rem !important;
  }

  .navbar-custom .nav-link:hover,
  .navbar-custom .nav-link.active {
    color: #ffffff !important;
    text-decoration: underline;
    text-underline-offset: 4px;
  }
</style>

<nav class="navbar navbar-expand navbar-custom shadow-sm">
  <div class="container" style="max-width: 960px;">
    <a class="navbar-brand" href="{{ route('beranda') }}">SIPERI</a>

    <ul class="navbar-nav ms-auto align-items-center">
      <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('beranda') ? 'active' : '' }}"
          href="{{ route('beranda') }}">Beranda</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="{{ route('beranda') }}#paket">Pilih Paket</a>
      </li>
      @if (session()->has('pelanggan_id'))
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('pesanan_saya') ? 'active' : '' }}"
            href="{{ route('pesanan_saya') }}">Pesanan Saya</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('profil_pelanggan') ? 'active' : '' }}"
            href="{{ route('profil_pelanggan') }}">Profil</a>
        </li>
        <li class="nav-item ms-2">
          <span class="badge rounded-pill bg-light text-dark px-3 py-2 small">
            {{ session('pelanggan_nama') ?? 'Pelanggan' }}
          </span>
        </li>
        <li class="nav-item ms-2">
          <form action="{{ route('logout') }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-outline-light btn-sm px-2 py-1">Keluar</button>
          </form>
        </li>
      @else
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('login_pelanggan') ? 'active' : '' }}"
            href="{{ route('login_pelanggan') }}">Masuk</a>
        </li>
      @endif
    </ul>
  </div>
</nav>
