<?php
session_start();
if (!isset($_SESSION['user'])) { header('Location: ../login.php'); exit; }
include '../config/db.php';
// Ambil filter dari GET
$q = $_GET['q'] ?? '';
$tipe = $_GET['tipe'] ?? '';
$kategori = $_GET['kategori'] ?? '';
$kegiatan = $_GET['kegiatan'] ?? '';
// Query kategori unik
$kategori_list = mysqli_query($conn, "SELECT DISTINCT nama_kategori FROM kategori ORDER BY nama_kategori");
// Query kegiatan unik
$kegiatan_list = mysqli_query($conn, "SELECT DISTINCT nama FROM kegiatan ORDER BY nama");
// Query histori dengan filter
$where = [];
if ($tipe) $where[] = "tipe = '".mysqli_real_escape_string($conn, $tipe)."'";
if ($kategori) $where[] = "nama_kategori = '".mysqli_real_escape_string($conn, $kategori)."'";
if ($kegiatan) $where[] = "nama_kegiatan = '".mysqli_real_escape_string($conn, $kegiatan)."'";
if ($q) $where[] = "(keterangan LIKE '%".mysqli_real_escape_string($conn, $q)."%' OR nama_kegiatan LIKE '%".mysqli_real_escape_string($conn, $q)."%')";
$where_sql = $where ? ('WHERE '.implode(' AND ', $where)) : '';
$histori = mysqli_query($conn, "
    SELECT * FROM (
        SELECT 'Pemasukan' as tipe, p.id, p.tanggal, p.keterangan, p.jumlah, p.kategori_id, k.nama_kategori, p.kegiatan_id, keg.nama as nama_kegiatan, p.bukti, u.nama_lengkap as user_nama, p.sumber_dana, NULL as keperluan, NULL as penerima
        FROM pemasukan p
        LEFT JOIN kategori k ON p.kategori_id=k.id
        LEFT JOIN users u ON p.user_id=u.id
        LEFT JOIN kegiatan keg ON p.kegiatan_id=keg.id
        UNION ALL
        SELECT 'Pengeluaran' as tipe, p.id, p.tanggal, p.keterangan, p.jumlah, p.kategori_id, k.nama_kategori, p.kegiatan_id, keg.nama as nama_kegiatan, p.bukti, u.nama_lengkap as user_nama, NULL as sumber_dana, p.keperluan, p.penerima
        FROM pengeluaran p
        LEFT JOIN kategori k ON p.kategori_id=k.id
        LEFT JOIN users u ON p.user_id=u.id
        LEFT JOIN kegiatan keg ON p.kegiatan_id=keg.id
    ) as alltrx $where_sql
    ORDER BY tanggal DESC, tipe DESC
");
// Statistik
$stat = mysqli_query($conn, "SELECT COUNT(*) as total, SUM(IFNULL(jumlah,0)) as total_masuk FROM pemasukan");
$stat_masuk = mysqli_fetch_assoc($stat);
$stat2 = mysqli_query($conn, "SELECT SUM(IFNULL(jumlah,0)) as total_keluar FROM pengeluaran");
$stat_keluar = mysqli_fetch_assoc($stat2);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Histori Transaksi - SIFOSIS</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
    .histori-filter-card {background:#fff; border-radius:18px; box-shadow:0 2px 12px rgba(0,0,0,0.06); border:1px solid #e5e7eb; padding:24px 24px 18px 24px; margin-bottom:28px;}
    .histori-filter-row {display:flex; gap:12px; margin-bottom:12px;}
    .histori-filter-row input, .histori-filter-row select {background:#f3f4f6; border:none; border-radius:10px; padding:10px 14px; font-size:1.05rem;}
    .histori-stat-row {display:flex; gap:18px; margin-bottom:28px;}
    .histori-stat-card {flex:1; background:#fff; border-radius:16px; box-shadow:0 2px 12px rgba(0,0,0,0.06); border:1px solid #e5e7eb; padding:22px 20px 18px 20px; display:flex; flex-direction:column; align-items:center;}
    .histori-stat-title {color:#64748b; font-size:1.05rem; margin-bottom:6px;}
    .histori-stat-value {font-size:1.5rem; font-weight:700;}
    .histori-stat-value.green {color:#22c55e;}
    .histori-stat-value.red {color:#ef4444;}
    .histori-list {display:flex; flex-direction:column; gap:16px;}
    .histori-card {background:#fff; border-radius:16px; box-shadow:0 2px 12px rgba(0,0,0,0.06); border:1px solid #e5e7eb; padding:18px 20px; display:flex; align-items:center; justify-content:space-between; gap:18px;}
    .histori-card-main {display:flex; align-items:center; gap:16px;}
    .histori-dot {width:12px; height:12px; border-radius:50%; display:inline-block; margin-right:8px;}
    .histori-dot.masuk {background:#22c55e;}
    .histori-dot.keluar {background:#ef4444;}
    .histori-info {display:flex; flex-direction:column;}
    .histori-title {font-size:1.12rem; font-weight:600; color:#18181b;}
    .histori-meta {font-size:0.98rem; color:#64748b; margin-top:2px;}
    .histori-badge {display:inline-block; padding:4px 14px; border-radius:12px; font-size:0.98rem; font-weight:500; margin-left:8px;}
    .histori-badge.masuk {background:#18181b; color:#fff;}
    .histori-badge.keluar {background:#ef4444; color:#fff;}
    .histori-jumlah {font-size:1.18rem; font-weight:700;}
    .histori-jumlah.masuk {color:#22c55e;}
    .histori-jumlah.keluar {color:#ef4444;}
    .histori-view-btn {background:#f3f4f6; border:none; border-radius:8px; padding:8px 12px; cursor:pointer; font-size:1.1rem;}
    .histori-view-btn:hover {background:#eaf0ff;}
    /* Modal */
    .modal-bg {position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.18);display:none;align-items:center;justify-content:center;z-index:1000; backdrop-filter:blur(4px); animation:fadeIn 0.3s ease-out;}
    .modal-bg.active {display:flex;}
    .modal-box {background:#fff;border-radius:18px;max-width:480px;width:95vw;padding:32px 28px;box-shadow:0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04);position:relative; border:1px solid #e5e7eb; animation:slideIn 0.4s ease-out;}
    
    @keyframes fadeIn {from{opacity:0;} to{opacity:1;}}
    @keyframes slideIn {from{transform:translateY(-30px); opacity:0;} to{transform:translateY(0); opacity:1;}}
    .modal-close {position:absolute;top:18px;right:18px;font-size:1.3rem;cursor:pointer;color:#64748b;}
    .modal-title {font-size:1.35rem;font-weight:700;margin-bottom:8px;}
    .modal-section {margin-bottom:14px;}
    .modal-label {font-size:1.05rem;color:#64748b;}
    .modal-value {font-size:1.12rem;font-weight:500;color:#18181b;}
    .modal-bukti-box {border:2px dashed #e5e7eb;border-radius:12px;padding:14px 10px;margin-top:8px;text-align:center;}
    .modal-bukti-link {display:inline-block;margin-top:8px;background:#18181b;color:#fff;padding:8px 18px;border-radius:10px;text-decoration:none;font-weight:500;}
    .modal-detail-grid {
      display: grid;
      grid-template-columns: 160px 1fr;
      row-gap: 10px;
      column-gap: 24px;
      align-items: start;
      margin-bottom: 18px;
    }
    .modal-detail-label {
      color: #64748b;
      font-size: 1.05rem;
      font-weight: 500;
      text-align: left;
    }
    .modal-detail-value {
      color: #18181b;
      font-size: 1.13rem;
      font-weight: 600;
      text-align: left;
      word-break: break-word;
    }
    .modal-detail-value.green { color: #22c55e; }
    .modal-detail-bukti-box {
      border: 2px dashed #e5e7eb;
      border-radius: 12px;
      padding: 14px 10px;
      margin-top: 8px;
      text-align: left;
      background: #f7faff;
      font-size: 1.05rem;
      color: #2563eb;
      display: flex;
      align-items: center;
      gap: 16px;
    }
    .modal-detail-btn {
      background: #18181b;
      color: #fff;
      padding: 8px 18px;
      border-radius: 10px;
      border: none;
      font-weight: 500;
      font-size: 1.05rem;
      margin-left: 8px;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      transition: background 0.15s;
      text-decoration: none;
    }
    .modal-detail-btn:hover { background: #2563eb; }
    @media (max-width: 600px) {
      .modal-detail-grid { grid-template-columns: 1fr; }
    }
    </style>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script>
    function showModal(idx) {
      document.getElementById('modal-bg-'+idx).classList.add('active');
    }
    function closeModal(idx) {
      document.getElementById('modal-bg-'+idx).classList.remove('active');
    }
    function downloadBuktiPDF(filename, url) {
      fetch(url)
        .then(res => res.blob())
        .then(blob => {
          const reader = new FileReader();
          reader.onload = function() {
            const doc = new window.jspdf.jsPDF();
            doc.text('Bukti Pengeluaran', 10, 10);
            doc.text('File: ' + filename, 10, 20);
            if (filename.match(/\.(jpg|jpeg|png)$/i)) {
              doc.addImage(reader.result, 'JPEG', 10, 30, 180, 120);
            } else {
              doc.text('Lihat file asli di: ' + url, 10, 40);
            }
            doc.save(filename.replace(/\.[^/.]+$/, '') + '.pdf');
          };
          if (filename.match(/\.(jpg|jpeg|png)$/i)) {
            reader.readAsDataURL(blob);
          } else {
            reader.readAsText(blob);
          }
        });
    }
    </script>
</head>
<body class="dashboard-bg">
<?php include 'sidebar.php'; ?>
<div class="main-content">
<?php $pageTitle = 'Histori Transaksi'; include 'navbar.php'; ?>
    <div class="dashboard-content">
        <h1 class="dashboard-title">Histori Transaksi</h1>
        <div class="dashboard-desc">Riwayat lengkap semua transaksi keuangan OSIS dengan detail dan bukti</div>
        <div class="histori-filter-card">
            <div style="font-weight:600;font-size:1.1rem;margin-bottom:4px;">Filter & Pencarian</div>
            <div style="color:#64748b;font-size:1.01rem;margin-bottom:12px;">Gunakan filter untuk mencari transaksi tertentu</div>
            <form method="GET" class="histori-filter-row" id="filterForm">
                <input type="text" name="q" placeholder="Cari deskripsi atau kegiatan..." style="flex:2;" value="<?=htmlspecialchars($q)?>">
                <select name="tipe" style="flex:1;" onchange="document.getElementById('filterForm').submit()">
                    <option value="">Semua Tipe</option>
                    <option value="Pemasukan" <?=$tipe=='Pemasukan'?'selected':''?>>Pemasukan</option>
                    <option value="Pengeluaran" <?=$tipe=='Pengeluaran'?'selected':''?>>Pengeluaran</option>
                </select>
                <select name="kategori" style="flex:1;" onchange="document.getElementById('filterForm').submit()">
                    <option value="">Semua Kategori</option>
                    <?php while($kat = mysqli_fetch_assoc($kategori_list)): ?>
                    <option value="<?=htmlspecialchars($kat['nama_kategori'])?>" <?=$kategori==$kat['nama_kategori']?'selected':''?>><?=htmlspecialchars($kat['nama_kategori'])?></option>
                    <?php endwhile; ?>
                </select>
                <select name="kegiatan" style="flex:1;" onchange="document.getElementById('filterForm').submit()">
                    <option value="">Semua Kegiatan</option>
                    <?php while($keg = mysqli_fetch_assoc($kegiatan_list)): ?>
                    <option value="<?=htmlspecialchars($keg['nama'])?>" <?=$kegiatan==$keg['nama']?'selected':''?>><?=htmlspecialchars($keg['nama'])?></option>
                    <?php endwhile; ?>
                </select>
            </form>
        </div>
        <div class="histori-stat-row">
            <div class="histori-stat-card">
                <div class="histori-stat-title">Total Transaksi</div>
                <div class="histori-stat-value"><?=$stat_masuk['total']??0?></div>
            </div>
            <div class="histori-stat-card">
                <div class="histori-stat-title">Total Pemasukan</div>
                <div class="histori-stat-value green">Rp <?=number_format($stat_masuk['total_masuk']??0,0,',','.')?></div>
            </div>
            <div class="histori-stat-card">
                <div class="histori-stat-title">Total Pengeluaran</div>
                <div class="histori-stat-value red">Rp <?=number_format($stat_keluar['total_keluar']??0,0,',','.')?></div>
            </div>
        </div>
        <div class="histori-list">
        <?php $idx=0; while($row = mysqli_fetch_assoc($histori)): $idx++; ?>
            <div class="histori-card">
                <div class="histori-card-main">
                    <span class="histori-dot <?=strtolower($row['tipe'])=='pemasukan'?'masuk':'keluar'?>"></span>
                    <div class="histori-info">
                        <div class="histori-title">
                            <?=htmlspecialchars($row['keterangan']?:($row['sumber_dana']??$row['keperluan']))?>
                            <span class="histori-badge <?=strtolower($row['tipe'])=='pemasukan'?'masuk':'keluar'?>"><?=$row['tipe']=='Pemasukan'?'Masuk':'Keluar'?></span>
                        </div>
                        <div class="histori-meta">
                            <i class="fa-regular fa-calendar"></i> <?=htmlspecialchars($row['tanggal'])?>
                            <?php if($row['nama_kategori']): ?> | <?=htmlspecialchars($row['nama_kategori'])?><?php endif; ?>
                            <?php if($row['nama_kegiatan']): ?> | <?=htmlspecialchars($row['nama_kegiatan'])?><?php endif; ?>
                            <?php if($row['user_nama']): ?> | oleh <?=htmlspecialchars($row['user_nama'])?><?php endif; ?>
                        </div>
                    </div>
                </div>
                <div style="display:flex;align-items:center;gap:16px;">
                    <span class="histori-jumlah <?=strtolower($row['tipe'])=='pemasukan'?'masuk':'keluar'?>">
                        <?=($row['tipe']=='Pemasukan'?'+':'-')?>Rp <?=number_format(abs($row['jumlah']),0,',','.')?>
                    </span>
                    <button class="histori-view-btn" onclick="showModal(<?=$idx?>)"><i class="fa-regular fa-eye"></i></button>
                </div>
            </div>
            <!-- Modal Detail -->
            <div class="modal-bg" id="modal-bg-<?=$idx?>">
                <div class="modal-box">
                    <span class="modal-close" onclick="closeModal(<?=$idx?>)" style="font-size:1.5rem;top:18px;right:18px;">&times;</span>
                    <div class="modal-title" style="font-size:1.45rem;font-weight:700;margin-bottom:2px;">Detail Transaksi</div>
                    <div style="color:#64748b;font-size:1.05rem;margin-bottom:18px;">Informasi lengkap transaksi #<?=$row['id']?></div>
                    <div class="modal-detail-grid" style="margin-bottom:0;">
                      <div class="modal-detail-label">Tipe Transaksi</div>
                      <div class="modal-detail-value" style="font-size:1.13rem;display:flex;align-items:center;gap:8px;">
                        <?php if($row['tipe']=='Pemasukan'): ?><span style="background:#18181b;color:#fff;border-radius:8px;padding:4px 14px;font-size:0.98rem;font-weight:600;">Pemasukan</span><?php else: ?><span style="background:#ef4444;color:#fff;border-radius:8px;padding:4px 14px;font-size:0.98rem;font-weight:600;">Pengeluaran</span><?php endif; ?>
                      </div>
                      <div class="modal-detail-label">Jumlah</div>
                      <div class="modal-detail-value green" style="font-size:1.18rem;">Rp <?=number_format(abs($row['jumlah']),0,',','.')?></div>
                      <div class="modal-detail-label">Tanggal</div>
                      <div class="modal-detail-value"><?=htmlspecialchars($row['tanggal'])?></div>
                      <div class="modal-detail-label">Kategori</div>
                      <div class="modal-detail-value"><?=htmlspecialchars($row['nama_kategori'])?></div>
                      <div class="modal-detail-label">Kegiatan</div>
                      <div class="modal-detail-value"><?=htmlspecialchars($row['nama_kegiatan'])?></div>
                      <div class="modal-detail-label">Dibuat oleh</div>
                      <div class="modal-detail-value"><?=htmlspecialchars($row['user_nama'])?></div>
                      <div class="modal-detail-label">Deskripsi</div>
                      <div class="modal-detail-value"><?=htmlspecialchars($row['keterangan']?:($row['sumber_dana']??$row['keperluan']))?></div>
                    </div>
                    <?php if($row['bukti']): ?>
                    <div class="modal-detail-label" style="margin-top:18px;margin-bottom:4px;">Bukti Dokumen</div>
                    <div class="modal-detail-bukti-box" style="width:100%;display:block;text-align:left;">
                      <span><?=htmlspecialchars($row['bukti'])?></span>
                    </div>
                    <div style="display:flex;gap:12px;align-items:center;margin-top:10px;">
                      <button class="modal-detail-btn" onclick="downloadBuktiPDF('<?=htmlspecialchars($row['bukti'])?>','<?=$row['tipe']=='Pemasukan'?'../assets/bukti/'.$row['bukti']:'../assets/bukti_pengeluaran/'.$row['bukti']?>')">
                        <i class='fa-solid fa-download'></i> Download Bukti
                      </button>
                      <a class="modal-detail-btn" href="cetak_bukti.php?id=<?=$row['id']?>" target="_blank">
                        <i class='fa-solid fa-print'></i> Cetak Bukti
                      </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endwhile; ?>
        </div>
        <div style="margin-top:32px;text-align:right;">
            <a href="#" class="export-btn"><i class="fa-solid fa-download"></i> Export CSV</a>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
</body>
</html> 