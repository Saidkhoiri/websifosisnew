<?php
include '../config/db.php';

// Query data pemasukan dan pengeluaran per bulan dari database
$query = "
SELECT 
    DATE_FORMAT(tanggal, '%Y-%m') as bulan,
    DATE_FORMAT(tanggal, '%M %Y') as nama_bulan,
    SUM(CASE WHEN tipe = 'Pemasukan' THEN jumlah ELSE 0 END) as total_masuk,
    SUM(CASE WHEN tipe = 'Pengeluaran' THEN jumlah ELSE 0 END) as total_keluar,
    COUNT(*) as total_transaksi
FROM (
    SELECT 'Pemasukan' as tipe, tanggal, jumlah FROM pemasukan
    UNION ALL
    SELECT 'Pengeluaran' as tipe, tanggal, jumlah FROM pengeluaran
) as all_transaksi
GROUP BY DATE_FORMAT(tanggal, '%Y-%m'), DATE_FORMAT(tanggal, '%M %Y')
ORDER BY bulan DESC
LIMIT 6
";

$result = mysqli_query($conn, $query);
$bulan = [];

while ($row = mysqli_fetch_assoc($result)) {
    $bulan[] = [
        'nama' => $row['nama_bulan'],
        'masuk' => $row['total_masuk'] ?: 0,
        'keluar' => $row['total_keluar'] ?: 0,
        'transaksi' => $row['total_transaksi'] ?: 0
    ];
}

// Jika tidak ada data, tampilkan pesan
if (empty($bulan)) {
    $bulan = [
        ['nama' => 'Belum ada data', 'masuk' => 0, 'keluar' => 0, 'transaksi' => 0]
    ];
}
?>
<style>
.laporan-title {font-size:1.5rem; font-weight:700; color:#18181b; margin-bottom:8px;}
.laporan-desc {color:#64748b; font-size:1.05rem; margin-bottom:24px;}
.laporan-bulanan {background:#fff; border-radius:18px; box-shadow:0 2px 12px rgba(0,0,0,0.06); padding:32px 28px; margin-bottom:32px; border:1px solid #f1f5f9;}
.laporan-header {margin-bottom:2px;}
</style>
<div class="laporan-bulanan">
    <div class="laporan-header">
        <h1 class="laporan-title">Laporan Keuangan Bulanan</h1>
        <div class="laporan-desc">Ringkasan pemasukan dan pengeluaran per bulan</div>
    </div>
    <?php foreach($bulan as $b): $surplus = $b['masuk']-$b['keluar']; ?>
    <div class="laporan-bulan-card">
        <div class="laporan-bulan-header">
            <span><i class="fa-regular fa-calendar"></i> <?= $b['nama'] ?></span>
            <?php if ($b['nama'] != 'Belum ada data'): ?>
            <span class="laporan-badge"><?= $b['transaksi'] ?> transaksi</span>
            <?php endif; ?>
        </div>
        <div class="laporan-bulan-summary">
            <div class="laporan-summary-card masuk">
                <div class="laporan-summary-icon"><i class="fa-solid fa-arrow-trend-up"></i></div>
                <div class="laporan-summary-title">Total Pemasukan</div>
                <div class="laporan-summary-value">Rp <?= number_format($b['masuk'],0,',','.') ?></div>
            </div>
            <div class="laporan-summary-card keluar">
                <div class="laporan-summary-icon"><i class="fa-solid fa-arrow-trend-down"></i></div>
                <div class="laporan-summary-title">Total Pengeluaran</div>
                <div class="laporan-summary-value">Rp <?= number_format($b['keluar'],0,',','.') ?></div>
            </div>
            <div class="laporan-summary-card surplus">
                <div class="laporan-summary-icon"><i class="fa-solid fa-rupiah-sign"></i></div>
                <div class="laporan-summary-title">Surplus/Defisit</div>
                <div class="laporan-summary-value">Rp <?= number_format($surplus,0,',','.') ?></div>
            </div>
            <div class="laporan-summary-card transaksi">
                <div class="laporan-summary-icon"><i class="fa-solid fa-hashtag"></i></div>
                <div class="laporan-summary-title">Jumlah Transaksi</div>
                <div class="laporan-summary-value"><?= $b['transaksi'] ?></div>
            </div>
        </div>
        <?php if ($b['nama'] == 'Belum ada data'): ?>
        <div style="text-align:center; padding:20px; color:#64748b; font-style:italic;">
            Belum ada transaksi yang tercatat. Mulai dengan menambahkan pemasukan atau pengeluaran.
        </div>
        <?php endif; ?>
    </div>
    <?php endforeach; ?>
</div> 