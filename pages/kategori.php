<?php
session_start();
if (!isset($_SESSION['user'])) { header('Location: ../login.php'); exit; }
if ($_SESSION['user']['role'] != 'admin') { 
    header('Location: 403.php'); 
    exit; 
}
include '../config/db.php';
// Tambah kategori
if (isset($_POST['tambah'])) {
    $nama_kategori = $_POST['nama_kategori'];
    $tipe = $_POST['tipe'];
    $result = mysqli_query($conn, "INSERT INTO kategori (nama_kategori, tipe) VALUES ('$nama_kategori', '$tipe')");
    if ($result) {
        // Update chart otomatis setelah tambah kategori
        include '../functions/update_chart.php';
        refreshAllCharts($conn);
        
        $_SESSION['success_message'] = "Kategori berhasil ditambahkan.";
    } else {
        $_SESSION['error_message'] = "Gagal menambahkan kategori: " . mysqli_error($conn);
    }
    header('Location: kategori.php');
    exit;
}
// Edit kategori
if (isset($_GET['edit'])) {
    $edit_id = $_GET['edit'];
    $edit_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM kategori WHERE id=$edit_id"));
}
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama_kategori = $_POST['nama_kategori'];
    $tipe = $_POST['tipe'];
    $result = mysqli_query($conn, "UPDATE kategori SET nama_kategori='$nama_kategori', tipe='$tipe' WHERE id=$id");
    if ($result) {
        // Update chart otomatis setelah update kategori
        include '../functions/update_chart.php';
        refreshAllCharts($conn);
        
        $_SESSION['success_message'] = "Kategori berhasil diperbarui.";
    } else {
        $_SESSION['error_message'] = "Gagal memperbarui kategori: " . mysqli_error($conn);
    }
    header('Location: kategori.php');
    exit;
}
// Hapus kategori
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    
    // Cek apakah kategori masih digunakan di pemasukan atau pengeluaran
    $check_pemasukan = mysqli_query($conn, "SELECT COUNT(*) as total FROM pemasukan WHERE kategori_id = $id");
    $check_pengeluaran = mysqli_query($conn, "SELECT COUNT(*) as total FROM pengeluaran WHERE kategori_id = $id");
    
    $pemasukan_count = mysqli_fetch_assoc($check_pemasukan)['total'];
    $pengeluaran_count = mysqli_fetch_assoc($check_pengeluaran)['total'];
    
    if ($pemasukan_count > 0 || $pengeluaran_count > 0) {
        $_SESSION['error_message'] = "Kategori tidak dapat dihapus karena masih digunakan dalam transaksi keuangan.";
    } else {
        $delete_result = mysqli_query($conn, "DELETE FROM kategori WHERE id = $id");
        if ($delete_result) {
            // Update chart otomatis setelah hapus kategori
            include '../functions/update_chart.php';
            refreshAllCharts($conn);
            $_SESSION['success_message'] = "Kategori berhasil dihapus.";
        } else {
            $_SESSION['error_message'] = "Gagal menghapus kategori: " . mysqli_error($conn);
        }
    }
    
    header('Location: kategori.php');
    exit;
}
$kategori = mysqli_query($conn, "SELECT * FROM kategori");

// Ambil pesan dari session jika ada
$error_message = $_SESSION['error_message'] ?? null;
$success_message = $_SESSION['success_message'] ?? null;

