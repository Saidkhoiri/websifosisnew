<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user'])) { header('Location: ../login.php'); exit; }
if ($_SESSION['user']['role'] != 'admin' && $_SESSION['user']['role'] != 'bendahara') { 
    header('Location: 403.php'); 
    exit; 
}
include '../config/db.php';

// Ambil data transaksi dari database (pemasukan dan pengeluaran)
$transaksi_query = "
    SELECT 
        p.tanggal,
        'Masuk' as tipe,
        k.nama_kategori as kategori,
        COALESCE(p.keterangan, p.sumber_dana) as deskripsi,
        COALESCE(keg.nama, 'Operasional') as kegiatan,
        p.jumlah,
        'pemasukan' as jenis
    FROM pemasukan p
    LEFT JOIN kategori k ON p.kategori_id = k.id
    LEFT JOIN kegiatan keg ON p.kegiatan_id = keg.id
    
    UNION ALL
    
    SELECT 
        pg.tanggal,
        'Keluar' as tipe,
        k.nama_kategori as kategori,
        COALESCE(pg.keterangan, pg.keperluan) as deskripsi,
        COALESCE(keg.nama, 'Operasional') as kegiatan,
        -pg.jumlah as jumlah,
        'pengeluaran' as jenis
    FROM pengeluaran pg
    LEFT JOIN kategori k ON pg.kategori_id = k.id
    LEFT JOIN kegiatan keg ON pg.kegiatan_id = keg.id
    
    ORDER BY tanggal DESC, jenis ASC
    LIMIT 100
";

$transaksi = mysqli_query($conn, $transaksi_query);
?>

<style>
.laporan-detail {background:#fff; border-radius:18px; box-shadow:0 2px 12px rgba(0,0,0,0.06); padding:32px 28px; margin-bottom:32px; border:1px solid #f1f5f9;}
.laporan-title {font-size:1.5rem; font-weight:700; color:#18181b; margin-bottom:8px;}
.laporan-desc {color:#64748b; font-size:1.05rem; margin-bottom:24px;}
.detail-table-container {max-height:600px; overflow-y:auto; border-radius:12px; border:1px solid #e5e7eb;}
.data-table {width:100%; border-collapse:collapse; margin:0;}
.data-table th, .data-table td {padding:14px 16px; text-align:left; border-bottom:1px solid #e5e7eb; font-size:0.95rem;}
.data-table th {background:#f8fafc; font-weight:700; color:#18181b; position:sticky; top:0; z-index:10;}
.data-table tr:hover {background:#f8fafc;}
.tipe-badge {padding:6px 16px; border-radius:20px; font-size:0.9rem; font-weight:600; text-align:center; display:inline-block;}
.tipe-badge.masuk {background:#18181b; color:#ffffff;}
.tipe-badge.keluar {background:#fee2e2; color:#b91c1c;}
.text-green {color:#16a34a;}
.text-red {color:#dc2626;}
.col-tanggal {width:12%;}
.col-tipe {width:10%;}
.col-kategori {width:15%;}
.col-deskripsi {width:25%;}
.col-kegiatan {width:20%;}
.col-jumlah {width:18%;}
@media (max-width:768px) {
    .detail-table-container {max-height:400px;}
    .data-table th, .data-table td {padding:10px 8px; font-size:0.85rem;}
    .tipe-badge {padding:4px 12px; font-size:0.8rem;}
}
</style>

<div class="laporan-detail">
    <h1 class="laporan-title">Detail Transaksi</h1>
    <div class="laporan-desc">Riwayat lengkap semua transaksi keuangan</div>
    <div class="detail-table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th class="col-tanggal">Tanggal</th>
                    <th class="col-tipe">Tipe</th>
                    <th class="col-kategori">Kategori</th>
                    <th class="col-deskripsi">Deskripsi</th>
                    <th class="col-kegiatan">Kegiatan</th>
                    <th class="col-jumlah">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($transaksi)): ?>
                <tr>
                    <td><?= htmlspecialchars($row['tanggal']) ?></td>
                    <td><span class="tipe-badge <?= strtolower($row['tipe']) ?>"><?= $row['tipe'] ?></span></td>
                    <td><?= htmlspecialchars($row['kategori']) ?></td>
                    <td><?= htmlspecialchars($row['deskripsi']) ?></td>
                    <td><?= htmlspecialchars($row['kegiatan']) ?></td>
                    <td class="<?= $row['jumlah'] >= 0 ? 'text-green' : 'text-red' ?>">
                        <?= $row['jumlah'] >= 0 ? '+' : '-' ?>Rp <?= number_format(abs($row['jumlah']),0,',','.') ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div> 