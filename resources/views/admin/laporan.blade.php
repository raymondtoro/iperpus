<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan - Admin iPerpus</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .laporan-container {
            padding: 20px;
            background: #f9fafb;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .laporan-title {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 20px;
            color: #333;
        }

        .laporan-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }

        .laporan-stat-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.08);
            border-left: 4px solid #818cf8;
        }

        .laporan-stat-card h4 {
            color: #666;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .laporan-stat-card .value {
            font-size: 28px;
            font-weight: 700;
            color: #818cf8;
        }

        .laporan-table-section {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.08);
        }

        .laporan-table-section h3 {
            margin-bottom: 15px;
            color: #333;
            font-size: 16px;
        }

        .laporan-table {
            width: 100%;
            border-collapse: collapse;
        }

        .laporan-table thead {
            background: #f3f4f6;
        }

        .laporan-table th {
            padding: 12px;
            text-align: left;
            font-size: 13px;
            font-weight: 600;
            color: #666;
            border-bottom: 1px solid #e5e7eb;
        }

        .laporan-table td {
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 13px;
            color: #555;
        }

        .laporan-table tbody tr:hover {
            background: #f9fafb;
        }

        .print-button {
            background: #16a34a;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            margin-bottom: 0;
            transition: all 0.3s ease;
        }

        .print-button:hover {
            background: #15803d;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(22, 163, 74, 0.4);
        }

        @media print {
            .sidebar, .print-button {
                display: none;
            }
            .main {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
<div class="navbar" style="position: fixed; top: 0; right: 0; height: 70px; background: linear-gradient(180deg, #a78bfa, #d8b4fe); padding: 15px 25px; display: flex; align-items: center; gap: 15px; z-index: 100; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
    <a href="{{ route('admin.profile') }}" style="color: white; font-size: 28px; text-decoration: none; display: flex; align-items: center; transition: all 0.3s;">
        <i class="fas fa-user-circle"></i>
    </a>
</div>
<div class="container" style="margin-top: 70px;">
    <div class="sidebar" id="sidebar">
        <button id="menuToggle" onclick="toggleSidebar()" style="position: absolute; top: 15px; left: 10px; background: rgba(255,255,255,0.2); border: none; color: white; font-size: 18px; padding: 6px 8px; border-radius: 6px; cursor: pointer; z-index: 10;"><i class="fas fa-bars"></i></button>
        <div class="logo"><img src="{{ asset('assets/logolanding.jpg') }}" alt="Logo IPerpus"> <span>IPerpus</span></div>
        <ul class="menu">
            <li><a href="{{ route('admin.dashboard') }}"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="{{ route('buku.index') }}"><i class="fas fa-book"></i> Buku</a></li>
            <li><a href="{{ route('kategori.index') }}"><i class="fas fa-tag"></i> Kategori</a></li>
            <li><a href="{{ route('admin.peminjaman') }}"><i class="fas fa-book-reader"></i> Peminjaman</a></li>
            <li><a href="{{ route('admin.denda') }}"><i class="fas fa-money-bill-wave"></i> Denda</a></li>
            <li><a href="{{ route('admin.manajemen.akun') }}"><i class="fas fa-users"></i> Kelola Akun</a></li>
        </ul>
        <form method="POST" action="{{ route('logout') }}" class="logout-form">
            @csrf
            <button type="submit"><i class="fas fa-sign-out-alt"></i> Logout</button>
        </form>
    </div>

    <div class="main">
        <h1 style="margin-top: 0; margin-bottom: 25px;">Laporan Peminjaman</h1>
        
        <a href="{{ route('admin.laporan.pdf') }}" class="print-button" style="display: inline-block;">
            <i class="fas fa-file-pdf"></i> Unduh PDF
        </a>


    </div>
</div>

<script src="{{ asset('js/admin.js') }}"></script>
<script>
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    if (sidebar) {
        sidebar.classList.toggle('hide');
        if (sidebar.classList.contains('hide')) {
            sessionStorage.setItem('sidebarState', 'hidden');
        } else {
            sessionStorage.setItem('sidebarState', 'visible');
        }
    }
}
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('sidebar');
    if (sidebar) {
        const sidebarState = sessionStorage.getItem('sidebarState');
        if (sidebarState === 'hidden') {
            sidebar.classList.add('hide');
        }
    }
});
</script>
</body>
</html>
