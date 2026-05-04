<?php
session_start();
include "koneksi.php";

$error = '';
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    $query = mysqli_query($koneksi, "SELECT * FROM users WHERE email ='$email'");
    $user = mysqli_fetch_assoc($query);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['email'] = $user['email'];

        if ($role == $user['role']) {
            if ($role == 'admin') {
                header("Location: admin.php");
            } else {
                header("Location: user_fast.php");
            }
            exit;
        } else {
            $error = "Role yang dipilih tidak sesuai dengan akun Anda!";
        }
    } else {
        $error = "Email atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Login - MAJU LANCAR AC</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #e0e7ff 0%, #a5b4fc 100%);
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px;
        }

        .login-card {
            background: rgba(255,255,255,0.95);
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(99, 102, 241, 0.2);
            padding: 2.5rem;
            width: 100%;
            max-width: 400px;
            border: 1px solid rgba(255,255,255,0.3);
        }

        .login-card h2 {
            font-weight: 600;
            text-align: center;
            margin-bottom: 1.5rem;
            color: #6366f1;
            letter-spacing: 1px;
        }

        .login-card .form-control, .login-card .form-select {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 0.75rem;
            transition: all 0.2s;
        }

        .login-card .form-control:focus, .login-card .form-select:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
            background: white;
        }

        .login-card .btn-primary {
            width: 100%;
            border-radius: 8px;
            font-weight: 600;
            letter-spacing: 0.5px;
            background: linear-gradient(135deg, #6366f1 0%, #60a5fa 100%);
            border: none;
            color: white;
            padding: 0.75rem;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .login-card .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
        }

        .login-card .btn-outline-secondary {
            border-radius: 8px;
            border-color: #e2e8f0;
            color: #64748b;
            background: #f8fafc;
        }

        .login-card .btn-outline-secondary:hover {
            background: #e2e8f0;
            color: #475569;
        }

        .login-card .alert {
            margin-bottom: 1rem;
            border-radius: 8px;
        }

        .login-card .forgot {
            display: block;
            text-align: right;
            font-size: 0.875rem;
            margin-bottom: 1rem;
            color: #6366f1;
            text-decoration: none;
            transition: color 0.2s;
        }

        .login-card .forgot:hover {
            text-decoration: underline;
            color: #4f46e5;
        }

        .login-card .register-link {
            text-align: center;
            margin-top: 1.5rem;
            color: #64748b;
            font-size: 0.875rem;
        }

        .login-card .register-link a {
            color: #6366f1;
            font-weight: 600;
            text-decoration: none;
            transition: color 0.2s;
        }

        .login-card .register-link a:hover {
            color: #4f46e5;
            text-decoration: underline;
        }

        .brand-text {
            text-align: center;
            color: #6366f1;
            font-weight: 700;
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
        }

        .brand-subtitle {
            text-align: center;
            color: #64748b;
            font-size: 0.875rem;
            margin-bottom: 2rem;
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 1.5rem;
                margin: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="brand-text">MAJU LANCAR AC</div>
        <div class="brand-subtitle">Login untuk mengakses sistem booking</div>
        
        <?php if ($error): ?>
            <div class="alert alert-danger py-2"><?= $error ?></div>
        <?php endif; ?>
        
        <form method="POST" autocomplete="off">
            <div class="mb-3">
                <label for="email" class="form-label fw-semibold">Email</label>
                <input type="email" name="email" id="email" class="form-control" 
                       placeholder="email@example.com" required>
            </div>
            
            <div class="mb-3">
                <label for="password" class="form-label fw-semibold">Password</label>
                <div class="input-group">
                    <input type="password" name="password" id="password" class="form-control" 
                           placeholder="Masukkan password" required>
                    <button class="btn btn-outline-secondary" type="button" id="togglePassword" tabindex="-1">
                        👁️
                    </button>
                </div>
            </div>
            
            <div class="mb-4">
                <label for="role" class="form-label fw-semibold">Login sebagai</label>
                <select name="role" id="role" class="form-select" required>
                    <option value="">-- Pilih Role --</option>
                    <option value="admin">Admin</option>
                    <option value="user">User</option>
                </select>
            </div>
            
            <button type="submit" name="login" class="btn btn-primary mb-3">Login</button>
            
            <div class="register-link">
                Belum punya akun? <a href="register.php">Daftar sekarang</a>
            </div>
        </form>
    </div>

    <script>
        // Toggle password visibility
        document.getElementById('togglePassword').addEventListener('click', function () {
            const passwordInput = document.getElementById('password');
            if (passwordInput.type === "password") {
                passwordInput.type = "text";
                this.textContent = "🙈";
            } else {
                passwordInput.type = "password";
                this.textContent = "👁️";
            }
        });

        // Auto-focus email field
        document.getElementById('email').focus();
    </script>
</body>
</html>
