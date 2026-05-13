<?php
include 'koneksi.php';
session_start();

// Cek Login
if (!isset($_SESSION['id_admin'])) { 
    header("Location: login.php"); 
    exit();
}

// PROSES SIMPAN BARANG MASUK
if (isset($_POST['simpan_masuk'])) {
    $id_barang = $_POST['id_barang'];
    $jumlah = $_POST['jumlah_masuk'];
    $tanggal = $_POST['tanggal_masuk'];
    $id_admin = $_SESSION['id_admin'];

    // 1. Masukkan ke tabel barang_masuk
    $query = "INSERT INTO barang_masuk (id_barang, id_admin, tanggal_masuk, jumlah_masuk) 
              VALUES ('$id_barang', '$id_admin', '$tanggal', '$jumlah')";
    
    if (mysqli_query($conn, $query)) {
        // 2. UPDATE STOK DI TABEL BARANG
        mysqli_query($conn, "UPDATE barang SET stok = stok + $jumlah WHERE id_barang = '$id_barang'");
        echo "<script>alert('Barang Masuk Berhasil Ditambahkan!'); window.location='barang_masuk.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Barang Masuk - INV-SADIVA</title>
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
            <h1>Barang Masuk</h1>
            <p>Catat setiap barang yang masuk ke gudang untuk menambah stok.</p>
        </div>

        <div class="card">
            <h3><i class="fas fa-plus-circle"></i> Input Transaksi Masuk</h3>
            <form method="POST" class="grid-form" id="formMasuk">
                <div class="input-group-form">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal_masuk" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
                <div class="input-group-form">
                    <label>Pilih Barang</label>
                    <select name="id_barang" required>
                        <option value="">-- Pilih Barang --</option>
                        <?php
                        $b = mysqli_query($conn, "SELECT * FROM barang ORDER BY nama_barang ASC");
                        while($row = mysqli_fetch_array($b)){
                            echo "<option value='".$row['id_barang']."'>".$row['nama_barang']." (Stok: ".$row['stok'].")</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="input-group-form">
                    <label>Jumlah</label>
                    <input type="number" name="jumlah_masuk" placeholder="0" min="1" required>
                </div>
                <button type="submit" name="simpan_masuk" class="btn-submit">SIMPAN TRANSAKSI</button>
            </form>
        </div>

        <div class="card">
            <h3 style="color: #333; margin-bottom: 20px;"><i class="fas fa-history"></i> Riwayat Masuk Terbaru</h3>
            <table>
                <thead>
        <tr>
            <th>NO</th>
            <th>TANGGAL</th>
            <th>NAMA BARANG</th>
            <th>JUMLAH MASUK</th>
            <th>SATUAN</th> <th>ADMIN</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 1;
        // Query disesuaikan untuk mengambil kolom satuan dari tabel barang
        $res = mysqli_query($conn, "SELECT bm.*, b.nama_barang, b.satuan, a.nama_admin 
                                    FROM barang_masuk bm 
                                    JOIN barang b ON bm.id_barang = b.id_barang 
                                    JOIN admin a ON bm.id_admin = a.id_admin 
                                    ORDER BY bm.id_masuk DESC");
        while($d = mysqli_fetch_array($res)){
        ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td class="badge-date"><?php echo date('d M Y', strtotime($d['tanggal_masuk'])); ?></td>
            <td><strong><?php echo $d['nama_barang']; ?></strong></td>
            <td><span class="badge-qty">+ <?php echo $d['jumlah_masuk']; ?></span></td>
            <td><?php echo $d['satuan']; ?></td> <td><i class="fas fa-user-circle" style="color: #ccc;"></i> <?php echo $d['nama_admin']; ?></td>
        </tr>
        <?php } ?>
    </tbody>
            </table>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>