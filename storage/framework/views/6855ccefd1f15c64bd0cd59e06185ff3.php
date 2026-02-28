<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login | iPerpus</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        @keyframes gradientShift {
            0% { 
                background-position: 0% 50%;
            }
            25% { 
                background-position: 100% 50%;
            }
            50% { 
                background-position: 100% 100%;
            }
            75% { 
                background-position: 0% 0%;
            }
            100% { 
                background-position: 0% 50%;
            }
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(-45deg, #a78bfa, #d8b4fe, #c084fc, #d8b4fe);
            background-size: 400% 400%;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            animation: gradientShift 8s ease infinite;
            background-image: 
                repeating-linear-gradient(
                    0deg,
                    rgba(255, 255, 255, 0.03) 0px,
                    rgba(255, 255, 255, 0.03) 1px,
                    transparent 1px,
                    transparent 2px
                ),
                repeating-linear-gradient(
                    90deg,
                    rgba(255, 255, 255, 0.03) 0px,
                    rgba(255, 255, 255, 0.03) 1px,
                    transparent 1px,
                    transparent 2px
                ),
                linear-gradient(-45deg, #a78bfa, #d8b4fe, #c084fc, #d8b4fe);
            background-size: auto, auto, 400% 400%;
            background-attachment: fixed;
        }

        .auth-container {
            width: 100%;
            max-width: 400px;
            padding: 20px;
        }

        .auth-box {
            background: white;
            padding: 50px 40px;
            border-radius: 24px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .logo-icon {
            font-size: 64px;
            color: #a78bfa;
            margin-bottom: 8px;
        }

        .logo-icon img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: contain;
            background: rgba(255, 255, 255, 0.1);
            padding: 10px;
        }

        .subtitle {
            font-size: 16px;
            color: #666;
            margin-bottom: 30px;
            font-weight: 400;
        }

        .form-group {
            margin-bottom: 20px;
            position: relative;
        }

        .form-group input {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid #e0e0e0;
            border-radius: 12px;
            font-size: 14px;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s;
        }

        .form-group input::placeholder {
            color: #999;
        }

        .form-group input:focus {
            outline: none;
            border-color: #d8b4fe;
            box-shadow: 0 0 0 3px rgba(167, 139, 250, 0.1);
        }

        .toggle-password {
            position: absolute;
            right: 16px;
            top: 14px;
            cursor: pointer;
            color: #999;
            font-size: 18px;
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #a78bfa 0%, #d8b4fe 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(167, 139, 250, 0.3);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .auth-link {
            margin-top: 20px;
            font-size: 13px;
            color: #666;
        }

        .auth-link a {
            color: #a78bfa;
            text-decoration: none;
            font-weight: 600;
        }

        .auth-link a:hover {
            text-decoration: underline;
        }

        .error {
            background: #ffe0e0;
            color: #c0392b;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
            border-left: 4px solid #c0392b;
        }

        .error p {
            margin: 5px 0;
        }

        .success {
            background: #e0ffe0;
            color: #27ae60;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
            border-left: 4px solid #27ae60;
        }
    </style>
</head>
<body>

<div class="auth-container">
    <div class="auth-box">
        <!-- Icon -->
        <div class="logo-icon">
            <img src="<?php echo e(asset('assets/logolanding.jpg')); ?>" alt="iPerpus Logo">
        </div>

        <h2 style="color: #a78bfa; font-size: 24px; margin-bottom: 0px; margin-top: -10px; font-weight: 600;">Login IPerpus</h2>

        <!-- Title -->
        <p class="subtitle">Silahkan masuk ke akun Anda</p>

        <!-- Messages -->
        <?php if(session('success')): ?>
            <p class="success"><?php echo e(session('success')); ?></p>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <p class="error"><?php echo e(session('error')); ?></p>
        <?php endif; ?>

        <?php if($errors->any()): ?>
            <div class="error">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <p><?php echo e($error); ?></p>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>

        <!-- Login Form -->
        <form method="POST" action="<?php echo e(route('login.submit')); ?>">
            <?php echo csrf_field(); ?>

            <div class="form-group">
                <input type="email" name="email" placeholder="Email" required value="<?php echo e(old('email')); ?>">
            </div>

            <div class="form-group">
                <input type="password" id="password" name="password" placeholder="Password" required>
                <span class="toggle-password" onclick="togglePassword()" style="color: #999;">
                    <i class="fas fa-eye"></i>
                </span>
            </div>

            <button type="submit" class="btn-login">Login</button>
        </form>

        <!-- Register Link -->
        <p class="auth-link">
            Belum punya akun? <a href="<?php echo e(route('registrasi')); ?>">Daftar sekarang</a>
        </p>
    </div>
</div>

<script>
    function togglePassword() {
        const passwordInput = document.getElementById('password');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
        } else {
            passwordInput.type = 'password';
        }
    }
</script>

</body>
</html>


<?php /**PATH C:\xampp\htdocs\iperpus\resources\views/auth/login.blade.php ENDPATH**/ ?>