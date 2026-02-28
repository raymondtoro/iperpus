<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ganti Password Petugas - iPerpus</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .main {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: calc(100vh - 100px);
            padding: 30px;
        }

        .change-password-box {
            background: white;
            border-radius: 22px;
            border: 4px solid #5b8fdb;
            padding: 45px;
            max-width: 500px;
            width: 100%;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            margin: 0 auto 15px;
            background: linear-gradient(135deg, #c8c4f4 0%, #d4cafe 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            font-size: 48px;
            color: white;
            transition: all 0.3s;
            position: relative;
            background-size: cover;
            background-position: center;
        }

        .page-title {
            text-align: center;
            color: #a78bfa;
            font-size: 22px;
            font-weight: 600;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 22px;
            position: relative;
        }

        .form-label {
            display: flex;
            gap: 8px;
            align-items: center;
            font-weight: 600;
            color: #2d3748;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .password-field-icon {
            color: #936bb8;
        }

        .form-input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .form-input {
            width: 100%;
            padding: 11px 40px 11px 14px;
            border: 1px solid #e0e0e0;
            border-radius: 7px;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            color: #2d3748;
            background: white;
            transition: 0.3s;
        }

        .form-input:focus {
            outline: none;
            border-color: #936bb8;
            box-shadow: 0 0 0 3px rgba(147, 107, 184, 0.1);
        }

        .toggle-password-btn {
            position: absolute;
            right: 12px;
            background: none;
            border: none;
            cursor: pointer;
            color: #936bb8;
            font-size: 14px;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .toggle-password-btn:hover {
            opacity: 0.7;
        }

        .form-actions {
            display: flex;
            gap: 12px;
            margin-top: 35px;
        }

        .btn-cancel {
            flex: 1;
            padding: 12px;
            background: linear-gradient(135deg, #c5c5c5, #d5d5d5);
            color: white;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            transition: 0.3s;
        }

        .btn-cancel:hover {
            background: linear-gradient(135deg, #b5b5b5, #c5c5c5);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .btn-save {
            flex: 1;
            padding: 12px;
            background: linear-gradient(135deg, #936bb8, #b896d4);
            color: white;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            transition: 0.3s;
        }

        .btn-save:hover {
            background: linear-gradient(135deg, #854ba8, #a878c4);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(147, 107, 184, 0.3);
        }

        .error-message {
            color: #dc2626;
            font-size: 12px;
            margin-top: 5px;
        }
    </style>
</head>
<body>
<div class="navbar" style="position: fixed; top: 0; right: 0; height: 70px; background: linear-gradient(180deg, #a78bfa, #d8b4fe); padding: 15px 25px; display: flex; align-items: center; gap: 15px; z-index: 100; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
    <a href="{{ route('petugas.profile') }}" style="color: white; font-size: 28px; text-decoration: none; display: flex; align-items: center; transition: all 0.3s;">
        <i class="fas fa-user-circle"></i>
    </a>
</div>
<div class="container" style="margin-top: 70px;">
    <div class="sidebar" id="sidebar">
        <button id="menuToggle" onclick="toggleSidebar()" style="position: absolute; top: 15px; left: 10px; background: rgba(255,255,255,0.2); border: none; color: white; font-size: 18px; padding: 6px 8px; border-radius: 6px; cursor: pointer; z-index: 10;">
            <i class="fas fa-bars"></i>
        </button>
        <div class="logo"><img src="{{ asset('assets/logolanding.jpg') }}" alt="Logo IPerpus"> <span>IPerpus</span></div>
        <ul class="menu">
            <li><a href="{{ route('petugas.dashboard') }}"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="{{ route('petugas.buku') }}"><i class="fas fa-book"></i> Buku</a></li>
            <li><a href="{{ route('petugas.pengembalian') }}"><i class="fas fa-undo"></i> Pengembalian</a></li>
            <li><a href="{{ route('petugas.konfirmasi') }}"><i class="fas fa-check-square"></i> Konfirmasi</a></li>
            <li><a href="{{ route('petugas.denda') }}"><i class="fas fa-money-bill-wave"></i> Denda</a></li>
        </ul>
        <form method="POST" action="{{ route('logout') }}" class="logout-form">
            @csrf
            <button type="submit"><i class="fas fa-sign-out-alt"></i> Logout</button>
        </form>
    </div>

    <div class="main">
        <div class="change-password-box">
            <div class="profile-avatar"></div>

            <h1 class="page-title">Ganti Password</h1>

            <form method="POST" action="{{ route('petugas.change-password.update') }}">
                @csrf

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-lock"></i> Password Lama
                    </label>
                    <div class="form-input-wrapper">
                        <input type="password" class="form-input" id="passwordLama" name="password_lama" required>
                        <i class="fas fa-lock password-field-icon"></i>
                        <button type="button" class="toggle-password-btn" onclick="togglePassword('passwordLama')">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    @error('password_lama')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-lock"></i> Password Baru
                    </label>
                    <div class="form-input-wrapper">
                        <input type="password" class="form-input" id="passwordBaru" name="password_baru" required>
                        <i class="fas fa-lock password-field-icon"></i>
                        <button type="button" class="toggle-password-btn" onclick="togglePassword('passwordBaru')">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    @error('password_baru')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-lock"></i> Konfirmasi Password Baru
                    </label>
                    <div class="form-input-wrapper">
                        <input type="password" class="form-input" id="passwordConfirm" name="password_baru_confirmation" required>
                        <i class="fas fa-lock password-field-icon"></i>
                        <button type="button" class="toggle-password-btn" onclick="togglePassword('passwordConfirm')">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="button" class="btn-cancel" onclick="window.location.href='{{ route('petugas.profile') }}'">Batal</button>
                    <button type="submit" class="btn-save">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function togglePassword(fieldId) {
    const field = document.getElementById(fieldId);
    if (field.type === 'password') {
        field.type = 'text';
    } else {
        field.type = 'password';
    }
}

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

<script src="{{ asset('js/admin.js') }}"></script>
</body>
</html>
