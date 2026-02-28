<!-- Sidebar -->
<aside class="sidebar">
    <div class="sidebar-header">
        <div class="logo">
            <i class="fas fa-book"></i>
            <span>iPerpus</span>
        </div>
    </div>

    <nav class="sidebar-nav">
        <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fas fa-home"></i>
            <span>Dashboard</span>
        </a>
        <a href="{{ route('buku.index') }}" class="nav-item {{ request()->routeIs('buku.*') ? 'active' : '' }}">
            <i class="fas fa-book"></i>
            <span>Buku</span>
        </a>
        <a href="{{ route('kategori.index') }}" class="nav-item {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
            <i class="fas fa-tag"></i>
            <span>Kategori</span>
        </a>
        <a href="{{ route('admin.peminjaman') }}" class="nav-item {{ request()->routeIs('admin.peminjaman') ? 'active' : '' }}">
            <i class="fas fa-book-reader"></i>
            <span>Peminjaman</span>
        </a>
        <a href="{{ route('admin.denda') }}" class="nav-item {{ request()->routeIs('admin.denda') ? 'active' : '' }}">
            <i class="fas fa-money-bill-wave"></i>
            <span>Denda</span>
        </a>
        <a href="{{ route('admin.manajemen.akun') }}" class="nav-item {{ request()->routeIs('admin.manajemen.akun') ? 'active' : '' }}">
            <i class="fas fa-users"></i>
            <span>Kelola Akun</span>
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
