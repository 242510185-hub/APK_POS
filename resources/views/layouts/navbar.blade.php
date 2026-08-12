<nav class="navbar navbar-expand-lg navbar-dark custom-gradient-navbar shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold text-white" href="#">Hoodie Rucas</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0 position-relative w-100">
        <li class="nav-item">
          <a class="nav-link text-white {{ Request::is('beranda') ? 'active fw-semibold' : '' }}" aria-current="page" href="{{ route('beranda') }}">Beranda</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white {{ Request::is('admin/users') ? 'active fw-semibold' : '' }}" href="{{ route('admin.users') }}">Pengguna</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white {{ Request::is('produk') ? 'active fw-semibold' : '' }}" href="{{ route('produk.index') }}">Produk</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white {{ Request::is('penjualan') ? 'active fw-semibold' : '' }}" href="{{ route('penjualan.index') }}">Penjualan</a>
        </li>
        <li class="ms-lg-auto my-auto">
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm px-3">Keluar</button>
            </form>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Tambahkan CSS ini di dalam tag <style> atau file CSS Anda -->
<style>
  .custom-gradient-navbar {
    background: linear-gradient(135deg, #134e5e, #71b280) !important;
  }
  .navbar-nav .nav-link {
    color: rgba(255, 255, 255, 0.85) !important;
    transition: color 0.2s ease-in-out;
  }
  .navbar-nav .nav-link:hover,
  .navbar-nav .nav-link.active {
    color: #ffffff !important;
  }
</style>