// Hapus pesan dari session setelah ditampilkan
unset($_SESSION['error_message']);
unset($_SESSION['success_message']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Kategori - SIFOSIS</title>
    <link rel="stylesheet" href="../assets/css/style.css">

</head>
<body class="dashboard-bg">
<?php include 'sidebar.php'; ?>
<div class="main-content">
<?php $pageTitle = 'Manajemen Kategori'; include 'navbar.php'; ?>
    <div class="dashboard-content">
        <h1 class="dashboard-title">Manajemen Kategori</h1>
        <div style="color:#64748b;font-size:1.12rem;margin-bottom:24px;">Kelola kategori pemasukan dan pengeluaran untuk laporan keuangan OSIS</div>
        
        <?php if ($error_message): ?>
        <div style="background:#fee2e2;color:#b91c1c;padding:12px 16px;border-radius:10px;margin-bottom:20px;border:1px solid #fecaca;">
            <i class="fa-solid fa-exclamation-triangle"></i> <?= htmlspecialchars($error_message) ?>
        </div>
        <?php endif; ?>
        
        <?php if ($success_message): ?>
        <div style="background:#eafcf3;color:#22c55e;padding:12px 16px;border-radius:10px;margin-bottom:20px;border:1px solid #bbf7d0;">
            <i class="fa-solid fa-check-circle"></i> <?= htmlspecialchars($success_message) ?>
        </div>
        <?php endif; ?>
        <div style="max-width:520px;margin-bottom:32px;">
        <div style="background:#fff;border-radius:18px;box-shadow:0 2px 12px rgba(37,99,235,0.08);padding:32px 28px 24px 28px;border:1px solid #e5e7eb;">
        <div style="font-size:1.15rem;font-weight:600;margin-bottom:12px;color:#2563eb;"><i class="fa-solid fa-tags"></i> <?=isset($edit_data)?'Edit Kategori':'Tambah Kategori'?></div>
        <?php if (isset($edit_data)): ?>
        <form method="POST" class="form-inline" style="display:flex;gap:12px;align-items:center;flex-wrap:wrap;">
            <input type="hidden" name="id" value="<?=$edit_data['id']?>">
            <input type="text" name="nama_kategori" value="<?=htmlspecialchars($edit_data['nama_kategori'])?>" placeholder="Nama Kategori" required style="flex:2;padding:12px 14px;border-radius:10px;border:1.5px solid #e5e7eb;font-size:1.05rem;">
            <select name="tipe" required style="flex:1;padding:12px 14px;border-radius:10px;border:1.5px solid #e5e7eb;font-size:1.05rem;">
                <option value="pemasukan" <?=$edit_data['tipe']=='pemasukan'?'selected':''?>>Pemasukan</option>
                <option value="pengeluaran" <?=$edit_data['tipe']=='pengeluaran'?'selected':''?>>Pengeluaran</option>
            </select>
            <button type="submit" name="update" class="kategori-btn" style="background:#2563eb;color:#fff;border:none;border-radius:10px;padding:12px 28px;font-size:1.05rem;font-weight:600;">Update</button>
            <a href="kategori.php" class="kategori-btn-cancel" style="background:#f3f4f6;color:#18181b;border-radius:10px;padding:12px 24px;font-size:1.05rem;font-weight:500;margin-left:6px;text-decoration:none;">Batal</a>
        </form>
        <?php else: ?>
        <form method="POST" class="form-inline" style="display:flex;gap:12px;align-items:center;flex-wrap:wrap;">
            <input type="text" name="nama_kategori" placeholder="Nama Kategori" required style="flex:2;padding:12px 14px;border-radius:10px;border:1.5px solid #e5e7eb;font-size:1.05rem;">
            <select name="tipe" required style="flex:1;padding:12px 14px;border-radius:10px;border:1.5px solid #e5e7eb;font-size:1.05rem;">
                <option value="pemasukan">Pemasukan</option>
                <option value="pengeluaran">Pengeluaran</option>
            </select>
            <button type="submit" name="tambah" class="kategori-btn" style="background:#2563eb;color:#fff;border:none;border-radius:10px;padding:12px 28px;font-size:1.05rem;font-weight:600;">Tambah</button>
        </form>
        <?php endif; ?>
        </div>
        </div>
        <div style="background:#fff;border-radius:18px;box-shadow:0 2px 12px rgba(37,99,235,0.08);padding:32px 20px 24px 20px;border:1px solid #e5e7eb;">
        <h2 style="margin-top:0;font-size:1.25rem;font-weight:700;color:#2563eb;margin-bottom:18px;display:flex;align-items:center;gap:10px;"><i class="fa-solid fa-list"></i> Daftar Kategori</h2>
        <table class="data-table" style="width:auto;max-width:100%;border-collapse:collapse;border:1px solid #e5e7eb;table-layout:auto;border-radius:16px;overflow:hidden;">
            <tr style="background:#eaf0ff;">
                <th style="border:1px solid #e5e7eb;min-width:140px;max-width:220px;padding:12px 18px;border-top-left-radius:16px;">Nama Kategori</th>
                <th style="border:1px solid #e5e7eb;min-width:90px;max-width:120px;padding:12px 18px;">Tipe</th>
                <th style="border:1px solid #e5e7eb;min-width:120px;max-width:160px;padding:12px 18px;border-top-right-radius:16px;">Aksi</th>
            </tr>
            <?php while($row = mysqli_fetch_assoc($kategori)): ?>
            <tr>
                <td style="border:1px solid #e5e7eb; font-weight:600;letter-spacing:0.5px;min-width:140px;max-width:220px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;padding:12px 18px;">
                    <?=htmlspecialchars($row['nama_kategori'])?>
                </td>
                <td style="border:1px solid #e5e7eb;min-width:90px;max-width:120px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;padding:12px 18px;">
                  <span style="display:inline-block;padding:6px 18px;border-radius:12px;font-size:0.98rem;font-weight:600;<?=($row['tipe']=='pemasukan'?'background:#eafcf3;color:#22c55e;':'background:#fff3f3;color:#ef4444;')?>">
                    <?=ucfirst($row['tipe'])?>
                  </span>
                </td>
                <td style="border:1px solid #e5e7eb;min-width:120px;max-width:160px;white-space:nowrap;padding:12px 18px;">
                    <a href="?edit=<?=$row['id']?>" class="btn-edit" style="background:#eaf0ff;color:#2563eb;border-radius:8px;padding:8px 18px;font-weight:600;text-decoration:none;margin-right:10px;display:inline-block;">Edit</a>
                    <a href="?hapus=<?=$row['id']?>" onclick="return confirm('Hapus kategori?')" class="btn-hapus" style="background:#fee2e2;color:#b91c1c;border-radius:8px;padding:8px 18px;font-weight:600;text-decoration:none;margin-bottom:6px;display:inline-block;">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
</body>
</html> 