<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Admin iPerpus</title>
    
    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/petugas-layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Custom CSS -->
    @yield('css')
    
    <style>
        /* ===== SIDEBAR - SAMA DENGAN PETUGAS ===== */
        .sidebar {
            width: 200px !important;
            background: linear-gradient(180deg, #a78bfa, #d8b4fe) !important;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            display: flex;
            flex-direction: column;
            z-index: 100;
            transition: width 0.3s ease;
            overflow: hidden;
            padding: 12px 10px !important;
            box-sizing: border-box;
            border-right: none !important;
        }

        .sidebar.hide {
            width: 55px !important;
            padding: 12px 5px !important;
        }

        /* Header */
        .sidebar-header {
            display: flex;
            flex-direction: row;
            align-items: center;
            gap: 12px;
            padding-bottom: 15px;
            margin-bottom: 10px;
            border-bottom: 1px solid transparent !important;
        }

        .menu-toggle {
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255,255,255,0.25);
            border: none;
            color: white;
            font-size: 16px;
            padding: 6px 10px;
            border-radius: 6px;
            cursor: pointer;
            margin-left: -5px;
        }

        /* Logo */
        .logo {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 16px !important;
            font-weight: 600;
            color: white;
            margin: 0 !important;
            padding: 0 !important;
            border-bottom: none !important;
        }

        .logo img {
            height: 20px !important;
            width: auto;
            object-fit: contain;
        }

        .logo span {
            color: white;
        }

        .sidebar.hide .logo span {
            display: none;
        }

        .sidebar.hide .logo {
            justify-content: center;
        }

        /* Menu */
        .menu {
            list-style: none !important;
            padding: 0 !important;
            margin: 0 !important;
            display: flex !important;
            flex-direction: column;
            gap: 10px !important;
            flex: 1;
        }

        .menu li {
            margin: 0 !important;
            padding: 0 !important;
        }

        .menu li a {
            display: flex !important;
            align-items: center !important;
            gap: 10px !important;
            padding: 10px 12px !important;
            color: white !important;
            text-decoration: none !important;
            border-radius: 6px !important;
            transition: all 0.2s ease;
            font-size: 14px !important;
        }

        .menu li a i {
            width: 18px !important;
            text-align: center !important;
            font-size: 16px !important;
            color: white !important;
            flex-shrink: 0;
        }

        .menu li a:hover, .menu li a.active {
            background: rgba(255, 255, 255, 0.2) !important;
        }

        .sidebar.hide .menu li a {
            justify-content: center;
            padding: 12px 0 !important;
            margin: 4px 0 !important;
        }

        /* Logout */
        .logout-form {
            margin-top: auto;
            padding-top: 8px;
            border-top: 1px solid rgba(255,255,255,0.2);
        }

        .logout-form button {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 12px;
            background: rgba(255,255,255,0.1);
            border: none;
            color: white;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            font-family: 'Poppins', sans-serif;
        }

        .sidebar.hide .logout-form button {
            padding: 8px 0;
        }

        /* Main Content */
        .main {
            margin-left: 200px !important;
            padding: 25px !important;
            min-height: 100vh;
            transition: margin-left 0.3s ease;
        }

        .sidebar.hide ~ .main {
            margin-left: 55px !important;
        }

        /* User Icon */
        .user-icon {
            position: absolute;
            top: 15px;
            right: 30px;
            z-index: 10;
        }

        .user-icon a {
            color: black;
            font-size: 28px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }

        /* Container */
        .container {
            position: relative;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 55px !important;
            }
            .sidebar .logo span,
            .sidebar .menu li a span,
            .sidebar .logout-form button span {
                display: none;
            }
            .sidebar .menu li a,
            .sidebar .logout-form button {
                justify-content: center;
                padding: 8px 0;
            }
            .main {
                margin-left: 55px !important;
            }
        }
    </style>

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
</head>
<body style="margin: 0; padding: 0;">
    
<!-- User Icon -->
<div class="user-icon">
    <a href="{{ route('admin.profile') }}">
        <i class="fas fa-user-circle"></i>
    </a>
</div>

<div class="container">
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <!-- Header: Hamburger + Logo -->
        <div class="sidebar-header">
            <button class="menu-toggle" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>
            
            <div class="logo">
                <img src="{{ asset('assets/logolanding.jpg') }}" alt="Logo IPerpus">
                <span>IPerpus</span>
            </div>
        </div>

        <!-- Menu - MENU ADMIN -->
        <ul class="menu">
            <li><a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="fas fa-home"></i> <span>Dashboard</span></a></li>
            <li><a href="{{ route('buku.index') }}" class="{{ request()->routeIs('buku.*') ? 'active' : '' }}"><i class="fas fa-book"></i> <span>Buku</span></a></li>
            <li><a href="{{ route('kategori.index') }}" class="{{ request()->routeIs('kategori.*') ? 'active' : '' }}"><i class="fas fa-tag"></i> <span>Kategori</span></a></li>
            <li><a href="{{ route('admin.konfirmasi') }}" class="{{ request()->routeIs('admin.konfirmasi') ? 'active' : '' }}"><i class="fas fa-book-reader"></i> <span>Konfirmasi</span></a></li>
            <li><a href="{{ route('admin.denda') }}" class="{{ request()->routeIs('admin.denda') ? 'active' : '' }}"><i class="fas fa-money-bill-wave"></i> <span>Denda</span></a></li>
            <li><a href="{{ route('admin.ulasan') }}" class="{{ request()->routeIs('admin.ulasan') ? 'active' : '' }}"><i class="fas fa-comments"></i> <span>Ulasan</span></a></li>
            <li><a href="{{ route('admin.manajemen.akun') }}" class="{{ request()->routeIs('admin.manajemen.akun') ? 'active' : '' }}"><i class="fas fa-users"></i> <span>Kelola Akun</span></a></li>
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

@yield('js')
</body>
</html>