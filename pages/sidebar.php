<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<?php
$current = basename($_SERVER['PHP_SELF']);
$user_role = isset($_SESSION['user']['role']) ? $_SESSION['user']['role'] : 'user';
?>
<div class="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-logo">
            <svg width="40" height="40" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="32" cy="32" r="32" fill="#2563eb"/>
                <path d="M32 22L44 28L32 34L20 28L32 22Z" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M24 32V36C24 37.1046 28.4772 38 32 38C35.5228 38 40 37.1046 40 36V32" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
        <div>
            <div class="sidebar-title">OSIS Finance</div>
            <div class="sidebar-role"><?= ucfirst($user_role) ?></div>
        </div>
    </div>
    <ul class="sidebar-menu">
        <li class="<?=($current=='dashboard.php')?'active':''?>"><a href="dashboard.php"><i class="fa-solid fa-chart-bar"></i> Dashboard</a></li>
        <li class="<?=($current=='pemasukan.php')?'active':''?>" <?=($user_role=='user')?'style="display:none;"':''?>><a href="pemasukan.php"><i class="fa-solid fa-chart-line"></i> Input Pemasukan</a></li>
        <li class="<?=($current=='pengeluaran.php')?'active':''?>" <?=($user_role=='user')?'style="display:none;"':''?>><a href="pengeluaran.php"><i class="fa-solid fa-wave-square"></i> Input Pengeluaran</a></li>
        <li class="<?=($current=='laporan.php')?'active':''?>"><a href="laporan.php"><i class="fa-solid fa-file-lines"></i> Laporan Keuangan</a></li>
        <li class="<?=($current=='histori.php')?'active':''?>"><a href="histori.php"><i class="fa-solid fa-clock-rotate-left"></i> Histori Transaksi</a></li>
        <li class="<?=($current=='user.php')?'active':''?>" <?=($user_role!='admin')?'style="display:none;"':''?>><a href="user.php"><i class="fa-solid fa-user-group"></i> Manajemen User</a></li>
        <li class="<?=($current=='kategori.php')?'active':''?>" <?=($user_role!='admin')?'style="display:none;"':''?>><a href="kategori.php"><i class="fa-solid fa-tags"></i> Manajemen Kategori</a></li>
    </ul>
    <a href="../logout.php" class="sidebar-logout"><i class="fa-solid fa-right-from-bracket"></i> Keluar</a>
</div> 