<?php
session_start();
if (!isset($_SESSION['user'])) { header('Location: ../login.php'); exit; }
if ($_SESSION['user']['role'] != 'admin' && $_SESSION['user']['role'] != 'bendahara') { 
    header('Location: 403.php'); 
    exit; 
}
include '../config/db.php';
$upload_dir = '../assets/bukti/';
if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

// Hitung saldo kas terkini
$sum_masuk = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(jumlah) as total FROM pemasukan"));
$sum_keluar = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(jumlah) as total FROM pengeluaran"));
$saldo_kas = ($sum_masuk['total'] ?? 0) - ($sum_keluar['total'] ?? 0);

// 1. Ambil data kegiatan
$kegiatan_list = mysqli_query($conn, "SELECT id, nama FROM kegiatan ORDER BY tanggal DESC, nama ASC");
// Tambah pemasukan
if (isset($_POST['tambah'])) {
    $tanggal = $_POST['tanggal'];
    $jumlah = $_POST['jumlah'];
    $kategori_id = $_POST['kategori_id'];
    $sumber_dana = $_POST['sumber_dana'];
    $keterangan = $_POST['keterangan'];
    $kegiatan_id = isset($_POST['kegiatan_id']) ? (int)$_POST['kegiatan_id'] : 'NULL';
    $user_id = $_SESSION['user']['id'];
    $bukti = '';
    if (!empty($_FILES['bukti']['name'])) {
        $ext = pathinfo($_FILES['bukti']['name'], PATHINFO_EXTENSION);
        $bukti = 'bukti_'.time().'_'.rand(100,999).'.'.$ext;
        move_uploaded_file($_FILES['bukti']['tmp_name'], $upload_dir.$bukti);
    }
    mysqli_query($conn, "INSERT INTO pemasukan (tanggal, jumlah, kategori_id, sumber_dana, keterangan, bukti, user_id, kegiatan_id) VALUES ('$tanggal', '$jumlah', '$kategori_id', '$sumber_dana', '$keterangan', '$bukti', '$user_id', " . ($kegiatan_id ?: 'NULL') . ")");
    
    // Update chart otomatis setelah insert
    include '../functions/update_chart.php';
    refreshAllCharts($conn);
    
    header('Location: pemasukan.php');
    exit;
}
// Edit pemasukan
if (isset($_GET['edit'])) {
    $edit_id = $_GET['edit'];
    $edit_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM pemasukan WHERE id=$edit_id"));
}
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $tanggal = $_POST['tanggal'];
    $jumlah = $_POST['jumlah'];
    $kategori_id = $_POST['kategori_id'];
    $sumber_dana = $_POST['sumber_dana'];
    $keterangan = $_POST['keterangan'];
    $kegiatan_id = isset($_POST['kegiatan_id']) ? (int)$_POST['kegiatan_id'] : 'NULL';
    $bukti = $_POST['bukti_lama'];
    if (!empty($_FILES['bukti']['name'])) {
        $ext = pathinfo($_FILES['bukti']['name'], PATHINFO_EXTENSION);
        $bukti = 'bukti_'.time().'_'.rand(100,999).'.'.$ext;
        move_uploaded_file($_FILES['bukti']['tmp_name'], $upload_dir.$bukti);
    }
    mysqli_query($conn, "UPDATE pemasukan SET tanggal='$tanggal', jumlah='$jumlah', kategori_id='$kategori_id', sumber_dana='$sumber_dana', keterangan='$keterangan', bukti='$bukti', kegiatan_id=" . ($kegiatan_id ?: 'NULL') . " WHERE id=$id");
    
    // Update chart otomatis setelah update
    include '../functions/update_chart.php';
    refreshAllCharts($conn);
    
    $_SESSION['success_message'] = 'Data berhasil diedit!';
    header('Location: pemasukan.php');
    exit;
}
// Hapus pemasukan
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM pemasukan WHERE id=$id");
    
    // Update chart otomatis setelah delete
    include '../functions/update_chart.php';
    refreshAllCharts($conn);
    
    $_SESSION['delete_message'] = 'Data berhasil dihapus!';
    header('Location: pemasukan.php');
    exit;
}
// Ambil data
$pemasukan = mysqli_query($conn, "SELECT p.*, k.nama_kategori FROM pemasukan p LEFT JOIN kategori k ON p.kategori_id=k.id ORDER BY p.tanggal DESC");
$kategori = mysqli_query($conn, "SELECT * FROM kategori WHERE tipe='pemasukan'");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pemasukan - SIFOSIS</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <style>
      .saldo-icon {
  
    color: #f59e0b;         /* bisa sesuaikan tema */
}
    .form-card {background:#fff; border-radius:18px; box-shadow:0 2px 12px rgba(240, 29, 29, 0.06); padding:32px 28px; margin-bottom:32px; border:1px solid #e5e7eb;}
    .form-row {display:flex; gap:18px; align-items:flex-start;}
    .form-col {flex:1; max-width:600px;}
    .form-col:first-child {flex:2; max-width:800px;}
    .tips-card {background:#fff; border-radius:18px; box-shadow:0 2px 12px rgba(0, 0, 0, 0.94); padding:32px 28px; border:1px solid #f1f5f9;}
    .tips-list {margin:0; padding:0; list-style:none;}
    .tips-list li {margin-bottom:18px; font-size:1.05rem;}
    .tips-list b {color:#18181b;}
    .saldo-card {background:#fff; border-radius:18px; box-shadow:0 2px 12px rgba(0,0,0,0.06); padding:28px 24px; border:1px solid #e5e7eb; text-align:center; margin-top:18px;}
    .saldo-label {font-size:1.08rem; color:#18181b; font-weight:500; display:flex; align-items:center; justify-content:center; gap:8px; margin-bottom:8px;}
    .saldo-value {font-size:2rem; color:#22c55e; font-weight:700;}
    .saldo-desc {color:#64748b; font-size:1.05rem; margin-top:4px;}
    .form-label {font-weight:500; margin-bottom:6px; display:block; color:#18181b;}
    .form-input, .form-select, .form-textarea {width:100%; padding:12px 14px; border:none; border-radius:10px; background: #f4f6fa; font-size:1rem; color: #18181b; margin-bottom:16px; box-sizing:border-box;}
    .form-textarea {min-height:60px;}
    .form-btn-main {padding:13px 0; background:#0a0a23; color:#fff; border:none; border-radius:10px; font-size:1.1rem; font-weight:500; margin-top:12px; cursor:pointer; transition:background 0.2s; flex:1;}
    .form-btn-main:hover {background:#18181b;}
    .form-btn-reset {padding:13px 32px; background:#fff; color:#18181b; border:1px solid #e5e7eb; border-radius:10px; font-size:1.1rem; font-weight:500; cursor:pointer; transition:background 0.2s; text-decoration:none; display:inline-flex; align-items:center; justify-content:center; min-width:120px; height:100%; margin-top:12px;}
    .form-btn-reset:hover {background:#f1f5f9;}
    .form-input-row {display:flex; gap:16px; margin-bottom:16px;}
    .form-input-col {flex:1;}
    @media (max-width:1000px){.form-row{flex-direction:column;} .form-col{max-width:100%;}}
    @media (max-width:768px){.form-input-row{flex-direction:column;} .form-input-col{margin-bottom:16px;}}
    .notif-sukses {
  background: #eafcf3;
  color: #16a34a;
  border: 1.5px solid #bbf7d0;
  border-radius: 12px;
  padding: 14px 24px;
  font-size: 1.08rem;
  font-weight: 600;
  margin-bottom: 18px;
  display: flex;
  align-items: center;
  gap: 12px;
  box-shadow: 0 2px 12px rgba(22,163,74,0.08);
  animation: fadeInNotif 0.5s;
}
.notif-sukses i {font-size:1.3em;}
@keyframes fadeInNotif {from{opacity:0;transform:translateY(-10px);} to{opacity:1;transform:translateY(0);}}
.notif-float {
  position: fixed;
  top: 32px;
  right: 32px;
  z-index: 9999;
  min-width: 260px;
  max-width: 90vw;
  padding: 16px 28px;
  border-radius: 14px;
  font-size: 1.08rem;
  font-weight: 600;
  display: flex;
  align-items: center;
  gap: 14px;
  box-shadow: 0 4px 24px rgba(0,0,0,0.13);
  animation: fadeInNotif 0.5s;
}
.notif-success {
  background: #eafcf3;
  color: #16a34a;
  border: 1.5px solid #bbf7d0;
}
.notif-danger {
  background: #fee2e2;
  color: #dc2626;
  border: 1.5px solid #fecaca;
}
.notif-float i {font-size:1.3em;}
@keyframes fadeInNotif {from{opacity:0;transform:translateY(-10px);} to{opacity:1;transform:translateY(0);}}
    </style>
</head>
<body class="dashboard-bg">
<?php include 'sidebar.php'; ?>
<div class="main-content">
<?php $pageTitle = 'Input Pemasukan'; include 'navbar.php'; ?>
<?php if (isset($_SESSION['success_message'])): ?>
<div class="notif-float notif-success" id="notifSukses">
    <i class="fa fa-check-circle"></i> <?= htmlspecialchars($_SESSION['success_message']) ?>
</div>
<?php unset($_SESSION['success_message']); endif; ?>
<?php if (isset($_SESSION['delete_message'])): ?>
<div class="notif-float notif-danger" id="notifHapus">
    <i class="fa fa-trash"></i> <?= htmlspecialchars($_SESSION['delete_message']) ?>
</div>
<?php unset($_SESSION['delete_message']); endif; ?>
    <div class="dashboard-content">
        <h1 class="dashboard-title">Input Pemasukan Dana</h1>
        <div class="dashboard-desc">Catat pemasukan dana OSIS dari berbagai sumber</div>
        <div class="form-row">
            <div class="form-col">
                <div class="form-card">
                    <div style="font-size:1.15rem;font-weight:600;">Form Pemasukan</div>
                    <div style="color:#64748b;margin-bottom:18px;">Lengkapi data pemasukan dana dengan detail yang akurat</div>
                    <form method="POST" enctype="multipart/form-data">
                        <?php if (isset($edit_data)): ?>
                        <input type="hidden" name="id" value="<?=$edit_data['id']?>">
                        <?php endif; ?>
                        <div class="form-input-row">
                            <div class="form-input-col">
                                <label class="form-label">Jumlah (Rp) *</label>
                                <input type="number" name="jumlah" class="form-input" min="0" value="<?=isset($edit_data)?$edit_data['jumlah']:''?>" required>
                            </div>
                            <div class="form-input-col">
                                <label class="form-label">Tanggal *</label>
                                <input type="date" name="tanggal" class="form-input" value="<?=isset($edit_data)?$edit_data['tanggal']:''?>" required>
                            </div>
                        </div>
                        <label class="form-label">Kategori *</label>
                        <select name="kategori_id" class="form-select" required>
                            <option value="">Pilih kategori pemasukan</option>
                            <?php $kategori2 = mysqli_query($conn, "SELECT * FROM kategori WHERE tipe='pemasukan'");
                            while($k = mysqli_fetch_assoc($kategori2)) {
                                $sel = (isset($edit_data) && $edit_data['kategori_id']==$k['id']) ? 'selected' : '';
                                echo "<option value='{$k['id']}' $sel>{$k['nama_kategori']}</option>";
                            } ?>
                        </select>
                        <label class="form-label">Sumber Dana *</label>
                        <input type="text" name="sumber_dana" class="form-input" placeholder="e.g. Iuran Anggota Kelas XI, Sponsor PT ABC" value="<?=isset($edit_data)?htmlspecialchars($edit_data['sumber_dana']):''?>" required>
                        <label class="form-label">Kegiatan Terkait</label>
                        <select name="kegiatan_id" class="form-select">
                            <option value="">Pilih kegiatan (opsional)</option>
                            <?php while($k = mysqli_fetch_assoc($kegiatan_list)) {
                                $sel = (isset($edit_data) && $edit_data['kegiatan_id']==$k['id']) ? 'selected' : '';
                                echo "<option value='{$k['id']}' $sel>{$k['nama']}</option>";
                            } ?>
                        </select>
                        <label class="form-label">Keterangan</label>
                        <textarea name="keterangan" class="form-textarea" placeholder="Detail tambahan mengenai pemasukan ini..."><?=isset($edit_data)?htmlspecialchars($edit_data['keterangan']):''?></textarea>
                        <label class="form-label">Bukti/Dokumen</label>
                        <input type="file" name="bukti" class="form-input" accept=".jpg,.jpeg,.png,.pdf">
                        <?php if (isset($edit_data) && $edit_data['bukti']): ?>
                        <div style="margin-bottom:10px;">Bukti saat ini: <a href="../assets/bukti/<?=$edit_data['bukti']?>" target="_blank">Lihat</a></div>
                        <input type="hidden" name="bukti_lama" value="<?=$edit_data['bukti']?>">
                        <?php endif; ?>
                        <div style="display:flex;gap:12px;align-items:flex-end;margin-top:12px;">
                            <button type="submit" name="<?=isset($edit_data)?'update':'tambah'?>" class="form-btn-main">
                              <span class="material-icons" style="vertical-align:middle;font-size:1.3rem;color: #62ff56ff;">add_circle</span> 
                              <?=isset($edit_data)?'Update Pemasukan':'Simpan Pemasukan'?>
                          </button>

                            <button type="reset" class="form-btn-reset">Reset</button>
                            <?php if (isset($edit_data)): ?><a href="pemasukan.php" class="form-btn-reset">Batal</a><?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>
            <div class="form-col">
               <div class="tips-card" style="display:flex;flex-direction:column;gap:18px;background:#fff;border-radius:18px;box-shadow:0 2px 12px rgba(37,99,235,0.08);padding:28px 24px 24px 24px;border:1px solid #e5e7eb;">
  <div style="font-size:1.1rem;font-weight:600;margin-bottom:2px;">Tips Input Pemasukan</div>
  <ul class="tips-list" style="list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:18px;">
    <li style="display:flex;align-items:flex-start;gap:14px;">
      <span class="material-icons" style="font-size:1.3rem;color:#2563EB;">edit_note</span>
      <div>
        <span style="font-weight:600;font-size:1.1rem;">Pastikan Data Akurat</span><br>
        <span style="color:#64748b;font-size:0.88rem;">Periksa kembali jumlah dan sumber dana sebelum menyimpan</span>
      </div>
    </li>
    <li style="display:flex;align-items:flex-start;gap:14px;">
      <span class="material-icons" style="font-size:1.3rem;color:#14B8A6;">attach_file</span>
      <div>
        <span style="font-weight:600;font-size:1.1rem;">Upload Bukti</span><br>
        <span style="color:#64748b;font-size:0.88rem;">Selalu sertakan bukti transfer atau kwitansi untuk transparansi</span>
      </div>
    </li>
    <li style="display:flex;align-items:flex-start;gap:14px;">
      <span class="material-icons" style="font-size:1.3rem;color:#FACC15;">event</span>
      <div>
        <span style="font-weight:600;font-size:1.1rem;">Catat Tepat Waktu</span><br>
        <span style="color:#64748b;font-size:0.88rem;">Input data sesegera mungkin setelah dana diterima</span>
      </div>
    </li>
    <li style="display:flex;align-items:flex-start;gap:14px;">
      <span class="material-icons" style="font-size:1.3rem;color:#F97316;">label</span>
      <div>
        <span style="font-weight:600;font-size:1.1rem;">Kategorisasi</span><br>
        <span style="color:#64748b;font-size:0.88rem;">Pilih kategori yang tepat untuk memudahkan laporan</span>
      </div>
    </li>
  </ul>
</div>

<div class="saldo-card">
    <div class="saldo-label">
        <span class="material-icons saldo-icon" style="font-size:1.3em;color:#22C55E;">attach_money</span> Saldo Kas Terkini
    </div>
    <div class="saldo-value">Rp <?=number_format($saldo_kas,0,',','.')?></div>
    <div class="saldo-desc">Saldo tersedia untuk pengeluaran</div>
</div>

            </div>
        </div>
        <h2 style="margin-top:32px;">Daftar Pemasukan</h2>
        <div style="background:#fff;border-radius:18px;box-shadow:0 2px 12px rgba(37,99,235,0.08);padding:28px 24px 18px 24px;border:1px solid #e5e7eb;margin-bottom:32px;">
<table class="data-table" style="width:100%;border-collapse:collapse;background:transparent;border:1px solid #e5e7eb;">
    <tr style="background:#eaf0ff;">
        <th style="padding:14px 16px;font-size:1.08rem;font-weight:700;color:#18181b;border:1px solid #e5e7eb;">Tanggal</th>
        <th style="padding:14px 16px;font-size:1.08rem;font-weight:700;color:#18181b;border:1px solid #e5e7eb;">Jumlah</th>
        <th style="padding:14px 16px;font-size:1.08rem;font-weight:700;color:#18181b;border:1px solid #e5e7eb;">Kategori</th>
        <th style="padding:14px 16px;font-size:1.08rem;font-weight:700;color:#18181b;border:1px solid #e5e7eb;">Sumber Dana</th>
        <th style="padding:14px 16px;font-size:1.08rem;font-weight:700;color:#18181b;border:1px solid #e5e7eb;">Keterangan</th>
        <th style="padding:14px 16px;font-size:1.08rem;font-weight:700;color:#18181b;border:1px solid #e5e7eb;">Bukti</th>
        <th style="padding:14px 16px;font-size:1.08rem;font-weight:700;color:#18181b;border:1px solid #e5e7eb;">Aksi</th>
    </tr>
    <?php while($row = mysqli_fetch_assoc($pemasukan)): ?>
    <tr style="border-bottom:1px solid #f1f5f9;">
        <td style="padding:12px 14px;border:1px solid #e5e7eb;"><?=htmlspecialchars($row['tanggal'])?></td>
        <td style="padding:12px 14px;border:1px solid #e5e7eb;">Rp <?=number_format($row['jumlah'],0,',','.')?></td>
        <td style="padding:12px 14px;border:1px solid #e5e7eb;"><?=htmlspecialchars($row['nama_kategori'])?></td>
        <td style="padding:12px 14px;border:1px solid #e5e7eb;"><?=htmlspecialchars($row['sumber_dana'])?></td>
        <td style="padding:12px 14px;border:1px solid #e5e7eb;"><?=htmlspecialchars($row['keterangan'])?></td>
        <td style="padding:12px 14px;border:1px solid #e5e7eb;">
            <?php if($row['bukti']): ?><a href="../assets/bukti/<?=$row['bukti']?>" target="_blank" style="color:#2563eb;font-weight:600;text-decoration:none;">Lihat</a><?php endif; ?>
        </td>
        <td style="padding:12px 14px;min-width:120px;border:1px solid #e5e7eb;">
  <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
    <a href="?edit=<?=$row['id']?>" class="btn-edit" style="background:#eaf0ff;color:#2563eb;border-radius:8px;padding:7px 16px;font-weight:600;text-decoration:none;display:inline-block;">Edit</a>
    <a href="?hapus=<?=$row['id']?>" onclick="return confirm('Hapus data?')" class="btn-hapus" style="background:#fee2e2;color:#b91c1c;border-radius:8px;padding:7px 16px;font-weight:600;text-decoration:none;display:inline-block;">Hapus</a>
  </div>
</td>
    </tr>
    <?php endwhile; ?>
</table>
        </div>
    </div>
</div>
<?php include '../footer.php'; ?>
<script>
setTimeout(function(){
  var n=document.getElementById('notifSukses');
  if(n) n.style.display='none';
  var d=document.getElementById('notifHapus');
  if(d) d.style.display='none';
}, 3000);
</script>
</body>
</html> 