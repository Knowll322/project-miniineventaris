<?php
include 'config.php';
include 'auth.php';

requireLogin();
requireAdmin(); // Hanya admin yang bisa mengembalikan barang

if (!isset($_GET['id'])) {
    header("Location: peminjaman.php");
    exit();
}

 $id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tanggal_kembali_real = $_POST['tanggal_kembali_real'];
    $kondisi = $_POST['kondisi'];
    $keterangan = $_POST['keterangan'];
    
    // Update peminjaman
    $sql = "UPDATE peminjaman SET 
            tanggal_kembali_real = ?, 
            status = 'Dikembalikan', 
            keterangan = CONCAT(keterangan, '\n[Pengembalian: ', ?) 
            WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $keterangan_pengembalian = "Dikembalikan dengan kondisi: $kondisi. Catatan: $keterangan";
    $stmt->bind_param("ssi", $tanggal_kembali_real, $keterangan_pengembalian, $id);
    
    if ($stmt->execute()) {
        // Ambil id_barang dari peminjaman
        $sql = "SELECT id_barang FROM peminjaman WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $id_barang = $row['id_barang'];
        
        // Update kondisi barang
        $sql = "UPDATE barang SET kondisi = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $kondisi, $id_barang);
        $stmt->execute();
        
        // Tambah jumlah barang
        $sql = "UPDATE barang SET jumlah = jumlah + 1 WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id_barang);
        $stmt->execute();
        
        header("Location: peminjaman.php");
        exit();
    } else {
        $error = "Error: " . $stmt->error;
    }
}

// Ambil data peminjaman
 $sql = "SELECT p.*, b.nama_barang, b.kode_barang, u.nama_lengkap as peminjam 
        FROM peminjaman p 
        JOIN barang b ON p.id_barang = b.id 
        JOIN users u ON p.id_peminjam = u.id 
        WHERE p.id = ?";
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
    <title>Pengembalian Barang - Inventaris Sekolah</title>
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
                <a href="peminjaman.php" class="btn">← Kembali</a>
                <a href="logout.php" class="btn btn-danger">Logout</a>
            </div>
        </div>
    </header>

    <div class="container">
        <div class="card">
            <h2>Pengembalian Barang</h2>
            
            <div class="form-group">
                <label>Barang</label>
                <input type="text" value="<?= $row['nama_barang'] ?> (<?= $row['kode_barang'] ?>)" readonly>
            </div>
            
            <div class="form-group">
                <label>Peminjam</label>
                <input type="text" value="<?= $row['peminjam'] ?>" readonly>
            </div>
            
            <div class="form-group">
                <label>Tanggal Pinjam</label>
                <input type="text" value="<?= $row['tanggal_pinjam'] ?>" readonly>
            </div>
            
            <div class="form-group">
                <label>Tanggal Harus Kembali</label>
                <input type="text" value="<?= $row['tanggal_kembali'] ?>" readonly>
            </div>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>
            
            <form action="kembali.php?id=<?= $id ?>" method="POST">
                <div class="form-group">
                    <label for="tanggal_kembali_real">Tanggal Pengembalian</label>
                    <input type="date" id="tanggal_kembali_real" name="tanggal_kembali_real" value="<?= date('Y-m-d') ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="kondisi">Kondisi Barang</label>
                    <select id="kondisi" name="kondisi" required>
                        <option value="Baik">Baik</option>
                        <option value="Rusak Ringan">Rusak Ringan</option>
                        <option value="Rusak Berat">Rusak Berat</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="keterangan">Keterangan Pengembalian</label>
                    <textarea id="keterangan" name="keterangan" rows="3" placeholder="Contoh: Barang dalam kondisi baik"></textarea>
                </div>
                
                <button type="submit" class="btn btn-success">Proses Pengembalian</button>
            </form>
        </div>
    </div>
</body>
</html>