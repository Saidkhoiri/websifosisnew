<?php
session_start();
if (!isset($_SESSION['user'])) { header('Location: ../login.php'); exit; }
$tab = $_GET['tab'] ?? 'bulanan';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan - SIFOSIS</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="dashboard-bg">
<?php include 'sidebar.php'; ?>
<div class="main-content">
<?php $pageTitle = 'Laporan Keuangan'; include 'navbar.php'; ?>
    <div class="dashboard-content">
        <h1 class="dashboard-title">Laporan Keuangan</h1>
        <div class="dashboard-desc">Laporan keuangan lengkap dan transparan untuk OSIS</div>
        <div class="tab-nav">
            <a href="laporan.php?tab=bulanan" class="tab-btn<?= $tab=='bulanan' ? ' active' : '' ?>">Laporan Bulanan</a>
            <a href="laporan.php?tab=kegiatan" class="tab-btn<?= $tab=='kegiatan' ? ' active' : '' ?>">Laporan per Kegiatan</a>
            <a href="laporan.php?tab=detail" class="tab-btn<?= $tab=='detail' ? ' active' : '' ?>">Detail Transaksi</a>
        </div>
        <div class="tab-content">
            <?php
            if ($tab == 'bulanan') include 'laporan_bulanan.php';
            elseif ($tab == 'kegiatan') include 'laporan_kegiatan.php';
            elseif ($tab == 'detail') include 'laporan_detail.php';
            ?>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
</body>
</html> 