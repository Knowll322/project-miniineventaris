<?php
include 'config.php';
include 'auth.php';

requireLogin();
requireAdmin(); // Hanya admin yang bisa tambah barang

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode = $_POST['kode_barang'];
    $nama = $_POST['nama_barang'];
    $jumlah = $_POST['jumlah'];
    $kondisi = $_POST['kondisi'];
    $keterangan = $_POST['keterangan'];
    $created_by = $_SESSION['user_id'];
    
    // Cek apakah kode barang sudah ada
    $sql = "SELECT id FROM barang WHERE kode_barang = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $kode);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $error = "Kode barang sudah digunakan!";
    } else {
        $sql = "INSERT INTO barang (kode_barang, nama_barang, jumlah, kondisi, keterangan, created_by) 
                VALUES (?, ?, ?, ?, ?, ?)";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssissi", $kode, $nama, $jumlah, $kondisi, $keterangan, $created_by);
        
        if ($stmt->execute()) {
            header("Location: index.php");
            exit();
        } else {
            $error = "Error: " . $stmt->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Barang - Inventaris Sekolah</title>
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
            <h2>Tambah Barang Baru</h2>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>
            
            <form action="tambah.php" method="POST">
                <div class="form-group">
                    <label for="kode_barang">Kode Barang</label>
                    <input type="text" id="kode_barang" name="kode_barang" 
                           value="<?= isset($_POST['kode_barang']) ? htmlspecialchars($_POST['kode_barang']) : '' ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="nama_barang">Nama Barang</label>
                    <input type="text" id="nama_barang" name="nama_barang" 
                           value="<?= isset($_POST['nama_barang']) ? htmlspecialchars($_POST['nama_barang']) : '' ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="jumlah">Jumlah</label>
                    <input type="number" id="jumlah" name="jumlah" min="1" 
                           value="<?= isset($_POST['jumlah']) ? $_POST['jumlah'] : '' ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="kondisi">Kondisi</label>
                    <select id="kondisi" name="kondisi" required>
                        <option value="">Pilih Kondisi</option>
                        <option value="Baik" <?= isset($_POST['kondisi']) && $_POST['kondisi'] == 'Baik' ? 'selected' : '' ?>>Baik</option>
                        <option value="Rusak Ringan" <?= isset($_POST['kondisi']) && $_POST['kondisi'] == 'Rusak Ringan' ? 'selected' : '' ?>>Rusak Ringan</option>
                        <option value="Rusak Berat" <?= isset($_POST['kondisi']) && $_POST['kondisi'] == 'Rusak Berat' ? 'selected' : '' ?>>Rusak Berat</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="keterangan">Keterangan</label>
                    <textarea id="keterangan" name="keterangan" rows="3"><?= isset($_POST['keterangan']) ? htmlspecialchars($_POST['keterangan']) : '' ?></textarea>
                </div>
                
                <button type="submit" class="btn btn-success">Simpan Barang</button>
            </form>
        </div>
    </div>
</body>
</html>