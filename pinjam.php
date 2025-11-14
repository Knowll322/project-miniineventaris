<?php
include 'config.php';
include 'auth.php';

requireLogin();
if (!hasRole('siswa')) {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_barang = $_POST['id_barang'];
    $tanggal_pinjam = $_POST['tanggal_pinjam'];
    $tanggal_kembali = $_POST['tanggal_kembali'];
    $keterangan = $_POST['keterangan'];
    $id_peminjam = $_SESSION['user_id'];
    
    // Cek apakah barang tersedia (jumlah > 0) dan kondisi baik
    $sql = "SELECT * FROM barang WHERE id = ? AND jumlah > 0 AND kondisi = 'Baik'";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_barang);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 0) {
        $error = "Barang tidak tersedia atau tidak dalam kondisi baik!";
    } else {
        // Insert peminjaman
        $sql = "INSERT INTO peminjaman (id_barang, id_peminjam, tanggal_pinjam, tanggal_kembali, keterangan) 
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iisss", $id_barang, $id_peminjam, $tanggal_pinjam, $tanggal_kembali, $keterangan);
        
        if ($stmt->execute()) {
            // Kurangi jumlah barang
            $sql = "UPDATE barang SET jumlah = jumlah - 1 WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $id_barang);
            $stmt->execute();
            
            $success = "Peminjaman berhasil!";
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
    <title>Pinjam Barang - Inventaris Sekolah</title>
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
            <h2>Pinjam Barang</h2>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>
            
            <?php if (isset($success)): ?>
                <div class="alert alert-success"><?= $success ?></div>
                <div class="text-center mt-3">
                    <a href="index.php" class="btn">Kembali ke Beranda</a>
                </div>
            <?php else: ?>
                <form action="pinjam.php" method="POST">
                    <div class="form-group">
                        <label for="id_barang">Pilih Barang</label>
                        <select id="id_barang" name="id_barang" required>
                            <option value="">-- Pilih Barang --</option>
                            <?php
                            $sql = "SELECT * FROM barang WHERE jumlah > 0 AND kondisi = 'Baik' ORDER BY nama_barang";
                            $result = $conn->query($sql);
                            
                            if ($result->num_rows > 0) {
                                while($row = $result->fetch_assoc()) {
                                    echo "<option value='{$row['id']}'>{$row['nama_barang']} (Kode: {$row['kode_barang']})</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="tanggal_pinjam">Tanggal Pinjam</label>
                        <input type="date" id="tanggal_pinjam" name="tanggal_pinjam" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="tanggal_kembali">Tanggal Kembali</label>
                        <input type="date" id="tanggal_kembali" name="tanggal_kembali" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="keterangan">Keterangan</label>
                        <textarea id="keterangan" name="keterangan" rows="3" placeholder="Contoh: Untuk kegiatan OSIS"></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-info">Pinjam Barang</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>