<?php
function updateChartBulanan($conn) {
    // Update data chart dengan data real dari transaksi
    $update_chart = "UPDATE chart_bulanan cb 
    SET 
        total_pemasukan = COALESCE((
            SELECT SUM(jumlah) 
            FROM pemasukan 
            WHERE DATE_FORMAT(tanggal, '%Y-%m') = cb.bulan
        ), 0),
        total_pengeluaran = COALESCE((
            SELECT SUM(jumlah) 
            FROM pengeluaran 
            WHERE DATE_FORMAT(tanggal, '%Y-%m') = cb.bulan
        ), 0)";
    
    return mysqli_query($conn, $update_chart);
}

function updateChartKategori($conn) {
    // Tambah kategori baru ke chart_kategori jika belum ada
    $add_new_kategori = "INSERT IGNORE INTO chart_kategori (nama_kategori) 
    SELECT nama_kategori FROM kategori WHERE tipe='pengeluaran'";
    mysqli_query($conn, $add_new_kategori);
    
    // Update data pie chart kategori pengeluaran
    $update_kategori = "UPDATE chart_kategori ck 
    SET 
        total_pengeluaran = COALESCE((
            SELECT SUM(jumlah) 
            FROM pengeluaran p
            JOIN kategori k ON p.kategori_id = k.id
            WHERE k.nama_kategori = ck.nama_kategori
        ), 0)";
    
    return mysqli_query($conn, $update_kategori);
}

// Fungsi untuk memastikan nama bulan dalam bahasa Indonesia
function ensureIndonesianMonths($conn) {
    $update_bulan = "UPDATE chart_bulanan SET nama_bulan = CASE 
        WHEN bulan = '2025-02' THEN 'Februari'
        WHEN bulan = '2025-03' THEN 'Maret'
        WHEN bulan = '2025-04' THEN 'April'
        WHEN bulan = '2025-05' THEN 'Mei'
        WHEN bulan = '2025-06' THEN 'Juni'
        WHEN bulan = '2025-07' THEN 'Juli'
        END";
    
    return mysqli_query($conn, $update_bulan);
}

// Fungsi untuk dipanggil setelah insert/update/delete transaksi
function refreshAllCharts($conn) {
    updateChartBulanan($conn);
    updateChartKategori($conn);
    ensureIndonesianMonths($conn);
    return true;
}
?> 