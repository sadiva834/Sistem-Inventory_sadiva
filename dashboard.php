<?php
include 'koneksi.php';
session_start();

if (!isset($_SESSION['id_admin'])) {
    header("Location: login.php");
    exit();
}

$nama_admin = $_SESSION['nama_admin'];

// QUERY STATISTIK
$q_jenis = mysqli_query($conn, "SELECT COUNT(*) as total FROM barang");
$res_jenis = mysqli_fetch_assoc($q_jenis);

$q_stok = mysqli_query($conn, "SELECT SUM(stok) as total_stok FROM barang");
$res_stok = mysqli_fetch_assoc($q_stok);

$tgl_sekarang = date('Y-m-d');
$q_masuk = mysqli_query($conn, "SELECT COUNT(*) as jml FROM barang_masuk WHERE tanggal_masuk = '$tgl_sekarang'");
$res_masuk = mysqli_fetch_assoc($q_masuk);

$q_keluar = mysqli_query($conn, "SELECT COUNT(*) as jml FROM barang_keluar WHERE tanggal_keluar = '$tgl_sekarang'");
$res_keluar = mysqli_fetch_assoc($q_keluar);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - INVENTORY-SADIVA</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
</head>
<body>

    <div class="sidebar">
         <h2>INVENTORY-GUDANG</h2>
        <a href="dashboard.php" class="active"><i class="fas fa-home"></i> Dashboard</a>
        <a href="data_barang.php"><i class="fas fa-box"></i> Data Barang</a>
        <a href="barang_masuk.php"><i class="fas fa-download"></i> Barang Masuk</a>
        <a href="barang_keluar.php"><i class="fas fa-upload"></i> Barang Keluar</a>
        <a href="logout.php" class="logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
        <div class="dropdown">
    
    <div class="dropdown-menu">
        <a href="#">Laporan</a>
        <a href="#">Pengaturan</a>
    </div>
</div>
    </div>
    


    <div class="main">
        <div class="header">
            <h1>Sistem Informasi Inventori</h1>
            <p>Halo, <strong><?php echo $nama_admin; ?></strong>. Berikut ringkasan stok hari ini.</p>
        </div>

        <div class="welcome-card">
            <h2>Selamat Datang Kembali!</h2>
            <p>Kelola persediaan barang gudang dengan lebih mudah. Pantau arus barang masuk dan keluar dalam satu dasbor.</p>
            <i class="fas fa-warehouse bg-icon"></i>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-info">
                    <h3>Total Jenis Barang</h3>
                    <p><?php echo $res_jenis['total'] ?? 0; ?> Item</p>
                </div>
                <div class="stat-icon"><i class="fas fa-cubes"></i></div>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <h3>Total Stok Barang</h3>
                    <p><?php echo number_format($res_stok['total_stok'] ?? 0); ?></p>
                </div>
                <div class="stat-icon"><i class="fas fa-boxes-stacked"></i></div>
            </div>

            <div class="stat-card blue-border">
                <div class="stat-info">
                    <h3>Masuk Hari Ini</h3>
                    <p><?php echo $res_masuk['jml'] ?? 0; ?> Transaksi</p>
                </div>
                <div class="stat-icon icon-blue"><i class="fas fa-arrow-down"></i></div>
            </div>

            <div class="stat-card orange-border">
                <div class="stat-info">
                    <h3>Keluar Hari Ini</h3>
                    <p><?php echo $res_keluar['jml'] ?? 0; ?> Transaksi</p>
                </div>
                <div class="stat-icon icon-orange"><i class="fas fa-arrow-up"></i></div>
            </div>
        </div>
    </div>
    <div id="modal" class="modal">
    <div class="modal-content">
        <p id="modal-text"></p>
        <button onclick="closeModal()">OK</button>
    </div>
    <div class="dashboard-wrapper">

    <div class="mobile-nav" style="display: none;">
        <button class="mobile-toggle-btn" onclick="toggleMenu()" style="background:none; border:none; color:white; font-size:24px;">
            <i class="fas fa-bars"></i>
        </button>
        <span style="font-weight: bold;">INV-SADIVA</span>
        <div style="width: 24px;"></div> </div>

    <div class="sidebar">
        </div>

    <div class="main">
        </div>

</div> <style>
@media (max-width: 992px) {
    .mobile-nav { display: flex !important; }
}
</style>
</div>

    <script src="script.js"></script>
</body>
</html>