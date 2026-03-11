<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - RAFA</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .login-container {
            background: rgba(255, 245, 231, 0.95);
            width: 450px;
            padding: 40px 35px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(139, 69, 19, 0.25);
            text-align: center;
            border: 2px solid #D2691E;
        }
        
        .logo-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 30px;
        }
        
        .logo-img {
            width: 180px;
            height: 70px;
            margin-bottom: 15px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #87461A;
            border-radius: 12px;
            padding: 10px;
            box-shadow: 0 5px 15px rgba(139, 69, 19, 0.3);
        }
        
        .logo-text {
            font-size: 42px;
            font-weight: 800;
            color: #fafafa;
            letter-spacing: 2px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
        }
        
        .logo-subtext {
            font-size: 16px;
            color: #A0522D;
            margin-top: 8px;
            font-weight: 500;
        }
        
        .login-form {
            display: flex;
            flex-direction: column;
            gap: 22px;
        }
        
        .input-group {
            position: relative;
            text-align: left;
        }
        
        .input-group label {
            display: block;
            margin-bottom: 10px;
            color: #8B4513;
            font-weight: 600;
            font-size: 16px;
        }
        
        .input-group input {
            width: 100%;
            padding: 15px 45px 15px 15px;
            border: 2px solid #D2691E;
            border-radius: 10px;
            font-size: 15px;
            transition: all 0.3s;
            background: #FFF8E1;
            color: #654321;
        }
        
        .input-group input:focus {
            border-color: #8B4513;
            outline: none;
            box-shadow: 0 0 0 3px rgba(139, 69, 19, 0.3);
            background: #FFF;
        }
        
        .input-group input::placeholder {
            color: #A0826D;
        }
        
        .login-btn {
            background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%);
            color: white;
            border: none;
            padding: 16px;
            border-radius: 10px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 15px;
            box-shadow: 0 5px 15px rgba(139, 69, 19, 0.4);
            letter-spacing: 1px;
        }
        
        .login-btn:hover {
            background: linear-gradient(135deg, #A0522D 0%, #8B4513 100%);
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(139, 69, 19, 0.5);
        }
        
        .login-btn:active {
            transform: translateY(1px);
        }
        
        .footer {
            margin-top: 30px;
            color: #8B4513;
            font-size: 14px;
            border-top: 2px solid #D2691E;
            padding-top: 20px;
            font-weight: 500;
        }
        
        .input-icon {
            position: absolute;
            right: 15px;
            top: 43px;
            color: #8B4513;
            font-size: 18px;
        }
        
        .password-toggle {
            position: absolute;
            right: 15px;
            top: 43px;
            color: #8B4513;
            cursor: pointer;
            font-size: 18px;
        }
        
        .system-info {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
            font-size: 14px;
            color: #8b4513;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="logo-container">
            <div class="logo-img">
                <div class="logo-text">RAFA</div>
            </div>
            <div class="logo-subtext">Sistem Penggajian RAFA</div>
        </div>
        
        <form class="login-form" method="POST" action="{{ route('dashboard') }}">
            @csrf
            
            <div class="input-group">
                <label for="email"><i class="fas fa-user"></i> Email</label>
                <input type="email" id="email" name="email" required autofocus placeholder="Masukkan email Anda">
                <span class="input-icon"><i class="fas fa-envelope"></i></span>
            </div>
            
            <div class="input-group">
                <label for="password"><i class="fas fa-key"></i> Password</label>
                <input type="password" id="password" name="password" required placeholder="Masukkan password Anda">
                <span class="input-icon"><i class="fas fa-lock"></i></span>
                <span class="password-toggle" onclick="togglePassword()">
                    <i class="fas fa-eye"></i>
                </span>
            </div>
            
            <button type="submit" class="login-btn">LOGIN KE SISTEM</button>
        </form>
        
        <div class="footer">
            &copy; 2025 RAFA. All rights reserved.
        </div>
    </div>

    <script>
        // Animasi sederhana untuk tombol login
        document.querySelector('.login-btn').addEventListener('mouseover', function() {
            this.style.transform = 'translateY(-3px)';
        });
        
        document.querySelector('.login-btn').addEventListener('mouseout', function() {
            this.style.transform = 'translateY(0)';
        });
        
        // Efek untuk input field
        const inputs = document.querySelectorAll('input');
        inputs.forEach(input => {
            input.addEventListener('focus', () => {
                input.style.boxShadow = '0 0 0 3px rgba(139, 69, 19, 0.3)';
                input.style.background = '#FFF';
            });
            
            input.addEventListener('blur', () => {
                input.style.boxShadow = 'none';
                input.style.background = '#FFF8E1';
            });
        });
        
        // Fungsi untuk toggle password visibility
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.querySelector('.password-toggle i');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>