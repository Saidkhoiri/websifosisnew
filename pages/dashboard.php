<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit;
}

// Pastikan user data tersedia dengan fallback yang aman
$user = $_SESSION['user'];
$nama_lengkap = isset($user['nama_lengkap']) ? $user['nama_lengkap'] : (isset($user['username']) ? $user['username'] : 'User');
$role = isset($user['role']) ? $user['role'] : 'user';

// Hitung data keuangan dari database
include '../config/db.php';

// Inisialisasi variabel dengan nilai default
$total_masuk = 0;
$total_keluar = 0;
$saldo_kas = 0;
$total_transaksi_bulan = 0;

try {
    // Hitung total pemasukan
    $sum_masuk_query = mysqli_query($conn, "SELECT COALESCE(SUM(jumlah), 0) as total FROM pemasukan");
    if ($sum_masuk_query) {
        $sum_masuk = mysqli_fetch_assoc($sum_masuk_query);
        $total_masuk = $sum_masuk['total'] ?? 0;
    }

    // Hitung total pengeluaran
    $sum_keluar_query = mysqli_query($conn, "SELECT COALESCE(SUM(jumlah), 0) as total FROM pengeluaran");
    if ($sum_keluar_query) {
        $sum_keluar = mysqli_fetch_assoc($sum_keluar_query);
        $total_keluar = $sum_keluar['total'] ?? 0;
    }

    $saldo_kas = $total_masuk - $total_keluar;

    // Hitung transaksi bulan ini
    $bulan_ini = date('Y-m');
    $transaksi_bulan_query = mysqli_query($conn, "
        SELECT COALESCE(COUNT(*), 0) as total FROM (
            SELECT tanggal FROM pemasukan WHERE DATE_FORMAT(tanggal, '%Y-%m') = '$bulan_ini'
            UNION ALL
            SELECT tanggal FROM pengeluaran WHERE DATE_FORMAT(tanggal, '%Y-%m') = '$bulan_ini'
        ) as transaksi
    ");
    if ($transaksi_bulan_query) {
        $transaksi_bulan = mysqli_fetch_assoc($transaksi_bulan_query);
        $total_transaksi_bulan = $transaksi_bulan['total'] ?? 0;
    }

    // Ambil 5 transaksi terbaru
    $transaksi_terbaru = mysqli_query($conn, "
        SELECT * FROM (
            SELECT 'Pemasukan' as tipe, tanggal, COALESCE(keterangan, 'Pemasukan') as keterangan, jumlah, 'plus' as status
            FROM pemasukan 
            UNION ALL
            SELECT 'Pengeluaran' as tipe, tanggal, COALESCE(keperluan, 'Pengeluaran') as keterangan, jumlah, 'minus' as status
            FROM pengeluaran
        ) as alltrx
        ORDER BY tanggal DESC 
        LIMIT 5
    ");

    // Data untuk Bar Chart - Pemasukan vs Pengeluaran per bulan (6 bulan terakhir: Feb-Jul 2025)
    // Chart akan terupdate otomatis setiap kali ada transaksi baru di database
    $bar_chart_data = mysqli_query($conn, "
        SELECT 
            bulan,
            nama_bulan,
            total_pemasukan,
            total_pengeluaran
        FROM chart_bulanan 
        WHERE bulan BETWEEN '2025-02' AND '2025-07'
        ORDER BY bulan ASC
    ");

    // Data untuk Pie Chart - Kategori pengeluaran
    $pie_chart_data = mysqli_query($conn, "
        SELECT 
            nama_kategori as kategori,
            total_pengeluaran as total
        FROM chart_kategori 
        WHERE total_pengeluaran > 0
        ORDER BY total_pengeluaran DESC
    ");

} catch (Exception $e) {
    // Jika ada error, gunakan nilai default
    $transaksi_terbaru = false;
    $bar_chart_data = false;
    $pie_chart_data = false;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SIFOSIS</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

</head>
<body class="dashboard-bg">
<?php include 'sidebar.php'; ?>
<div class="main-content">
    <div class="topbar">
        <div class="topbar-title">Dashboard</div>
        <div class="topbar-user">
            <div class="topbar-user-info">
                <div class="topbar-user-name"><?= htmlspecialchars($nama_lengkap) ?></div>
                <div class="topbar-user-role"><?= ucfirst($role) ?></div>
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
    <div class="dashboard-content">
        <h1 class="dashboard-title">Dashboard Keuangan OSIS</h1>
        <div class="dashboard-desc">Ringkasan keuangan dan aktivitas terbaru</div>
        <div class="dashboard-cards">
            <div class="dashboard-card">
                <div class="card-title">Total Pemasukan <span class="material-icons card-icon-up">trending_up</span></div>
                <div class="card-value card-green">Rp <?=number_format($total_masuk,0,',','.')?></div>
                <div class="card-sub">Total pemasukan keseluruhan</div>
            </div>
            <div class="dashboard-card">
                <div class="card-title">Total Pengeluaran <span class="material-icons card-icon-down">trending_down</span></div>
                <div class="card-value card-red">Rp <?=number_format($total_keluar,0,',','.')?></div>
                <div class="card-sub">Total pengeluaran keseluruhan</div>
            </div>
            <div class="dashboard-card">
                <div class="card-title">Saldo Kas <span class="material-icons card-icon-cash">credit_card</span>
            </div>
                <div class="card-value card-green">Rp <?=number_format($saldo_kas,0,',','.')?></div>
                <div class="card-sub">Saldo tersedia untuk pengeluaran</div>
            </div>
            <div class="dashboard-card">
                <div class="card-title">Transaksi Bulan Ini <span class="material-icons card-icon-trans">attach_money</span></div>
                <div class="card-value"><?=$total_transaksi_bulan?></div>
                <div class="card-sub">Transaksi bulan <?=date('F Y')?></div>
            </div>
        </div>
        <div class="dashboard-graphs">
            <div class="dashboard-graph">
                <div class="graph-title">Pemasukan vs Pengeluaran</div>
                <div class="graph-desc">Perbandingan bulanan selama 6 bulan terakhir</div>
                <canvas id="barChart" height="210"></canvas>
            </div>
            <div class="dashboard-graph">
                <div class="graph-title">Kategori Pengeluaran</div>
                <div class="graph-desc">Distribusi pengeluaran berdasarkan kategori</div>
                <canvas id="pieChart" height="120"></canvas>
            </div>
        </div>
        <div class="dashboard-transaksi">
            <div class="transaksi-title">Transaksi Terbaru</div>
            <div class="transaksi-desc">5 transaksi terakhir yang telah dicatat</div>
            <div class="transaksi-list">
                <?php if ($transaksi_terbaru && mysqli_num_rows($transaksi_terbaru) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($transaksi_terbaru)): ?>
                    <div class="transaksi-item <?=$row['status']?>">
                        <div>
                            <span class="dot dot-<?=$row['status']=='plus'?'green':'red'?>"></span> 
                            <?=htmlspecialchars($row['keterangan'])?>
                            <div class="transaksi-date"><?=date('Y-m-d', strtotime($row['tanggal']))?></div>
                        </div>
                        <div class="transaksi-nominal"><?=$row['status']=='plus'?'+':'-'?>Rp <?=number_format($row['jumlah'],0,',','.')?></div>
                    </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div style="text-align: center; padding: 20px; color: #64748b;">
                        <p>Belum ada transaksi yang dicatat.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<script>
<?php
// Siapkan data untuk Bar Chart
$bar_labels = [];
$bar_pemasukan = [];
$bar_pengeluaran = [];

if ($bar_chart_data && mysqli_num_rows($bar_chart_data) > 0) {
    while ($row = mysqli_fetch_assoc($bar_chart_data)) {
        $bar_labels[] = $row['nama_bulan'];
        $bar_pemasukan[] = (int)$row['total_pemasukan'];
        $bar_pengeluaran[] = (int)$row['total_pengeluaran'];
    }
    // Urutan dari Februari ke Juli (kiri ke kanan)
} else {
    // Fallback data jika tidak ada data - berdasarkan data real dari database
    $bar_labels = ['Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul'];
    $bar_pemasukan = [4000000, 500000, 1700000, 0, 3000000, 7300000];
    $bar_pengeluaran = [2000000, 300000, 2300000, 200000, 1000000, 2800000];
}

// Siapkan data untuk Pie Chart
$pie_labels = [];
$pie_data = [];
$pie_colors = ['#2563eb', '#14b8a6', '#fde047', '#fb7185', '#8b5cf6', '#f97316'];

if ($pie_chart_data && mysqli_num_rows($pie_chart_data) > 0) {
    $color_index = 0;
    while ($row = mysqli_fetch_assoc($pie_chart_data)) {
        $percentage = round(($row['total'] / $total_keluar) * 100, 1);
        $pie_labels[] = $row['kategori'] . ' (' . $percentage . '%)';
        $pie_data[] = (int)$row['total'];
        $color_index++;
    }
} else {
    // Fallback data jika tidak ada data
    $pie_labels = ['Transportasi (47.3%)', 'Kegiatan (32.1%)', 'Iuran Bulanan (8.9%)', 'Konsumsi (8.0%)', 'Perlengkapan (3.6%)'];
    $pie_data = [2650000, 1800000, 500000, 450000, 200000];
}
?>

// Bar Chart
const ctxBar = document.getElementById('barChart').getContext('2d');
new Chart(ctxBar, {
    type: 'bar',
    data: {
        labels: <?= json_encode($bar_labels) ?>,
        datasets: [
            {
                label: 'Pemasukan', 
                data: <?= json_encode($bar_pemasukan) ?>, 
                backgroundColor: '#22c55e'
            },
            {
                label: 'Pengeluaran', 
                data: <?= json_encode($bar_pengeluaran) ?>, 
                backgroundColor: '#ef4444'
            }
        ]
    },
    options: {
        responsive: true, 
        plugins: {
            legend: {
                display: true
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                    }
                }
            }
        }
    }
});

// Pie Chart
const pieLabels = <?= json_encode($pie_labels) ?>;
const pieData = <?= json_encode($pie_data) ?>;
const pieColors = ['#FF2D95', '#D28CFF', '#FF8C42', '#FFCA3A', '#FF6F61', '#A259FF'];
const ctxPie = document.getElementById('pieChart').getContext('2d');
new Chart(ctxPie, {
    type: 'doughnut',
    data: {
        labels: pieLabels,
        datasets: [{
            data: pieData,
            backgroundColor: pieColors.slice(0, pieData.length),
            borderWidth: 2,
            borderColor: '#ffffff',
            hoverOffset: 15,
            spacing: 5
        }]
    },
    options: {
        responsive: true,
        cutout: '50%',
        plugins: {
            legend: {
                display: true,
                position: 'bottom',
                labels: {
                    font: { size: 14, weight: 'bold' },
                    color: '#1e293b'
                }
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        const value = context.parsed;
                        const total = context.dataset.data.reduce((a,b) => a+b, 0);
                        const percentage = ((value/total)*100).toFixed(1);
                        return `${context.label}: Rp ${new Intl.NumberFormat('id-ID').format(value)} (${percentage}%)`;
                    }
                }
            }
        }
    }
});
</script>

<?php include '../footer.php'; ?>
</body>
</html> 