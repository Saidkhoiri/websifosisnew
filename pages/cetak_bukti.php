<?php
session_start();
if (!isset($_SESSION['user'])) { header('Location: ../login.php'); exit; }
include '../config/db.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
// Cek di pemasukan atau pengeluaran
$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT 'Pemasukan' as tipe, p.*, k.nama_kategori, u.nama_lengkap as user_nama, NULL as keperluan, NULL as penerima FROM pemasukan p LEFT JOIN kategori k ON p.kategori_id=k.id LEFT JOIN users u ON p.user_id=u.id WHERE p.id=$id"));
if (!$row) {
  $row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT 'Pengeluaran' as tipe, p.*, k.nama_kategori, u.nama_lengkap as user_nama FROM pengeluaran p LEFT JOIN kategori k ON p.kategori_id=k.id LEFT JOIN users u ON p.user_id=u.id WHERE p.id=$id"));
}
if (!$row) { echo '<div style="padding:32px;font-size:1.2rem;">Data tidak ditemukan.</div>'; exit; }
$bukti_url = $row['tipe']=='Pemasukan' ? "../assets/bukti/{$row['bukti']}" : "../assets/bukti_pengeluaran/{$row['bukti']}";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Bukti Transaksi</title>
    <style>
    body { font-family: 'Segoe UI', Arial, sans-serif; background: #f7faff; margin: 0; padding: 0; }
    .print-container { max-width: 650px; margin: 32px auto; background: #fff; border-radius: 18px; box-shadow: 0 2px 12px rgba(0,0,0,0.06); padding: 36px 32px 32px 32px; border: 1px solid #e5e7eb; }
    .print-header { display: flex; align-items: center; gap: 18px; margin-bottom: 18px; }
    .print-logo { width: 54px; height: 54px; border-radius: 12px; background: #2563eb; display: flex; align-items: center; justify-content: center; }
    .print-logo svg { width: 38px; height: 38px; }
    .print-header-info { flex: 1; }
    .print-title { font-size: 1.35rem; font-weight: 700; margin-bottom: 2px; }
    .print-org { color: #2563eb; font-size: 1.08rem; font-weight: 600; }
    .print-sub { color: #64748b; font-size: 1.05rem; margin-bottom: 18px; }
    .print-table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 12px; overflow: hidden; margin-bottom: 18px; box-shadow: 0 1px 6px rgba(0,0,0,0.04); }
    .print-table th, .print-table td { padding: 12px 16px; text-align: left; font-size: 1.05rem; border-bottom: 1px solid #e5e7eb; }
    .print-table th { background: #f7faff; color: #18181b; font-weight: 600; width: 180px; }
    .print-table tr:nth-child(even) td { background: #f4f6fa; }
    .print-table td { color: #18181b; font-weight: 500; }
    .print-badge { display:inline-block; background:#18181b; color:#fff; border-radius:8px; padding:4px 14px; font-size:0.98rem; font-weight:600; }
    .print-badge.red { background:#ef4444; }
    .print-value.green { color: #22c55e; font-weight:700; }
    .print-bukti-box { border:2px dashed #e5e7eb; border-radius:12px; padding:14px 10px; margin-top:18px; text-align:left; background:#f7faff; font-size:1.05rem; color:#2563eb; }
    .print-bukti-box img { max-width:100%; max-height:320px; display:block; margin-bottom:8px; border-radius:8px; }
    .print-btn { background:#18181b; color:#fff; padding:8px 18px; border-radius:10px; border:none; font-weight:500; font-size:1.05rem; margin-bottom:18px; cursor:pointer; transition:background 0.15s; }
    .print-btn:hover { background:#2563eb; }
    .print-note { color:#64748b; font-size:1.01rem; margin-top:18px; }
    @media print { .print-btn { display:none; } .print-container { box-shadow:none; border: none; } body { background: #fff; } }
    @media (max-width:600px) { .print-container { padding: 16px 4px; } .print-table th, .print-table td { padding: 8px 6px; font-size:0.98rem; } }
    </style>
</head>
<body>
    <div class="print-container">
      <button class="print-btn" onclick="window.print()">Cetak Halaman</button>
      <div class="print-header">
        <div class="print-logo">
          <svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="32" cy="32" r="32" fill="#fff"/><circle cx="32" cy="32" r="28" fill="#2563eb"/><path d="M32 22L44 28L32 34L20 28L32 22Z" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M24 32V36C24 37.1046 28.4772 38 32 38C35.5228 38 40 37.1046 40 36V32" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </div>
        <div class="print-header-info">
          <div class="print-title">Bukti Transaksi Keuangan</div>
          <div class="print-org">OSIS SMKN 5 Surakarta</div>
          <div class="print-sub">Jl. Adi Sucipto No.42, Kerten, Kec. Laweyan, Kota Surakarta | Telp: 0271-713916</div>
        </div>
      </div>
      <table class="print-table">
        <tr><th>Tipe Transaksi</th><td><?php if($row['tipe']=='Pemasukan'): ?><span class="print-badge">Pemasukan</span><?php else: ?><span class="print-badge red">Pengeluaran</span><?php endif; ?></td></tr>
        <tr><th>Jumlah</th><td class="print-value green">Rp <?=number_format(abs($row['jumlah']),0,',','.')?></td></tr>
        <tr><th>Tanggal</th><td><?=htmlspecialchars($row['tanggal'])?></td></tr>
        <tr><th>Kategori</th><td><?=htmlspecialchars($row['nama_kategori'])?></td></tr>
        <tr><th>Kegiatan</th><td><?=htmlspecialchars($row['kegiatan_terkait']??$row['nama_kegiatan']??'-')?></td></tr>
        <tr><th>Dibuat oleh</th><td><?=htmlspecialchars($row['user_nama'])?></td></tr>
        <tr><th>Deskripsi</th><td><?=htmlspecialchars($row['keterangan']?:($row['sumber_dana']??$row['keperluan']))?></td></tr>
      </table>
      <?php if($row['bukti']): ?>
      <div class="print-label" style="margin-top:18px;margin-bottom:4px;">Bukti Dokumen</div>
      <div class="print-bukti-box">
        <?php if(preg_match('/\.(jpg|jpeg|png)$/i', $row['bukti'])): ?>
          <img src="<?=$bukti_url?>" alt="Bukti" >
        <?php endif; ?>
        <span><?=htmlspecialchars($row['bukti'])?></span>
      </div>
      <?php endif; ?>
      <?php if(!empty($row['catatan'])): ?>
      <div class="print-note"><b>Catatan:</b> <?=htmlspecialchars($row['catatan'])?></div>
      <?php endif; ?>
    </div>
</body>
</html> 