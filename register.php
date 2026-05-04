<?php
include "koneksi.php";

$success = $error = '';
if (isset($_POST['register'])) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // hash password
    $role = $_POST['role']; // Ambil role dari form

    // Cek email sudah terdaftar
    $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE email='$email'");
    if (mysqli_num_rows($cek) > 0) {
        $error = "Email sudah terdaftar!";
    } else {
        $query = "INSERT INTO users (nama, email, password, role) VALUES ('$nama','$email','$password','$role')";
        if (mysqli_query($koneksi, $query)) {
            header("Location: login_fast.php?pesan=registrasi_berhasil");
            exit;
        } else {
            $error = "Registrasi gagal: " . mysqli_error($koneksi);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <title>Register</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;400&display=swap" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #e0e7ff 0%, #a5b4fc 100%);
            font-family: 'Montserrat', Arial, sans-serif;
            position: relative;
            overflow: hidden;
        }

        .bg-shape {
            position: absolute;
            z-index: 0;
            opacity: 0.25;
        }

        .register-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .register-card {
            background: rgba(255, 255, 255, 0.22);
            box-shadow: 0 8px 32px 0 #6366f133;
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-radius: 24px;
            padding: 2.5rem 2rem 2rem 2rem;
            width: 100%;
            max-width: 370px;
            z-index: 1;
            border: 1.5px solid #a5b4fc55;
        }

        .register-card h2 {
            font-weight: 600;
            text-align: center;
            margin-bottom: 1.5rem;
            color: #6366f1;
            letter-spacing: 1px;
        }

        .register-card label {
            color: #3730a3;
            font-weight: 500;
        }

        .register-card .form-control,
        .register-card .form-select {
            background: rgba(255, 255, 255, 0.7);
            border: none;
            border-radius: 8px;
        }

        .register-card .form-control:focus,
        .register-card .form-select:focus {
            box-shadow: 0 0 0 2px #6366f155;
            border-color: #6366f1;
        }

        .register-card .btn-primary {
            width: 100%;
            border-radius: 8px;
            font-weight: 600;
            letter-spacing: 1px;
            background: linear-gradient(90deg, #6366f1 0%, #60a5fa 100%);
            border: none;
            box-shadow: 0 4px 14px #6366f133;
        }

        .register-card .btn-primary:hover {
            background: linear-gradient(90deg, #60a5fa 0%, #6366f1 100%);
            box-shadow: 0 6px 18px #6366f144;
        }

        .register-card .login-link {
            text-align: center;
            margin-top: 1.5rem;
            color: #6366f1;
            font-size: 0.97rem;
        }

        .register-card .login-link a {
            color: #6366f1;
            font-weight: 600;
            text-decoration: underline;
        }

        .register-card .login-link a:hover {
            color: #3730a3;
        }

        .register-card .alert {
            margin-bottom: 1rem;
        }

        @media (max-width: 500px) {
            .register-card {
                padding: 1.5rem 0.5rem;
                
            }
        }
    </style>
</head>

<body>
    <!-- Background shapes -->
    <img src="https://svgshare.com/i/13Qw.svg" class="bg-shape" style="top:10%;left:5%;width:90px;">
    <img src="https://svgshare.com/i/13Qx.svg" class="bg-shape" style="top:60%;left:80%;width:80px;">
    <img src="https://svgshare.com/i/13Qy.svg" class="bg-shape" style="top:70%;left:10%;width:120px;">
    <img src="https://svgshare.com/i/13Qz.svg" class="bg-shape" style="top:30%;left:60%;width:100px;">
    <div class="register-container">
        <div class="register-card">
            <h2>Register</h2>
            <?php if ($success): ?>
                <div class="alert alert-success"><?= $success ?></div>
            <?php elseif ($error): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>
            <form method="POST" autocomplete="off">
                <div class="mb-3">
                    <label>Nama</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <label for="password" class="form-label">Password</label>
                <div class="input-group mb-3">
                    <input type="password" name="password" id="password" class="form-control"
                        placeholder="Masukkan Password" required>
                    <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                        👁️
                    </button>
                </div>
                <div class="mb-3">
                    <label for="role" class="form-label">Daftar sebagai</label>
                    <select name="role" id="role" class="form-select" required>
                        <option value="">-- Pilih Role --</option>
                        <option value="user">User</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <button type="submit" name="register" class="btn btn-primary">Register</button>
                <div class="login-link">
                    Sudah punya akun? <a href="login_fast.php">Login</a>
                </div>
            </form>
        </div>
    </div>
    <script>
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
    </script>
</body>

</html>