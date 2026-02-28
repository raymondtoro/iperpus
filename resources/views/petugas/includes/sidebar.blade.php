<!-- Sidebar Petugas -->
<aside class="sidebar">
    <div class="sidebar-header">
        <div class="logo">
            <i class="fas fa-book"></i>
            <span>iPerpus</span>
        </div>
    </div>

    <nav class="sidebar-nav">
        <a href="{{ route('petugas.dashboard') }}" class="nav-item {{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}">
            <i class="fas fa-home"></i>
            <span>Dashboard</span>
        </a>
        <a href="{{ route('petugas.buku') }}" class="nav-item {{ request()->routeIs('petugas.buku*') ? 'active' : '' }}">
            <i class="fas fa-book"></i>
            <span>Buku</span>
        </a>
        <a href="{{ route('petugas.peminjaman') }}" class="nav-item {{ request()->routeIs('petugas.peminjaman') ? 'active' : '' }}">
            <i class="fas fa-book-reader"></i>
            <span>Pengembalian</span>
        </a>
        <a href="{{ route('petugas.konfirmasi') }}" class="nav-item {{ request()->routeIs('petugas.konfirmasi') ? 'active' : '' }}">
            <i class="fas fa-check-square"></i>
            <span>Konfirmasi</span>
        </a>
        <a href="{{ route('petugas.denda') }}" class="nav-item {{ request()->routeIs('petugas.denda') ? 'active' : '' }}">
            <i class="fas fa-money-bill-wave"></i>
            <span>Denda</span>
        </a>
        <a href="{{ route('petugas.ulasan') }}" class="nav-item {{ request()->routeIs('petugas.ulasan') ? 'active' : '' }}">
            <i class="fas fa-comments"></i>
            <span>Ulasan</span>
        </a>
    </nav>

    <form method="POST" action="{{ route('logout') }}" class="sidebar-footer">
        @csrf
        <button type="submit" class="logout-btn">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
        </button>
    </form>
</aside>
