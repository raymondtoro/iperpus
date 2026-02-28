<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Petugas iPerpus</title>
    
    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/petugas-layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Custom CSS -->
    @yield('css')
</head>
<body style="margin: 0; padding: 0;">
    
<!-- User Icon -->
<div class="user-icon">
    <a href="{{ route('petugas.profile') }}">
        <i class="fas fa-user-circle"></i>
    </a>
</div>

<div class="container">
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <!-- Header: Hamburger + Logo SEJAJAR -->
        <div class="sidebar-header">
            <button class="menu-toggle" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>
            
            <div class="logo">
                <img src="{{ asset('assets/logolanding.jpg') }}" alt="Logo IPerpus">
                <span>IPerpus</span>
            </div>
        </div>

        <!-- Menu -->
        <ul class="menu">
            <li><a href="{{ route('petugas.dashboard') }}" class="{{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}"><i class="fas fa-home"></i> <span>Dashboard</span></a></li>
            <li><a href="{{ route('petugas.buku') }}" class="{{ request()->routeIs('petugas.buku*') ? 'active' : '' }}"><i class="fas fa-book"></i> <span>Buku</span></a></li>
            <li><a href="{{ route('petugas.pengembalian') }}" class="{{ request()->routeIs('petugas.pengembalian') ? 'active' : '' }}"><i class="fas fa-undo"></i> <span>Pengembalian</span></a></li>
            <li><a href="{{ route('petugas.konfirmasi') }}" class="{{ request()->routeIs('petugas.konfirmasi') ? 'active' : '' }}"><i class="fas fa-check-square"></i> <span>Konfirmasi</span></a></li>
            <li><a href="{{ route('petugas.denda') }}" class="{{ request()->routeIs('petugas.denda') ? 'active' : '' }}"><i class="fas fa-money-bill-wave"></i> <span>Denda</span></a></li>
            <li><a href="{{ route('petugas.ulasan') }}" class="{{ request()->routeIs('petugas.ulasan') ? 'active' : '' }}"><i class="fas fa-comments"></i> <span>Ulasan</span></a></li>
        </ul>

        <!-- Logout -->
        <form method="POST" action="{{ route('logout') }}" class="logout-form">
            @csrf
            <button type="submit">
                <i class="fas fa-sign-out-alt"></i> 
                <span>Logout</span>
            </button>
        </form>
    </aside>

    <!-- Main Content -->
    <main class="main">
        @yield('content')
    </main>
</div>

<!-- JavaScript -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sidebar = document.getElementById('sidebar');
        const sidebarState = sessionStorage.getItem('sidebarState');
        if (sidebarState === 'hidden' && sidebar) {
            sidebar.classList.add('hide');
        }
    });

    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        if (sidebar) {
            sidebar.classList.toggle('hide');
            sessionStorage.setItem('sidebarState', sidebar.classList.contains('hide') ? 'hidden' : 'visible');
        }
    }
</script>

@yield('js')
</body>
</html>