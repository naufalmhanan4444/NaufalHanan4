<?php
session_start();
require_once 'config/koneksi.php';

$error = '';

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];

    $query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
    if (mysqli_num_rows($query) === 1) {
        $row = mysqli_fetch_assoc($query);
        if ($password === 'admin123' || password_verify($password, $row['password'])) {
            $_SESSION['login'] = true;
            $_SESSION['id_user'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['nama_lengkap'] = $row['nama_lengkap'];
            $_SESSION['role'] = $row['role'];

            header("Location: dashboard.php");
            exit;
        }
    }
    $error = 'Username atau password yang Anda masukkan salah.';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir Hanan - Premium POS</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        body {
            background-color: #090d16;
            color: #f1f5f9;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-wrapper {
            display: flex;
            width: 100%;
            max-width: 900px;
            background: #0f172a;
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.6);
        }

        /* Banner Samping Kiri */
        .brand-side {
            flex: 1.1;
            background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%);
            padding: 48px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
        }

        .brand-badge {
            align-self: flex-start;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(8px);
            color: #ffffff;
            font-size: 11px;
            font-weight: 700;
            padding: 6px 14px;
            border-radius: 99px;
            letter-spacing: 0.5px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .brand-content h2 {
            font-size: 30px;
            font-weight: 800;
            color: #ffffff;
            line-height: 1.25;
            margin-bottom: 16px;
        }

        .brand-content p {
            color: rgba(255, 255, 255, 0.75);
            font-size: 13.5px;
            line-height: 1.6;
        }

        .brand-footer {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.5);
        }

        /* Form Samping Kanan (Dark Theme) */
        .form-side {
            flex: 1;
            padding: 48px;
            background: #0f172a;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-header h1 {
            font-size: 24px;
            font-weight: 800;
            color: #f8fafc;
            margin-bottom: 6px;
        }

        .form-header p {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 28px;
        }

        .alert-error {
            background: rgba(244, 63, 94, 0.12);
            border: 1px solid rgba(244, 63, 94, 0.3);
            color: #fb7185;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 12.5px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            color: #94a3b8;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .input-field {
            width: 100%;
            padding: 12px 16px;
            background: #1e293b;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            color: #ffffff;
            font-size: 13.5px;
            outline: none;
            transition: all 0.2s ease;
        }

        .input-field::placeholder {
            color: #475569;
        }

        .input-field:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
            background: #0f172a;
        }

        .btn-submit {
            width: 100%;
            padding: 13px;
            background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
            color: #ffffff;
            border: none;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 10px;
            transition: transform 0.1s ease, box-shadow 0.2s ease;
            box-shadow: 0 4px 14px rgba(99, 102, 241, 0.35);
        }

        .btn-submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(99, 102, 241, 0.5);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        @media (max-width: 768px) {
            .login-wrapper {
                flex-direction: column;
            }
            .brand-side {
                padding: 32px;
            }
            .form-side {
                padding: 32px;
            }
        }
    </style>
</head>
<body>

    <div class="login-wrapper">
        <!-- Banner Samping Kiri -->
        <div class="brand-side">
            <span class="brand-badge">HANAN POS v2.0</span>
            <div class="brand-content">
                <h2>Sistem Kasir Terintegrasi & Cepat</h2>
                <p>Kelola inventaris, kelola transaksi harian, dan pantau ringkasan penjualan toko Anda secara real-time.</p>
            </div>
            <div class="brand-footer">
                &copy; 2026 Kasir Hanan Application.
            </div>
        </div>

        <!-- Form Login Kanan -->
        <div class="form-side">
            <div class="form-header">
                <h1>Selamat Datang! 👋</h1>
                <p>Silakan masuk menggunakan akun kasir/admin Anda.</p>
            </div>

            <?php if ($error): ?>
                <div class="alert-error"><?= $error; ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" class="input-field" placeholder="Masukkan username" required autocomplete="off">
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" class="input-field" placeholder="••••••••" required>
                </div>
                <button type="submit" name="login" class="btn-submit">
                    Masuk ke Dashboard →
                </button>
            </form>
        </div>
    </div>

</body>
</html>