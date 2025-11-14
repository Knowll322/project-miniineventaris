<?php
include 'config.php';
include 'auth.php';

requireLogin();
requireAdmin(); // Hanya admin yang bisa edit

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

 $id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode = $_POST['kode_barang'];
    $nama = $_POST['nama_barang'];
    $jumlah = $_POST['jumlah'];
    $kondisi = $_POST['kondisi'];
    $keterangan = $_POST['keterangan'];
    
    // Cek apakah kode barang sudah ada (kecuali barang ini sendiri)
    $sql = "SELECT id FROM barang WHERE kode_barang = ? AND id != ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $kode, $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $error = "Kode barang sudah digunakan!";
    } else {
        $sql = "UPDATE barang SET 
                kode_barang=?, 
                nama_barang=?, 
                jumlah=?, 
                kondisi=?, 
                keterangan=? 
                WHERE id=?";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssissi", $kode, $nama, $jumlah, $kondisi, $keterangan, $id);
        
        if ($stmt->execute()) {
            header("Location: index.php");
            exit();
        } else {
            $error = "Error: " . $stmt->error;
        }
    }
}

 $sql = "SELECT * FROM barang WHERE id=?";
 $stmt = $conn->prepare($sql);
 $stmt->bind_param("i", $id);
 $stmt->execute();
 $result = $stmt->get_result();
 $row = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Barang - Inventaris Sekolah</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container header-content">
            <div class="logo">📚 Inventaris Sekolah</div>
            <div class="user-info">
                <span>
                    Halo, <strong><?= $_SESSION['nama_lengkap'] ?></strong> 
                    <span class="badge badge-<?= $_SESSION['user_role'] ?>"><?= $_SESSION['user_role'] ?></span>
                </span>
                <a href="index.php" class="btn">← Kembali</a>
                <a href="logout.php" class="btn btn-danger">Logout</a>
            </div>
        </div>
    </header>

    <div class="container">
        <div class="card">
            <h2>Edit Barang</h2>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>
            
            <form action="edit.php?id=<?= $id ?>" method="POST">
                <div class="form-group">
                    <label for="kode_barang">Kode Barang</label>
                    <input type="text" id="kode_barang" name="kode_barang" value="<?= htmlspecialchars($row['kode_barang']) ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="nama_barang">Nama Barang</label>
                    <input type="text" id="nama_barang" name="nama_barang" value="<?= htmlspecialchars($row['nama_barang']) ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="jumlah">Jumlah</label>
                    <input type="number" id="jumlah" name="jumlah" min="1" value="<?= $row['jumlah'] ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="kondisi">Kondisi</label>
                    <select id="kondisi" name="kondisi" required>
                        <option value="">Pilih Kondisi</option>
                        <option value="Baik" <?= $row['kondisi'] == 'Baik' ? 'selected' : '' ?>>Baik</option>
                        <option value="Rusak Ringan" <?= $row['kondisi'] == 'Rusak Ringan' ? 'selected' : '' ?>>Rusak Ringan</option>
                        <option value="Rusak Berat" <?= $row['kondisi'] == 'Rusak Berat' ? 'selected' : '' ?>>Rusak Berat</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="keterangan">Keterangan</label>
                    <textarea id="keterangan" name="keterangan" rows="3"><?= htmlspecialchars($row['keterangan']) ?></textarea>
                </div>
                
                <button type="submit" class="btn btn-warning">Update Barang</button>
            </form>
        </div>
    </div>
</body>
</html>