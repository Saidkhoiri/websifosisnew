<?php
session_start();
if (isset($_SESSION['user'])) {
    header("Location: pages/dashboard.php");
    exit;
}
include "config/db.php";

date_default_timezone_set('Asia/Jakarta');
$error = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = $_POST['role'];
    $result = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password' AND role='$role'");
    $user = mysqli_fetch_assoc($result);
    if ($user) {
        $_SESSION['user'] = $user;
        $user_id = $user['id'];
        $current_time = date('Y-m-d H:i:s');
        mysqli_query($conn, "UPDATE users SET login_terakhir='$current_time' WHERE id=$user_id");
        header("Location: pages/dashboard.php");
        exit;
    } else {
        $error = "Username, password, atau role salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIFOSIS</title>
    <link rel="icon" href="assets/image/icon1.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
    * {box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Roboto, sans-serif;}

    body {
    background-image: url('assets/image/new.jpg');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    overflow: hidden;
    color: #fff;
}


    .container {
        width: 900px;
        height: 540px;
        background: rgba(255,255,255,0.15);
        border-radius: 24px;
        display: flex;
        overflow: hidden;
        backdrop-filter: blur(25px);
        box-shadow: 0 0 40px rgba(0,0,0,0.25);
        animation: fadeIn 0.8s ease forwards;
    }

    @keyframes fadeIn {
        from {opacity: 0; transform: translateY(40px);}
        to {opacity: 1; transform: translateY(0);}
    }

    /* KIRI */
    .left {
        width: 50%;
        background: linear-gradient(135deg,rgba(78, 114, 223, 0.55) 0%,rgba(54, 184, 204, 0.53) 100%);
        padding: 50px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .logo {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 25px;
    }

    .logo img {
        width: 50px;
        height: 50px;
        filter: drop-shadow(0 0 6px rgba(255,255,255,0.4));
        margin-left: -15px; 
    }

    .logo h2 {
        font-size: 1.8rem;
        font-weight: 700;
        color: #f0f9ff;
    }

    .left h1 {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .left p {
        font-size: 1rem;
        line-height: 1.6;
        color: #dbeafe;
        margin-bottom: 30px;
    }

    .features {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px;
    }

    .feature {
        display: flex;
        align-items: center;
        gap: 12px;
        color: #e0f2fe;
    }

    .icon-circle {
        background: rgba(255,255,255,0.2);
        padding: 10px;
        border-radius: 50%;
    }

    .feature svg {
        width: 22px;
        height: 22px;
        color: #bae6fd;
    }

    /* KANAN */
    .right {
        width: 50%;
        background: rgba(255, 255, 255, 0.28);
        color: #0f172a;
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 50px;
    }

    .right h2 {
        font-size: 1.5rem;
        margin-bottom: 10px;
        font-weight: 700;
        color: #1e3a8a;
    }

    .right p {
        color: #404d5fff;
        font-size: 0.95rem;
        margin-bottom: 28px;
    }

    .input-group {
        position: relative;
        margin-bottom: 18px;
    }

    .input-group label {
        display: block;
        font-weight: 500;
        margin-bottom: 6px;
        color: #0f172a;
    }

    .input-group input, .input-group select {
        width: 100%;
        padding: 12px 42px 12px 42px;
        border-radius: 10px;
        border: 1.5px solid #cbd5e1;
        font-size: 1rem;
        transition: all 0.2s;
    }

    .input-group input:focus, .input-group select:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37,99,235,0.25);
    }

    .input-icon {
        position: absolute;
        left: 12px;
        top: 39px;
        color: #9ca3af;
        width: 20px;
        height: 20px;
    }

    .toggle-password {
        position: absolute;
        right: 12px;
        top: 39px;
        background: none;
        border: none;
        cursor: pointer;
        color: #9ca3af;
        transition: color 0.2s;
        width: 22px;
        height: 22px;
    }

    .toggle-password:hover {
        color: #2563eb;
    }

    .btn {
        width: 100%;
        padding: 13px;
        background: linear-gradient(90deg, #2563eb, #0ea5e9);
        color: #fff;
        border: none;
        border-radius: 10px;
        font-size: 1.05rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn:hover {
        background: linear-gradient(90deg, #1e40af, #0284c7);
        transform: translateY(-1px);
    }

    .error {
        background: #fee2e2;
        color: #b91c1c;
        padding: 10px;
        border-radius: 8px;
        margin-bottom: 15px;
        text-align: center;
        font-weight: 500;
    }

    .footer-text {
        text-align: center;
        font-size: 0.9rem;
        margin-top: 20px;
        color: #303843ff;
    }

    .footer-text a {
        color: #2563eb;
        font-weight: 600;
        text-decoration: none;
    }

    @media (max-width: 900px) {
        .container {
            flex-direction: column;
            height: auto;
            width: 90%;
        }
        .left, .right {
            width: 100%;
            padding: 40px 30px;
        }
        .left {
            text-align: center;
        }
        .features {grid-template-columns: 1fr;}
    }
    .login-btn {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px; /* jarak antara icon dan teks */
  background: linear-gradient(90deg, #6a5af9, #3b82f6);
  color: white;
  border: none;
  border-radius: 12px;
  padding: 12px 28px;
  font-size: 16px;
  font-weight: 600;
  cursor: pointer;
  transition: 0.3s;
  width: 100%;
}

.login-btn:hover {
  box-shadow: 0 0 12px rgba(90, 120, 255, 0.5);
}
.login-btn:active {
  transform: scale(0.97);
  background: linear-gradient(90deg, #5947d7, #326cd1);
  box-shadow: 0 2px 8px rgba(50, 50, 150, 0.5);
}
    </style>
</head>
<body>
    <div class="container">
        <!-- KIRI -->
        <div class="left">
            <div class="logo">
                 <img src="assets/image/icon2.png" alt="Logo SIFOSIS" style="width:90px;height:90px;">
                <h2>SIFOSIS ✦︎</h2>
            </div>
            <h1>Selamat Datang Kembali di Sistem Keuangan OSIS</h1>
            <p>Masuk ke akun Anda untuk melanjutkan pengelolaan keuangan organisasi sekolah secara efektif dan transparan.</p>

            <div class="features">
                <div class="feature">
                    <div class="icon-circle">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M21 13V7a2 2 0 0 0-2-2h-4l-2-2H9L7 5H3a2 2 0 0 0-2 2v6m20 0v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-8m18 0H3"/>
                        </svg>
                    </div>
                    <span>Kelola Data Keuangan</span>
                </div>

                <div class="feature">
                    <div class="icon-circle">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M3 3v18h18"/><path d="M18 17V9M13 17v-4M8 17v-2"/>
                        </svg>
                    </div>
                    <span>Laporan Otomatis</span>
                </div>

                <div class="feature">
                    <div class="icon-circle">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                    </div>
                    <span>Multi Akses</span>
                </div>

                <div class="feature">
                    <div class="icon-circle">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                        </svg>
                    </div>
                    <span>Riwayat Transaksi</span>
                </div>
            </div>
        </div>

        <!-- KANAN -->
        <div class="right">
            <h2>Masuk</h2>
            <p>Masukkan data akun Anda untuk melanjutkan</p>
            <?php if ($error) echo '<div class="error">'.$error.'</div>'; ?>

            <form method="POST" autocomplete="off">
                <div class="input-group">
                    <label for="username">Username</label>
                    <svg class="input-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="7" r="4"/><path d="M6 21v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2"/></svg>
                    <input type="text" name="username" id="username" placeholder="Masukkan username" required>
                </div>

                <div class="input-group">
                    <label for="password">Password</label>
                    <svg class="input-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    <input type="password" name="password" id="password" placeholder="Masukkan password" required>
                    <button type="button" class="toggle-password" onclick="togglePassword()">
                        <svg id="eye-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M2.458 12C3.732 7.943 7.523 5 12 5
                            c4.478 0 8.268 2.943 9.542 7
                            -1.274 4.057-5.064 7-9.542 7
                            -4.477 0-8.268-2.943-9.542-7z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>

                <div class="input-group">
                    <label for="role">Role</label>
                    <select name="role" id="role" required>
                        <option value="">-- Pilih Role --</option>
                        <option value="admin">Admin (Bendahara/Ketua)</option>
                        <option value="user">User (Anggota/Pembina)</option>
                    </select>
                </div>

                <button class="login-btn">
  <i class="fas fa-sign-in-alt"></i>
  Masuk
</button>

            </form>

            <div class="footer-text">
                Belum punya akun? <a href="register.php">Daftar sekarang</a>
            </div>
        </div>
    </div>

    <script>
    function togglePassword() {
        const input = document.getElementById("password");
        const icon = document.getElementById("eye-icon");

        if (input.type === "password") {
            input.type = "text";
            icon.innerHTML = `
                <path stroke-linecap="round" stroke-linejoin="round"
                d="M3.98 8.223A10.477 10.477 0 002.458 12
                C3.732 16.057 7.523 19 12 19
                c.993 0 1.951-.138 2.857-.395M6.228 6.228
                A10.45 10.45 0 0112 5c4.478 0 8.268 2.943 9.542 7
                a10.45 10.45 0 01-1.307 2.609M6.228 6.228L3 3
                m3.228 3.228l12.544 12.544M21 21l-3-3" />
            `;
        } else {
            input.type = "password";
            icon.innerHTML = `
                <path stroke-linecap="round" stroke-linejoin="round"
                d="M2.458 12C3.732 7.943 7.523 5 12 5
                c4.478 0 8.268 2.943 9.542 7
                -1.274 4.057-5.064 7-9.542 7
                -4.477 0-8.268-2.943-9.542-7z" />
                <path stroke-linecap="round" stroke-linejoin="round"
                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            `;
        }
    }
    </script>
</body>
</html>
