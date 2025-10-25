<?php
if (!isset($pageTitle)) $pageTitle = '';

// Pastikan user data tersedia dengan fallback yang aman
$nama_lengkap = isset($_SESSION['user']['nama_lengkap']) ? $_SESSION['user']['nama_lengkap'] : (isset($_SESSION['user']['username']) ? $_SESSION['user']['username'] : 'User');
$role = isset($_SESSION['user']['role']) ? $_SESSION['user']['role'] : 'user';
?>
<div class="topbar">
    <div class="topbar-title"><?=$pageTitle?></div>
    <div class="topbar-user">
        <div class="topbar-user-info">
            <div class="topbar-user-name"><?=htmlspecialchars($nama_lengkap)?></div>
            <div class="topbar-user-role"><?=ucfirst($role)?></div>
        </div>
        <div class="topbar-avatar">
            <?php
            $inisial = '';
            $arr = explode(' ', $nama_lengkap);
            if (count($arr) >= 2) {
                $inisial = strtoupper(substr($arr[0],0,1).substr($arr[1],0,1));
            } else {
                $inisial = strtoupper(substr($nama_lengkap,0,2));
            }
            echo $inisial;
            ?>
        </div>
    </div>
</div> 