<?php
include 'koneksi.php';
session_start();

// Cek Login
if (!isset($_SESSION['id_admin'])) {
    header("Location: login.php");
    exit();
}

// 1. LOGIKA TAMBAH BARANG
if (isset($_POST['tambah_barang'])) {
    $nama   = mysqli_real_escape_string($conn, $_POST['nama_barang']);
    $satuan = mysqli_real_escape_string($conn, $_POST['satuan']);
    $stok   = intval($_POST['stok']);

    if ($nama != "" && $satuan != "" && $stok >= 0) {
        $simpan = mysqli_query($conn, "INSERT INTO barang (nama_barang, satuan, stok) VALUES ('$nama', '$satuan', '$stok')");
        if ($simpan) {
            $id_terakhir = mysqli_insert_id($conn);
            $kode_baru = "SB" . str_pad($id_terakhir, 3, "0", STR_PAD_LEFT);
            mysqli_query($conn, "UPDATE barang SET kode_barang='$kode_baru' WHERE id_barang='$id_terakhir'");
            echo "<script>alert('Barang Berhasil Ditambahkan!'); window.location='data_barang.php';</script>";
        }
    } else {
        echo "<script>alert('Data tidak valid!');</script>";
    }
}

// 2. LOGIKA EDIT BARANG (Sekarang Mendukung Update Stok)
if (isset($_POST['edit_barang'])) {
    $id     = intval($_POST['id_barang']);
    $nama   = mysqli_real_escape_string($conn, $_POST['nama_barang']);
    $satuan = mysqli_real_escape_string($conn, $_POST['satuan']);
    $stok   = intval($_POST['stok']);

    $update = mysqli_query($conn, "UPDATE barang SET nama_barang='$nama', satuan='$satuan', stok='$stok' WHERE id_barang='$id'");
    if ($update) {
        echo "<script>alert('Data Berhasil Diperbarui!'); window.location='data_barang.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data!');</script>";
    }
}

// 3. LOGIKA HAPUS BARANG
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    if ($id > 0) {
        mysqli_begin_transaction($conn);
        try {
            mysqli_query($conn, "DELETE FROM barang_masuk WHERE id_barang='$id'");
            mysqli_query($conn, "DELETE FROM barang_keluar WHERE id_barang='$id'");
            mysqli_query($conn, "DELETE FROM barang WHERE id_barang='$id'");
            mysqli_commit($conn);
            echo "<script>alert('Data berhasil dihapus'); window.location='data_barang.php';</script>";
        } catch (Exception $e) {
            mysqli_rollback($conn);
            echo "<script>alert('Gagal menghapus data');</script>";
        }
    }
}

// 4. AMBIL DATA BARANG
$tampil = mysqli_query($conn, "SELECT * FROM barang ORDER BY id_barang DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Barang - INV-SADIVA</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

    <div class="sidebar">
        <h2>INVENTORY-GUDANG</h2>
        <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
        <a href="data_barang.php" class="active"><i class="fas fa-box"></i> Data Barang</a>
        <a href="barang_masuk.php"><i class="fas fa-download"></i> Barang Masuk</a>
        <a href="barang_keluar.php"><i class="fas fa-upload"></i> Barang Keluar</a>
        <a href="logout.php" class="logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

<div class="main">
    <div class="header-content">
        <h1>Manajemen Data Barang</h1>
        <p>Kelola daftar barang dan pantau ketersediaan stok gudang.</p>
    </div>

    <div class="card">
        <h3 id="form-title"><i class="fas fa-plus-circle"></i> Tambah Master Barang</h3>
        <form method="POST" class="grid-form" id="formBarang">
            <input type="hidden" name="id_barang" id="id_barang">
            
            <div class="input-group-form">
                <label>Nama Barang</label>
                <input type="text" name="nama_barang" id="nama_barang" required>
            </div>
            <div class="input-group-form">
                <label>Satuan</label>
                <input type="text" name="satuan" id="satuan" required>
            </div>
            <div class="input-group-form" id="stok-group">
                <label id="label-stok">Stok Awal</label>
                <input type="number" name="stok" id="stok" value="0" min="0" required>
            </div>
            <div class="form-actions">
                <button type="submit" name="tambah_barang" id="btn-submit" class="btn-submit">SIMPAN DATA</button>
                <button type="button" onclick="resetForm()" id="btn-cancel" class="btn-hapus" style="display:none; border:none; cursor:pointer;">BATAL</button>
            </div>
        </form>
    </div>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>KODE</th>
                    <th>NAMA BARANG</th>
                    <th>SATUAN</th>
                    <th>JUMLAH STOK</th>
                    <th style="text-align:center;">AKSI</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($tampil)) : ?>
                <tr>
                    <td><strong><?php echo $row['kode_barang']; ?></strong></td>
                    <td><?php echo $row['nama_barang']; ?></td>
                    <td><?php echo $row['satuan']; ?></td>
                    <td>
                        <?php $status_class = ($row['stok'] < 10) ? 'stok-low' : 'stok-ok'; ?>
                        <span class="badge-stok <?php echo $status_class; ?>">
                            <?php echo $row['stok']; ?>
                        </span>
                    </td>
                    <td style="text-align:center;">
                        <button onclick="fillEditForm('<?php echo $row['id_barang']; ?>', '<?php echo $row['nama_barang']; ?>', '<?php echo $row['satuan']; ?>', '<?php echo $row['stok']; ?>')" class="btn-submit" style="padding: 5px 10px; background: #ffc107; color: #000; border:none; border-radius:4px; cursor:pointer; margin-right:5px;">
                            <i class="fas fa-edit"></i>
                        </button>
                        
                        <a href="data_barang.php?hapus=<?php echo $row['id_barang']; ?>" 
                           onclick="return confirm('Yakin ingin menghapus barang ini? Semua riwayat transaksi juga akan terhapus.')" 
                           class="btn-hapus"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function fillEditForm(id, nama, satuan, stok) {
    document.getElementById('form-title').innerHTML = '<i class="fas fa-edit"></i> Edit Barang';
    document.getElementById('id_barang').value = id;
    document.getElementById('nama_barang').value = nama;
    document.getElementById('satuan').value = satuan;
    document.getElementById('stok').value = stok;
    
    // Ubah label stok saat edit
    document.getElementById('label-stok').innerText = 'Update Stok';
    
    const submitBtn = document.getElementById('btn-submit');
    submitBtn.name = 'edit_barang';
    submitBtn.innerHTML = 'UPDATE DATA';
    submitBtn.style.background = '#ffc107';
    submitBtn.style.color = '#000';
    
    document.getElementById('btn-cancel').style.display = 'inline-block';
}

function resetForm() {
    document.getElementById('form-title').innerHTML = '<i class="fas fa-plus-circle"></i> Tambah Master Barang';
    document.getElementById('formBarang').reset();
    document.getElementById('id_barang').value = '';
    
    // Kembalikan label stok
    document.getElementById('label-stok').innerText = 'Stok Awal';
    
    const submitBtn = document.getElementById('btn-submit');
    submitBtn.name = 'tambah_barang';
    submitBtn.innerHTML = 'SIMPAN DATA';
    submitBtn.style.background = ''; 
    submitBtn.style.color = '';
    
    document.getElementById('btn-cancel').style.display = 'none';
}
</script>

</body>
</html>