<?php
include 'config/db.php';
$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    // Cek username sudah ada
    $cek = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    if (mysqli_num_rows($cek) > 0) {
        $error = 'Username sudah terdaftar!';
    } else {
        // Cek email sudah ada
        $cek_email = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
        if (mysqli_num_rows($cek_email) > 0) {
            $error = 'Email sudah terdaftar!';
        } else {
            mysqli_query($conn, "INSERT INTO users (username, password, nama_lengkap, email, role) 
                                 VALUES ('$username', '$password', '$nama_lengkap', '$email', '$role')");
            $success = 'Registrasi berhasil! Silakan login.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - SIFOSIS</title>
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

    /* Notifikasi sukses (ijo lembut) */
.success {
  background-color: #d1fae5;
  color: #065f46;
  border-left: 4px solid #10b981;
  padding: 12px 16px;
  border-radius: 10px;
  margin-bottom: 20px;
  font-size: 14px;
  font-weight: 500;
  box-shadow: 0 2px 8px rgba(16, 185, 129, 0.2);
  animation: fadeIn 0.4s ease-in-out;
}

/* Animasi muncul halus */
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(-5px); }
  to { opacity: 1; transform: translateY(0); }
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
    justify-content: flex-start;
    padding: 50px;
    overflow-y: auto;
    max-height: 640px;
    scrollbar-width: thin;
    scrollbar-color: #94a3b8 #f1f5f9;
}


    .right h2 {
        font-size: 1.5rem;
        margin-bottom: 10px;
        font-weight: 700;
        color: #1e3a8a;
    }

    .right p {
        color: #475569;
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
        color: #64748b;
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
            <p>Bangun transparansi dan kepercayaan dalam pengelolaan keuangan OSIS. Daftar dan mulai kelola datamu sekarang!</p>

            <div class="features">
            <div class="feature">
                <div class="icon-circle">
                    <i class="fa-solid fa-wallet"></i>
            </div>
                <span>Kelola Dana</span>
            </div>


                 <div class="feature">
                <div class="icon-circle">
                    <i class="fa-solid fa-chart-line"></i>
            </div>
                <span>Laporan Otomatis</span>
            </div>

                 <div class="feature">
                <div class="icon-circle">
                    <i class="fa-solid fa-users"></i>
            </div>
                <span>Multi Role</span>
            </div>

                 <div class="feature">
                <div class="icon-circle">
                    <i class="fa-solid fa-lock"></i>
            </div>
                <span>Data Aman</span>
            </div>
        </div>
</div>

  <div class="right">
  <h2>Registrasi Akun</h2>
  <p>Buat akun untuk mengakses sistem keuangan OSIS</p>
  <?php if ($error) echo '<div class="error">'.$error.'</div>'; ?>
  <?php if ($success) echo '<div class="success">'.$success.'</div>'; ?>

  <form method="POST" autocomplete="off">
    <!-- Username -->
    <div class="input-group">
      <label for="username">Username</label>
      <svg class="input-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <circle cx="12" cy="7" r="4"/>
        <path d="M6 21v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2"/>
      </svg>
      <input type="text" id="username" name="username" placeholder="Masukkan username" required>
    </div>

    <!-- Nama Lengkap -->
    <div class="input-group">
      <label for="nama_lengkap">Nama Lengkap</label>
      <svg class="input-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <circle cx="12" cy="7" r="4"/>
        <path d="M6 21v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2"/>
      </svg>
      <input type="text" id="nama_lengkap" name="nama_lengkap" placeholder="Masukkan nama lengkap" required>
    </div>

    <!-- Email -->
    <div class="input-group">
      <label for="email">Email</label>
      <svg class="input-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path d="M4 4h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z"/>
        <polyline points="22,6 12,13 2,6"/>
      </svg>
      <input type="email" id="email" name="email" placeholder="Masukkan email" required>
    </div>

    <!-- Password -->
    <div class="input-group">
      <label for="password">Password</label>
      <svg class="input-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
      </svg>
      <input type="password" id="password" name="password" placeholder="Masukkan password" required>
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

    <!-- Role -->
    <div class="input-group">
      <label for="role">Role</label>
      <svg class="input-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <circle cx="12" cy="7" r="4"/>
        <path d="M6 21v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2"/>
      </svg>
      <select id="role" name="role" required>
        <option value="">-- Pilih Role --</option>
        <option value="admin">Admin (Bendahara/Ketua)</option>
        <option value="user">User (Anggota/Pembina)</option>
      </select>
    </div>

    <!-- Tombol Daftar -->
    <button type="submit" class="login-btn">
      <i class="fas fa-user-plus"></i>
      Daftar
    </button>
  </form>

  <div class="footer-text">
    Sudah punya akun? <a href="login.php">Login di sini</a>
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
