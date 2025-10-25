<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akses Ditolak - SIFOSIS</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="dashboard-bg">
<?php include 'sidebar.php'; ?>
<div class="main-content">
    <div class="topbar">
        <div class="topbar-title">Akses Ditolak</div>
        <div class="topbar-user">
            <div class="topbar-user-info">
                <div class="topbar-user-name"><?= htmlspecialchars($_SESSION['user']['nama_lengkap']) ?></div>
                <div class="topbar-user-role"><?= ucfirst($_SESSION['user']['role']) ?></div>
            </div>
            <div class="topbar-avatar">
                <?php
                $nama = $_SESSION['user']['nama_lengkap'];
                $inisial = '';
                $arr = explode(' ', $nama);
                if (count($arr) >= 2) {
                    $inisial = strtoupper(substr($arr[0],0,1).substr($arr[1],0,1));
                } else {
                    $inisial = strtoupper(substr($nama,0,2));
                }
                echo $inisial;
                ?>
            </div>
        </div>
    </div>
    <div class="dashboard-content">
        <div style="text-align:center;padding:60px 20px;">
            <div style="font-size:6rem;color:#64748b;margin-bottom:20px;">🚫</div>
            <h1 style="font-size:2rem;color:#18181b;margin-bottom:12px;">Akses Ditolak</h1>
            <p style="color:#64748b;font-size:1.1rem;margin-bottom:32px;max-width:500px;margin-left:auto;margin-right:auto;">
                Maaf, Anda tidak memiliki izin untuk mengakses halaman ini. 
                Silakan hubungi administrator untuk mendapatkan akses yang sesuai.
            </p>
            <a href="dashboard.php" style="background:#2563eb;color:#fff;padding:12px 28px;border-radius:10px;text-decoration:none;font-weight:600;display:inline-block;">
                Kembali ke Dashboard
            </a>
        </div>
    </div>
</div>
</body>
</html> 