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

// Tambah kegiatan
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $tanggal = $_POST['tanggal'];
    $status = $_POST['status'];
    $budget = $_POST['budget'];
    mysqli_query($conn, "INSERT INTO kegiatan (nama, tanggal, status, budget) VALUES ('$nama', '$tanggal', '$status', '$budget')");
    header('Location: laporan.php?tab=kegiatan');
    exit;
}

// Edit kegiatan
if (isset($_GET['edit'])) {
    $edit_id = $_GET['edit'];
    $edit_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM kegiatan WHERE id=$edit_id"));
}

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $tanggal = $_POST['tanggal'];
    $status = $_POST['status'];
    $budget = $_POST['budget'];
    mysqli_query($conn, "UPDATE kegiatan SET nama='$nama', tanggal='$tanggal', status='$status', budget='$budget' WHERE id=$id");
    header('Location: laporan.php?tab=kegiatan');
    exit;
}

// Hapus kegiatan
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM kegiatan WHERE id=$id");
    header('Location: laporan_kegiatan.php');
    exit;
}

// Ambil data kegiatan dengan perhitungan keuangan
$kegiatan_query = "
    SELECT 
        k.*,
        COALESCE(SUM(CASE WHEN p.kegiatan_id = k.id THEN p.jumlah ELSE 0 END), 0) as total_pemasukan,
        COALESCE(SUM(CASE WHEN pg.kegiatan_id = k.id THEN pg.jumlah ELSE 0 END), 0) as total_pengeluaran,
        (COALESCE(SUM(CASE WHEN p.kegiatan_id = k.id THEN p.jumlah ELSE 0 END), 0) - COALESCE(SUM(CASE WHEN pg.kegiatan_id = k.id THEN pg.jumlah ELSE 0 END), 0)) as keuntungan
    FROM kegiatan k
    LEFT JOIN pemasukan p ON k.id = p.kegiatan_id
    LEFT JOIN pengeluaran pg ON k.id = pg.kegiatan_id
    GROUP BY k.id
    ORDER BY k.tanggal DESC
";
$kegiatan = mysqli_query($conn, $kegiatan_query);
?>

