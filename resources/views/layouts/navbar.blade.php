<style>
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
        <a class="nav-link {{ request()->routeIs('beranda') ? 'active' : '' }}" href="{{ route('beranda') }}">Beranda</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="{{ route('beranda') }}#paket">Paket</a>
      </li>
      <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('login_pelanggan') ? 'active' : '' }}" href="{{ route('login_pelanggan') }}">Masuk</a>
      </li>
    </ul>
  </div>
</nav>
