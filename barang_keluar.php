<?php
include 'koneksi.php';
session_start();

// Cek Login
if (!isset($_SESSION['id_admin'])) { 
    header("Location: login.php"); 
    exit();
}

// PROSES SIMPAN BARANG KELUAR
if (isset($_POST['simpan_keluar'])) {
    $id_barang = intval($_POST['id_barang']);
    $jumlah = intval($_POST['jumlah_keluar']);
    $tanggal = $_POST['tanggal_keluar'];
    $id_admin = $_SESSION['id_admin'];

    $cek = mysqli_query($conn, "SELECT stok FROM barang WHERE id_barang='$id_barang'");
    $data = mysqli_fetch_assoc($cek);
    $stok_sekarang = $data['stok'];

    // Validasi Stok (Sesuai Decision Box di Flowchart)
    if ($stok_sekarang < $jumlah) {
        echo "<script>alert('Stok Tidak Cukup'); window.location='barang_keluar.php';</script>";
    } else {
        // 1. Simpan Transaksi Barang Keluar
        $query_ins = "INSERT INTO barang_keluar (id_barang, id_admin, tanggal_keluar, jumlah_keluar) VALUES ('$id_barang', '$id_admin', '$tanggal', '$jumlah')";
        
        if(mysqli_query($conn, $query_ins)) {
            // 2. Hitung Stok Baru (Logika Flowchart: Hitung Stok)
            $stok_baru = $stok_sekarang - $jumlah;
            
            // 3. Update Stok (Logika Flowchart: Update Stok)
            mysqli_query($conn, "UPDATE barang SET stok='$stok_baru' WHERE id_barang='$id_barang'");
            
            echo "<script>alert('Barang keluar berhasil!'); window.location='barang_keluar.php';</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Barang Keluar - INV-SADIVA</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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
        <div class="header-content">
            <h1>Barang Keluar</h1>
            <p>Catat pengeluaran stok barang. Sistem akan memvalidasi sisa stok.</p>
        </div>

        <div class="card card-out">
            <h3><i class="fas fa-minus-circle"></i> Input Transaksi Keluar</h3>
            <form method="POST" class="grid-form" id="formKeluar">
                <div class="input-group-form">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal_keluar" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
                <div class="input-group-form">
                    <label>Pilih Barang</label>
                    <select name="id_barang" required>
                        <option value="">-- Pilih Barang --</option>
                        <?php
                        $b = mysqli_query($conn, "SELECT * FROM barang WHERE stok > 0 ORDER BY nama_barang ASC");
                        while($row = mysqli_fetch_array($b)){
                            echo "<option value='".$row['id_barang']."'>".$row['nama_barang']." (Tersedia: ".$row['stok'].")</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="input-group-form">
                    <label>Jumlah Keluar</label>
                    <input type="number" name="jumlah_keluar" placeholder="0" min="1" required>
                </div>
                <button type="submit" name="simpan_keluar" class="btn-submit btn-out">KELUARKAN BARANG</button>
            </form>
        </div>

        <div class="card">
            <h3 style="color: #333; margin-bottom: 20px;"><i class="fas fa-history"></i> Riwayat Keluar Terbaru</h3>
            <table>
                <thead>
                    <tr>
                        <th>NO</th>
                        <th>TANGGAL</th>
                        <th>NAMA BARANG</th>
                        <th>JUMLAH KELUAR</th>
                        <th>ADMIN</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $res = mysqli_query($conn, "SELECT bk.*, b.nama_barang, a.nama_admin 
                                                FROM barang_keluar bk 
                                                JOIN barang b ON bk.id_barang = b.id_barang 
                                                JOIN admin a ON bk.id_admin = a.id_admin 
                                                ORDER BY bk.id_keluar DESC");
                    while($d = mysqli_fetch_array($res)){
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td class="badge-date"><?php echo date('d M Y', strtotime($d['tanggal_keluar'])); ?></td>
                        <td><strong><?php echo $d['nama_barang']; ?></strong></td>
                        <td><span class="badge-qty-out">- <?php echo $d['jumlah_keluar']; ?></span></td>
                        <td><?php echo $d['nama_admin']; ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>