<style>
    .laporan-card {background:#fff; border-radius:18px; box-shadow:0 2px 12px rgba(0,0,0,0.06); padding:32px 28px; margin-bottom:32px; border:1px solid #f1f5f9;}
    .laporan-header {display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;}
    .laporan-title {font-size:1.5rem; font-weight:700; color:#18181b; margin-bottom:8px;}
    .laporan-desc {color:#64748b; font-size:1.05rem; margin-bottom:24px;}
    .btn-tambah {background:#2563eb; color:#fff; border:none; border-radius:10px; padding:12px 24px; font-size:1rem; font-weight:600; cursor:pointer; transition:all 0.3s ease;}
    .btn-tambah:hover {background:#1d4ed8;}
    .status-badge {padding:6px 12px; border-radius:16px; font-size:0.85rem; font-weight:600; text-align:center; display:inline-block; white-space:nowrap; max-width:100%; box-sizing:border-box;}
    .status-badge.selesai {background:#dcfce7; color:#166534;}
    .status-badge.perencanaan {background:#f3f4f6; color:#374151;}
    .btn-edit {background:#eaf0ff; color:#2563eb; border:none; border-radius:8px; padding:8px 16px; font-size:0.9rem; font-weight:600; cursor:pointer; transition:all 0.3s ease; margin-right:8px;}
    .btn-edit:hover {background:#dbeafe;}
    .btn-hapus {background:#fee2e2; color:#b91c1c; border:none; border-radius:8px; padding:8px 16px; font-size:0.9rem; font-weight:600; cursor:pointer; transition:all 0.3s ease;}
    .btn-hapus:hover {background:#fecaca;}
    .modal {display:none; position:fixed; z-index:1000; left:0; top:0; width:100%; height:100%; background:rgba(0,0,0,0.5); backdrop-filter:blur(4px); animation:fadeIn 0.3s ease-out;}
    .modal-content {background:#fff; margin:2% auto; padding:32px; border-radius:18px; width:90%; max-width:500px; box-shadow:0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04); border:1px solid #e5e7eb; animation:slideIn 0.4s ease-out;}
    
    @keyframes fadeIn {from{opacity:0;} to{opacity:1;}}
    @keyframes slideIn {from{transform:translateY(-30px); opacity:0;} to{transform:translateY(0); opacity:1;}}
    .modal-header {display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;}
    .modal-title {font-size:1.3rem; font-weight:700; color:#18181b;}
    .close {font-size:2rem; font-weight:bold; cursor:pointer; color:#64748b;}
    .close:hover {color:#18181b;}
    .form-group {margin-bottom:20px;}
    .form-label {font-weight:600; margin-bottom:8px; display:block; color: #18181b;}
    .form-input, .form-select {width:100%; padding:12px 14px; border:1px solid #e5e7eb; border-radius:10px; font-size:1rem; color: #18181b; box-sizing:border-box;}
    .form-input:focus, .form-select:focus {outline:none; border-color: #2563eb; box-shadow:0 0 0 3px rgba(37,99,235,0.1);}
    .modal-buttons {display:flex; gap:12px; margin-top:24px;}
    .btn-primary {background:#2563eb; color:#fff; border:none; border-radius:10px; padding:12px 24px; font-size:1rem; font-weight:600; cursor:pointer; transition:all 0.3s ease; flex:1;}
    .btn-primary:hover {background:#1d4ed8;}
    .btn-secondary {background:#f3f4f6; color:#374151; border:none; border-radius:10px; padding:12px 24px; font-size:1rem; font-weight:600; cursor:pointer; transition:all 0.3s ease; flex:1;}
    .btn-secondary:hover {background:#e5e7eb;}
    .data-table {width:100%; border-collapse:collapse; margin-top:0; background:transparent; border:1px solid #e5e7eb;}
    .data-table th, .data-table td {padding:14px 16px; text-align:left; font-size:1.05rem; border-bottom:1px solid #e5e7eb; border-right:1px solid #e5e7eb; vertical-align:top;}
    .data-table th {background:#eaf0ff !important; color:#18181b; font-weight:600; border-bottom:1px solid #e5e7eb;}
    .data-table th:last-child, .data-table td:last-child {border-right:none;}
    .data-table tr:last-child td {border-bottom:none;}
    .data-table thead {background:#eaf0ff;}
    .data-table td {color:#18181b; background:#fff;}
    .text-green {color:#16a34a;}
    .text-red {color:#dc2626;}
    .col-nama {width:22%;}
    .col-tanggal {width:12%;}
    .col-status {width:12%;}
    .col-budget {width:12%;}
    .col-pemasukan {width:12%;}
    .col-pengeluaran {width:12%;}
    .col-keuntungan {width:12%;}
    .col-aksi {width:10%;}
    .btn-aksi {display:flex; flex-direction:column; gap:6px;}
    .btn-edit, .btn-hapus {padding:8px 14px; font-size:0.85rem; min-width:70px;}
    @media (max-width:900px) {
        .data-table th, .data-table td {padding:10px 6px; font-size:0.98rem;}
        .data-table {font-size:0.98rem;}
    }
    @media (max-width:600px) {
        .data-table, .data-table thead, .data-table tbody, .data-table th, .data-table td, .data-table tr {
            display:block;
            width:100%;
        }
        .data-table tr {margin-bottom:16px;}
        .data-table th {display:none;}
        .data-table td {
            position:relative;
            padding-left:50%;
            min-height:38px;
            border-bottom:1px solid #e5e7eb;
        }
        .data-table td:before {
            position:absolute;
            top:12px;
            left:16px;
            width:45%;
            white-space:nowrap;
            font-weight:600;
            color:#64748b;
            content:attr(data-label);
        }
        .laporan-header {flex-direction:column; gap:16px; align-items:stretch;}
        .modal-content {margin:5% auto; width:95%; padding:24px;}
        .btn-edit, .btn-hapus {padding:4px 8px; font-size:0.75rem; min-width:50px;}
        .laporan-card {max-width:100% !important; margin:0 10px !important;}
    }
    </style>
    
            <div class="laporan-card" style="max-width:1400px; margin:0 auto;">
            <div class="laporan-header">
                <div>
                    <h1 class="laporan-title">Laporan per Kegiatan</h1>
                    <div class="laporan-desc">Analisis keuangan untuk setiap kegiatan OSIS</div>
                </div>
                <button class="btn-tambah" onclick="openModal()">+ Tambah Kegiatan</button>
            </div>
            
            <div style="background:#fff; border-radius:18px; box-shadow:0 2px 12px rgba(37,99,235,0.08); padding:28px 24px 18px 24px; border:1px solid #e5e7eb; margin-bottom:32px; max-width:100%;">
                <div style="overflow-x:auto;">
                    <table class="data-table" style="min-width:1200px; border-collapse:separate; border-spacing:0;">
                <thead>
                    <tr>
                        <th class="col-nama">Nama Kegiatan</th>
                        <th class="col-tanggal">Tanggal</th>
                        <th class="col-status">Status</th>
                        <th class="col-budget">Budget</th>
                        <th class="col-pemasukan">Pemasukan</th>
                        <th class="col-pengeluaran">Pengeluaran</th>
                        <th class="col-keuntungan">Keuntungan</th>
                        <th class="col-aksi">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($kegiatan)): ?>
                    <tr data-id="<?= $row['id'] ?>">
                        <td data-label="Nama Kegiatan"><?= htmlspecialchars($row['nama']) ?></td>
                        <td data-label="Tanggal"><?= htmlspecialchars($row['tanggal']) ?></td>
                        <td data-label="Status"><span class="status-badge <?= strtolower($row['status']) ?>"><?= $row['status'] ?></span></td>
                        <td data-label="Budget">Rp <?= number_format($row['budget'],0,',','.') ?></td>
                        <td data-label="Pemasukan" class="text-green">Rp <?= number_format($row['total_pemasukan'],0,',','.') ?></td>
                        <td data-label="Pengeluaran" class="text-red">Rp <?= number_format($row['total_pengeluaran'],0,',','.') ?></td>
                        <td data-label="Keuntungan" class="<?= $row['keuntungan'] >= 0 ? 'text-green' : 'text-red' ?>">Rp <?= number_format($row['keuntungan'],0,',','.') ?></td>
                        <td data-label="Aksi">
                            <div class="btn-aksi">
                                <button class="btn-edit" onclick="editKegiatan(<?= $row['id'] ?>, '<?= htmlspecialchars($row['nama']) ?>', '<?= $row['tanggal'] ?>', '<?= $row['status'] ?>', <?= $row['budget'] ?>)">Edit</button>
                                <button class="btn-hapus" onclick="hapusKegiatanAjax(<?= $row['id'] ?>)">Hapus</button>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
                </div>
            </div>
        </div>

<!-- Modal Tambah/Edit Kegiatan -->
<div id="kegiatanModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2 class="modal-title" id="modalTitle">Tambah Kegiatan Baru</h2>
            <span class="close" onclick="closeModal()">&times;</span>
        </div>
        <form method="POST" id="kegiatanForm">
            <input type="hidden" name="id" id="kegiatanId">
            <div class="form-group">
                <label class="form-label">Nama Kegiatan *</label>
                <input type="text" name="nama" id="kegiatanNama" class="form-input" required>
            </div>
            <div class="form-group">
                <label class="form-label">Tanggal *</label>
                <input type="date" name="tanggal" id="kegiatanTanggal" class="form-input" required>
            </div>
            <div class="form-group">
                <label class="form-label">Status *</label>
                <select name="status" id="kegiatanStatus" class="form-select" required>
                    <option value="Perencanaan">Perencanaan</option>
                    <option value="Selesai">Selesai</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Budget (Rp) *</label>
                <input type="number" name="budget" id="kegiatanBudget" class="form-input" min="0" required>
            </div>
            <div class="modal-buttons">
                <button type="submit" name="tambah" id="btnTambah" class="btn-primary">Tambah Kegiatan</button>
                <button type="submit" name="update" id="btnUpdate" class="btn-primary" style="display:none;">Update Kegiatan</button>
                <button type="button" class="btn-secondary" onclick="closeModal()">Batal</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal() {
    document.getElementById('kegiatanModal').style.display = 'block';
    document.getElementById('modalTitle').textContent = 'Tambah Kegiatan Baru';
    document.getElementById('btnTambah').style.display = 'block';
    document.getElementById('btnUpdate').style.display = 'none';
    document.getElementById('kegiatanForm').reset();
    document.getElementById('kegiatanId').value = '';
}

function closeModal() {
    document.getElementById('kegiatanModal').style.display = 'none';
}

function editKegiatan(id, nama, tanggal, status, budget) {
    document.getElementById('kegiatanModal').style.display = 'block';
    document.getElementById('modalTitle').textContent = 'Edit Kegiatan';
    document.getElementById('btnTambah').style.display = 'none';
    document.getElementById('btnUpdate').style.display = 'block';
    
    document.getElementById('kegiatanId').value = id;
    document.getElementById('kegiatanNama').value = nama;
    document.getElementById('kegiatanTanggal').value = tanggal;
    document.getElementById('kegiatanStatus').value = status;
    document.getElementById('kegiatanBudget').value = budget;
}

function hapusKegiatanAjax(id) {
    if (confirm('Apakah Anda yakin ingin menghapus kegiatan ini?')) {
        // Buat request AJAX menggunakan fetch
        fetch('laporan.php?hapus=' + id)
            .then(response => {
                if (response.ok) {
                    // Hapus baris dari tabel tanpa reload
                    var row = document.querySelector('tr[data-id="' + id + '"]');
                    if (row) {
                        row.style.opacity = '0.5';
                        setTimeout(() => {
                            row.remove();
                            // Tampilkan notifikasi sukses
                            showNotification('Kegiatan berhasil dihapus!', 'success');
                        }, 300);
                    }
                } else {
                    showNotification('Gagal menghapus kegiatan. Silakan coba lagi.', 'error');
                }
            })
            .catch(error => {
                showNotification('Terjadi kesalahan. Silakan coba lagi.', 'error');
            });
    }
}

function showNotification(message, type) {
    // Buat notifikasi sederhana
    var notification = document.createElement('div');
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 12px 20px;
        border-radius: 8px;
        color: white;
        font-weight: 600;
        z-index: 10000;
        background: ${type === 'success' ? '#16a34a' : '#dc2626'};
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    `;
    notification.textContent = message;
    document.body.appendChild(notification);
    
    // Hapus notifikasi setelah 3 detik
    setTimeout(() => {
        notification.remove();
    }, 3000);
}

function hapusKegiatan(id) {
    if (confirm('Apakah Anda yakin ingin menghapus kegiatan ini?')) {
        window.location.href = 'laporan.php?hapus=' + id;
    }
}

// Tutup modal jika klik di luar modal
window.onclick = function(event) {
    var modal = document.getElementById('kegiatanModal');
    if (event.target == modal) {
        closeModal();
    }
}
</script> 