@extends('layouts.admin')

@section('title', 'Ganti Password Admin')

@section('css')
<style>
        .main {
            display: flex;
            align-items: flex-start;
            justify-content: center;
            min-height: 100vh;
            padding: 30px;
            padding-top: 40px;
        }

        .change-password-box {
            background: white;
            border-radius: 22px;
            padding: 45px;
            max-width: 500px;
            width: 100%;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .avatar-section {
            text-align: center;
            margin-bottom: 40px;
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

        .profile-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .form-title {
            text-align: center;
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .password-field-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .password-field-icon {
            position: absolute;
            left: 12px;
            color: #999;
            font-size: 16px;
            pointer-events: none;
        }

        .password-field-label {
            color: #5a6c7d;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .form-input-password {
            width: 100%;
            padding: 11px 40px;
            padding-right: 45px;
            border: 1px solid #e0e0e0;
            border-radius: 7px;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            color: #2d3748;
            background: white;
            transition: 0.3s;
        }

        .form-input-password:focus {
            outline: none;
            border-color: #936bb8;
            box-shadow: 0 0 0 3px rgba(147, 107, 184, 0.1);
        }

        .password-toggle {
            position: absolute;
            right: 12px;
            background: none;
            border: none;
            color: #999;
            cursor: pointer;
            font-size: 16px;
            padding: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .password-toggle:hover {
            color: #666;
        }

        .form-actions {
            display: flex;
            gap: 12px;
            justify-content: center;
            margin-top: 35px;
        }

        .btn-cancel {
            background: #c5c5c5;
            color: white;
            padding: 11px 35px;
            border: none;
            outline: none;
            border-radius: 7px;
            cursor: pointer;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            transition: 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-cancel:hover {
            background: #b0b0b0;
            transform: translateY(-2px);
        }

        .btn-save {
            background: linear-gradient(135deg, #936bb8, #b896d4);
            color: white;
            padding: 11px 35px;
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
            color: #ef4444;
            font-size: 12px;
            margin-top: 5px;
        }
</style>
@endsection

@section('content')
        <div class="change-password-box">
            <div class="avatar-section">
                <div class="profile-avatar">
                    @if($user->foto_profil)
                        <img src="{{ asset('storage/profile/' . $user->foto_profil) }}" alt="Foto Profil">
                    @else
                        <i class="fas fa-user"></i>
                    @endif
                </div>
            </div>

            <div class="form-title">Ganti Password</div>

            @if ($errors->any())
                <div style="background: #fee; border: 1px solid #fcc; border-radius: 7px; padding: 12px; margin-bottom: 20px; color: #c00; font-size: 12px;">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('admin.change-password.update') }}">
                @csrf

                <div class="form-group">
                    <div class="password-field-label">
                        <i class="fas fa-lock"></i> Password Lama
                    </div>
                    <div class="password-field-wrapper">
                        <i class="fas fa-lock password-field-icon"></i>
                        <input 
                            type="password" 
                            name="password_lama" 
                            class="form-input-password" 
                            placeholder="••••••••"
                            id="passwordLama"
                            required
                        >
                        <button 
                            type="button" 
                            class="password-toggle" 
                            onclick="togglePassword('passwordLama')"
                        >
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="form-group">
                    <div class="password-field-label">
                        <i class="fas fa-lock"></i> Password Baru
                    </div>
                    <div class="password-field-wrapper">
                        <i class="fas fa-lock password-field-icon"></i>
                        <input 
                            type="password" 
                            name="password_baru" 
                            class="form-input-password" 
                            placeholder="••••••••"
                            id="passwordBaru"
                            required
                        >
                        <button 
                            type="button" 
                            class="password-toggle" 
                            onclick="togglePassword('passwordBaru')"
                        >
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="form-group">
                    <div class="password-field-label">
                        <i class="fas fa-lock"></i> Konfirmasi Password Baru
                    </div>
                    <div class="password-field-wrapper">
                        <i class="fas fa-lock password-field-icon"></i>
                        <input 
                            type="password" 
                            name="password_baru_confirmation" 
                            class="form-input-password" 
                            placeholder="••••••••"
                            id="passwordConfirm"
                            required
                        >
                        <button 
                            type="button" 
                            class="password-toggle" 
                            onclick="togglePassword('passwordConfirm')"
                        >
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="{{ route('admin.profile') }}" class="btn-cancel">Batal</a>
                    <button type="submit" class="btn-save">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function togglePassword(fieldId) {
    const field = document.getElementById(fieldId);
    const btn = event.target.closest('.password-toggle');
    const icon = btn.querySelector('i');
    
    if (field.type === 'password') {
        field.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        field.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}
</script>
@endsection
