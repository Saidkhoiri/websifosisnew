<?php
session_start();
if (!isset($_SESSION['user'])) { header('Location: ../login.php'); exit; }
if ($_SESSION['user']['role'] != 'admin') { 
    header('Location: 403.php'); 
    exit; 
}
include '../config/db.php';
// Tambah user
if (isset($_POST['tambah'])) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $nama_lengkap = $_POST['nama_lengkap'];
    $role = $_POST['role'];
    $jabatan = $_POST['jabatan'];
    $kelas = $_POST['kelas'];
    $email = $_POST['email'];
    $no_telp = $_POST['no_telp'];
    $status = $_POST['status'];
    mysqli_query($conn, "INSERT INTO users (username, password, nama_lengkap, role, jabatan, kelas, email, no_telp, status) VALUES ('$username', '$password', '$nama_lengkap', '$role', '$jabatan', '$kelas', '$email', '$no_telp', '$status')");
    header('Location: user.php');
    exit;
}
// Edit user
if (isset($_GET['edit'])) {
    $edit_id = $_GET['edit'];
    $edit_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id=$edit_id"));
}
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $username = $_POST['username'];
    $nama_lengkap = $_POST['nama_lengkap'];
    $role = $_POST['role'];
    $jabatan = $_POST['jabatan'];
    $kelas = $_POST['kelas'];
    $email = $_POST['email'];
    $no_telp = $_POST['no_telp'];
    $status = $_POST['status'];
    
    // Validasi role tidak boleh kosong
    if (empty($role)) {
        // Jika role kosong, ambil role yang ada di database
        $current_user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT role FROM users WHERE id=$id"));
        $role = $current_user['role'];
    }
    
    $setpass = '';
    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $setpass = ", password='$password'";
    }
    
    mysqli_query($conn, "UPDATE users SET username='$username', nama_lengkap='$nama_lengkap', role='$role', jabatan='$jabatan', kelas='$kelas', email='$email', no_telp='$no_telp', status='$status' $setpass WHERE id=$id");
    header('Location: user.php');
    exit;
}
// Aktif/Nonaktif user
if (isset($_GET['toggle'])) {
    $id = $_GET['toggle'];
    $user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT status FROM users WHERE id=$id"));
    $new_status = ($user['status']=='Aktif') ? 'Non-aktif' : 'Aktif';
    mysqli_query($conn, "UPDATE users SET status='$new_status' WHERE id=$id");
    header('Location: user.php');
    exit;
}
// Hapus user
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM users WHERE id=$id");
    header('Location: user.php');
    exit;
}
$users = mysqli_query($conn, "SELECT * FROM users");
// Statistik
$stat_total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users"));
$stat_admin = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role='admin' OR role='bendahara'"));
$stat_user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role='user'"));
$stat_aktif = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE status='Aktif'"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Pengguna - SIFOSIS</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
    .user-stat-row {display:flex;gap:16px;margin-bottom:20px;}
    .user-stat-card {flex:1;background:#fff;border-radius:16px;box-shadow:0 2px 12px rgba(0,0,0,0.06);border:1px solid #e5e7eb;padding:20px 0;text-align:center;}
    .user-stat-title {color:#64748b;font-size:1rem;margin-bottom:6px;}
    .user-stat-value {font-size:1.6rem;font-weight:700;}
    .user-stat-value.blue {color:#2563eb;}
    .user-stat-value.green {color:#22c55e;}
    .user-table {width:100%;border-collapse:separate;border-spacing:0;background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 2px 12px rgba(0,0,0,0.06);border:1px solid #e5e7eb;margin-top:0;}
    .user-table th,.user-table td{padding:12px 10px;text-align:left;font-size:0.98rem;}
    .user-table th{background:#f7faff;color:#18181b;font-weight:600;}
    .user-table tr:not(:last-child){border-bottom:1px solid #f1f5f9;}
    .badge-role{display:inline-block;padding:3px 10px;border-radius:10px;font-size:0.9rem;font-weight:500;}
    .badge-role.admin{background:#18181b;color:#fff;}
    .badge-role.user{background:#f3f4f6;color:#18181b;}
    .badge-status{display:inline-block;padding:3px 10px;border-radius:10px;font-size:0.9rem;font-weight:500;}
    .badge-status.aktif{background:#18181b;color:#fff;}
    .badge-status.nonaktif{background:#f3f4f6;color:#18181b;}
    .user-action-btn{background:#fff;border:1.5px solid #e5e7eb;border-radius:8px;padding:6px 10px;cursor:pointer;font-size:0.9rem;display:inline-flex;align-items:center;gap:4px;margin-right:4px;transition:background 0.15s,border 0.15s;text-decoration:none;color:#2563eb;}
    .user-action-btn:hover{background:#eaf0ff;border:1.5px solid #2563eb;}
    .user-action-btn.danger{background:#ef4444;color:#fff;border:none;}
    .user-action-btn.danger:hover{background:#b91c1c;}
    .user-action-btn i{font-size:0.85rem;}
    .user-add-btn{background:#18181b;color:#fff;border:none;border-radius:12px;padding:12px 28px;font-size:1.1rem;font-weight:600;display:inline-flex;align-items:center;gap:10px;cursor:pointer;transition:background 0.15s;}
    .user-add-btn:hover{background:#2563eb;}
    /* Modal */
    .modal-bg{position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.5);display:none;align-items:center;justify-content:center;z-index:1000;backdrop-filter:blur(4px);animation:fadeIn 0.3s ease-out;}
    .modal-bg.active{display:flex;}
    .modal-box{background:#fff;border-radius:18px;max-width:520px;width:95vw;padding:36px 32px;box-shadow:0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04);position:relative;border:1px solid #e5e7eb;animation:slideIn 0.4s ease-out;}
    
    @keyframes fadeIn {from{opacity:0;} to{opacity:1;}}
    @keyframes slideIn {from{transform:translateY(-30px); opacity:0;} to{transform:translateY(0); opacity:1;}}
    
    .modal-close{position:absolute;top:18px;right:18px;font-size:1.3rem;cursor:pointer;color:#64748b;transition:color 0.2s;}
    .modal-close:hover{color:#18181b;}
    .modal-title{font-size:1.35rem;font-weight:700;margin-bottom:8px;}
    .modal-section{margin-bottom:14px;}
    .modal-label{font-size:1.05rem;color:#64748b;}
    .modal-value{font-size:1.12rem;font-weight:500;color:#18181b;}
    .modal-form-row{display:flex;gap:14px;}
    .modal-form-col{flex:1;display:flex;flex-direction:column;gap:10px;}
    .modal-form-input,.modal-form-select{padding:12px 14px;border-radius:10px;border:1px solid #e5e7eb;font-size:1.05rem;transition:all 0.2s;}
    .modal-form-input:focus,.modal-form-select:focus{border:1px solid #2563eb;outline:none;box-shadow:0 0 0 3px rgba(37,99,235,0.1);}
    .modal-form-btn{width:100%;padding:13px 0;background:#18181b;color:#fff;border:none;border-radius:10px;font-size:1.1rem;font-weight:500;margin-top:18px;cursor:pointer;transition:all 0.2s;}
    .modal-form-btn:hover{background:#2563eb;}
    </style>
    <script>
    function showAddModal(){
        // Reset form agar benar-benar kosong
        document.querySelector('#modal-bg-add form').reset();
        
        // Pastikan semua input kosong
        const inputs = document.querySelectorAll('#modal-bg-add input[type="text"], #modal-bg-add input[type="email"], #modal-bg-add input[type="password"]');
        inputs.forEach(input => {
            input.value = '';
        });
        
        // Reset select ke default
        const selects = document.querySelectorAll('#modal-bg-add select');
        selects.forEach(select => {
            if (select.name === 'role') {
                select.value = 'user';
            } else if (select.name === 'status') {
                select.value = 'Aktif';
            }
        });
        
        document.getElementById('modal-bg-add').style.display = 'flex';
    }
    function closeAddModal(){
        document.getElementById('modal-bg-add').style.display = 'none';
    }
    function showEditModal(){
        document.getElementById('modal-bg-edit').style.display = 'flex';
    }
    function closeEditModal(){
        document.getElementById('modal-bg-edit').style.display = 'none';
    }
    
    // Close modal when clicking on background
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('modal-bg-add').addEventListener('click', function(e) {
            if (e.target === this) {
                closeAddModal();
            }
        });
        document.getElementById('modal-bg-edit').addEventListener('click', function(e) {
            if (e.target === this) {
                closeEditModal();
            }
        });
    });
    </script>
</head>
<body class="dashboard-bg">
<?php include 'sidebar.php'; ?>
<div class="main-content">
    <div class="topbar">
        <div class="topbar-title">Manajemen Pengguna</div>
        <div class="topbar-user">
            <div class="topbar-user-info">
                <div class="topbar-user-name"><?=$_SESSION['user']['nama_lengkap']?></div>
                <div class="topbar-user-role"><?=ucfirst($_SESSION['user']['role'])?></div>
            </div>
            <div class="topbar-avatar">
                <?php
                $nama = $_SESSION['user']['nama_lengkap'];
                $inisial = '';
                $arr = explode(' ', $nama);
                if (count($arr) >= 2) {
                    $inisial = strtoupper(substr($arr[0],0,1).substr($arr[1],0,1));
                } else {
                    $inisial = strtoupper(substr($nama,0,2));
                }
                echo $inisial;
                ?>
            </div>
        </div>
    </div>
    <div class="dashboard-content">
        <div class="user-header-row" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;margin-bottom:16px;gap:16px;">
          <div>
            <h1 class="dashboard-title" style="margin-bottom:2px;">Manajemen Pengguna</h1>
            <div style="color:#64748b;font-size:1.05rem;">Kelola akun pengguna dan hak akses sistem keuangan OSIS</div>
          </div>
          <button class="user-add-btn" onclick="showAddModal()" style="margin:0;float:none;"><i class="fa-solid fa-user-plus"></i> Tambah Pengguna</button>
        </div>
        <div class="user-stat-row">
            <div class="user-stat-card"><div class="user-stat-title">Total Pengguna</div><div class="user-stat-value"><?=$stat_total['total']?></div></div>
            <div class="user-stat-card"><div class="user-stat-title">Admin</div><div class="user-stat-value blue"><?=$stat_admin['total']?></div></div>
            <div class="user-stat-card"><div class="user-stat-title">User</div><div class="user-stat-value green"><?=$stat_user['total']?></div></div>
            <div class="user-stat-card"><div class="user-stat-title">Aktif</div><div class="user-stat-value green"><?=$stat_aktif['total']?></div></div>
        </div>
        <style>
        @media (max-width: 900px) {
          .user-header-row {flex-direction:column;align-items:stretch;gap:10px;}
          .user-add-btn {width:100%;justify-content:center;}
        }
        .user-add-btn {margin-bottom:0;float:none;}
        </style>
        <table class="user-table" style="width:100%;border-collapse:collapse;border:1px solid #e5e7eb;">
            <tr style="background:rgb(236, 255, 234);">
                <th style="border:1px solid #e5e7eb;background:#eaf0ff;color:#18181b;">Nama</th>
                <th style="border:1px solid #e5e7eb;background:#eaf0ff;color:#18181b;">Username</th>
                <th style="border:1px solid #e5e7eb;background:#eaf0ff;color:#18181b;">Role</th>
                <th style="border:1px solid #e5e7eb;background:#eaf0ff;color:#18181b;">Jabatan</th>
                <th style="border:1px solid #e5e7eb;background:#eaf0ff;color:#18181b;">Status</th>
                <th style="border:1px solid #e5e7eb;background:#eaf0ff;color:#18181b;">Login Terakhir</th>
                <th style="border:1px solid #e5e7eb;background:#eaf0ff;color:#18181b;">Aksi</th>
            </tr>
            <?php while($row = mysqli_fetch_assoc($users)): ?>
            <tr>
                <td style="border:1px solid #e5e7eb;">
                    <div style="font-weight:600;font-size:0.95rem;"><?=htmlspecialchars($row['nama_lengkap'])?></div>
                    <div style="color:#64748b;font-size:0.9rem;"><?=htmlspecialchars($row['email'])?></div>
                </td>
                <td style="border:1px solid #e5e7eb;"><?=htmlspecialchars($row['username'])?></td>
                <td style="border:1px solid #e5e7eb;"><span class="badge-role <?=$row['role']=='admin'||$row['role']=='bendahara'?'admin':'user'?>"><i class="fa-regular fa-user"></i> <?=ucfirst($row['role'])?></span></td>
                <td style="border:1px solid #e5e7eb;">
                    <div style="font-size:0.95rem;"><?=htmlspecialchars($row['jabatan'])?></div><div style="color:#64748b;font-size:0.85rem;"><?=htmlspecialchars($row['kelas'])?></div>
                </td>
                <td style="border:1px solid #e5e7eb;"><span class="badge-status <?=strtolower($row['status'])=='aktif'?'aktif':'nonaktif'?>"><?=ucfirst($row['status'])?></span></td>
                <td style="border:1px solid #e5e7eb;">
                    <?php 
                    if (!empty($row['login_terakhir'])) {
                        echo htmlspecialchars($row['login_terakhir']);
                    } else {
                        echo '<span style="color:#64748b;font-style:italic;">Belum pernah login</span>';
                    }
                    ?>
                </td>
                <td style="border:1px solid #e5e7eb;">
                    <button type="button" class="user-action-btn btn-edit" onclick="showEditModal(
                      '<?=$row['id']?>',
                      '<?=htmlspecialchars($row['username'], ENT_QUOTES)?>',
                      '<?=htmlspecialchars($row['nama_lengkap'], ENT_QUOTES)?>',
                      '<?=htmlspecialchars($row['role'], ENT_QUOTES)?>',
                      '<?=htmlspecialchars($row['jabatan'], ENT_QUOTES)?>',
                      '<?=htmlspecialchars($row['kelas'], ENT_QUOTES)?>',
                      '<?=htmlspecialchars($row['email'], ENT_QUOTES)?>',
                      '<?=htmlspecialchars($row['no_telp'], ENT_QUOTES)?>',
                      '<?=htmlspecialchars($row['status'], ENT_QUOTES)?>'
                    )"><i class="fa-regular fa-pen-to-square"></i></button>
                    <a href="?toggle=<?=$row['id']?>" class="user-action-btn btn-edit"><?=strtolower($row['status'])=='aktif'?'<i class=\'fa-solid fa-user-slash\'></i> Nonaktifkan':'<i class=\'fa-solid fa-user-check\'></i> Aktifkan'?></a>
                    <a href="?hapus=<?=$row['id']?>" class="user-action-btn btn-hapus" style="background:#ef4444;color:#fff;border:1px solid #dc2626;" onclick="return confirm('Hapus user?')"><i class="fa-regular fa-trash-can"></i></a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>
<!-- Modal Tambah Pengguna Baru -->
<div class="modal-bg" id="modal-bg-add">
    <div class="modal-box">
        <span class="modal-close" onclick="closeAddModal()">&times;</span>
        <div class="modal-title">Tambah Pengguna Baru</div>
        <div style="color:#64748b;font-size:1.05rem;margin-bottom:18px;">Lengkapi informasi untuk membuat akun pengguna baru</div>
        <form method="POST" autocomplete="off">
            <div class="modal-form-row">
                <div class="modal-form-col">
                    <label>Username *</label>
                    <input type="text" name="username" class="modal-form-input" placeholder="e.g. john.doe" required autocomplete="off">
                </div>
                <div class="modal-form-col">
                    <label>Password *</label>
                    <input type="password" name="password" class="modal-form-input" placeholder="Minimal 8 karakter" minlength="8" required autocomplete="new-password">
                </div>
            </div>
            <div class="modal-form-row">
                <div class="modal-form-col">
                    <label>Nama Lengkap *</label>
                    <input type="text" name="nama_lengkap" class="modal-form-input" placeholder="e.g. John Doe" required autocomplete="off">
                </div>
                <div class="modal-form-col">
                    <label>Role *</label>
                    <select name="role" class="modal-form-select" required>
                        <option value="user">User</option>
                        <option value="bendahara">Bendahara</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
            </div>
            <div class="modal-form-row">
                <div class="modal-form-col">
                    <label>Jabatan</label>
                    <input type="text" name="jabatan" class="modal-form-input" placeholder="e.g. Sekretaris OSIS" autocomplete="off">
                </div>
                <div class="modal-form-col">
                    <label>Kelas</label>
                    <input type="text" name="kelas" class="modal-form-input" placeholder="e.g. XI RPL A atau Guru" autocomplete="off">
                </div>
            </div>
            <div class="modal-form-row">
                <div class="modal-form-col">
                    <label>Email *</label>
                    <input type="email" name="email" class="modal-form-input" placeholder="user@smk.belajar.id" required autocomplete="off">
                </div>
                <div class="modal-form-col">
                    <label>No. Telepon</label>
                    <input type="text" name="no_telp" class="modal-form-input" placeholder="081234567890" autocomplete="off">
                </div>
            </div>
            <div class="modal-form-row">
                <div class="modal-form-col">
                    <label>Status</label>
                    <select name="status" class="modal-form-select">
                        <option value="Aktif">Aktif</option>
                        <option value="Non-aktif">Non-aktif</option>
                    </select>
                </div>
            </div>
            <button type="submit" name="tambah" class="modal-form-btn">Tambah Pengguna</button>
            <button type="button" onclick="closeAddModal()" class="modal-form-btn" style="background:#f3f4f6;color:#18181b;margin-top:8px;">Batal</button>
        </form>
    </div>
</div>
<!-- Modal Edit Pengguna -->
<div class="modal-bg" id="modal-bg-edit">
    <div class="modal-box">
        <span class="modal-close" onclick="closeEditModal()">&times;</span>
        <div class="modal-title">Edit Pengguna</div>
        <div style="color:#64748b;font-size:1.05rem;margin-bottom:18px;">Perbarui informasi pengguna</div>
        <form method="POST">
            <input type="hidden" name="id" id="edit_id">
            <div class="modal-form-row">
                <div class="modal-form-col">
                    <label>Username *</label>
                    <input type="text" name="username" id="edit_username" class="modal-form-input" required readonly style="background:#f3f4f6;">
                </div>
                <div class="modal-form-col">
                    <label>Nama Lengkap *</label>
                    <input type="text" name="nama_lengkap" id="edit_nama_lengkap" class="modal-form-input" required>
                </div>
            </div>
            <div class="modal-form-row">
                <div class="modal-form-col">
                    <label>Role *</label>
                    <select name="role" id="edit_role" class="modal-form-select" required>
                        <option value="user">User</option>
                        <option value="bendahara">Bendahara</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div class="modal-form-col">
                    <label>Jabatan</label>
                    <input type="text" name="jabatan" id="edit_jabatan" class="modal-form-input">
                </div>
            </div>
            <div class="modal-form-row">
                <div class="modal-form-col">
                    <label>Kelas</label>
                    <input type="text" name="kelas" id="edit_kelas" class="modal-form-input">
                </div>
                <div class="modal-form-col">
                    <label>Email *</label>
                    <input type="email" name="email" id="edit_email" class="modal-form-input" required>
                </div>
            </div>
            <div class="modal-form-row">
                <div class="modal-form-col">
                    <label>No. Telepon</label>
                    <input type="text" name="no_telp" id="edit_no_telp" class="modal-form-input">
                </div>
                <div class="modal-form-col">
                    <label>Status</label>
                    <select name="status" id="edit_status" class="modal-form-select">
                        <option value="Aktif">Aktif</option>
                        <option value="Non-aktif">Non-aktif</option>
                    </select>
                </div>
            </div>
            <button type="submit" name="update" class="modal-form-btn">Simpan Perubahan</button>
            <button type="button" onclick="closeEditModal()" class="modal-form-btn" style="background:#f3f4f6;color:#18181b;margin-top:8px;">Batal</button>
        </form>
    </div>
</div>
<script>
function showEditModal(id, username, nama_lengkap, role, jabatan, kelas, email, no_telp, status) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_username').value = username;
    document.getElementById('edit_nama_lengkap').value = nama_lengkap;
    document.getElementById('edit_role').value = role;
    document.getElementById('edit_jabatan').value = jabatan;
    document.getElementById('edit_kelas').value = kelas;
    document.getElementById('edit_email').value = email;
    document.getElementById('edit_no_telp').value = no_telp;
    document.getElementById('edit_status').value = status;
    document.getElementById('modal-bg-edit').style.display = 'flex';
}
function closeEditModal() {
    document.getElementById('modal-bg-edit').style.display = 'none';
}
</script>
<?php include '../footer.php'; ?>
</body>
</html> 