<?php
include 'config.php';
include 'auth.php';

requireLogin();
if (!hasRole('siswa')) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Peminjaman - Inventaris Sekolah</title>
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
            <h2>Riwayat Peminjaman Saya</h2>
            
            <table class="table">
                <thead>
                    <tr>
                        <th>Barang</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT p.*, b.nama_barang, b.kode_barang 
                            FROM peminjaman p 
                            JOIN barang b ON p.id_barang = b.id 
                            WHERE p.id_peminjam = ? 
                            ORDER BY p.tanggal_pinjam DESC";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("i", $_SESSION['user_id']);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            $badgeClass = '';
                            switch($row['status']) {
                                case 'Dipinjam': $badgeClass = 'badge-info'; break;
                                case 'Dikembalikan': $badgeClass = 'badge-success'; break;
                                case 'Terlambat': $badgeClass = 'badge-danger'; break;
                            }
                            
                            echo "<tr>
                                <td>{$row['nama_barang']} ({$row['kode_barang']})</td>
                                <td>{$row['tanggal_pinjam']}</td>
                                <td>{$row['tanggal_kembali']}</td>
                                <td><span class='badge {$badgeClass}'>{$row['status']}</span></td>
                                <td>{$row['keterangan']}</td>
                            </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5' class='text-center'>Tidak ada riwayat peminjaman</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>