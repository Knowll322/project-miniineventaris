<?php
include 'config.php';
include 'auth.php';

requireLogin();
requireAdmin(); // Hanya admin yang bisa melihat daftar peminjaman
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Peminjaman - Inventaris Sekolah</title>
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
            <h2>Daftar Peminjaman</h2>
            
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Barang</th>
                        <th>Peminjam</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT p.*, b.nama_barang, b.kode_barang, u.nama_lengkap as peminjam 
                            FROM peminjaman p 
                            JOIN barang b ON p.id_barang = b.id 
                            JOIN users u ON p.id_peminjam = u.id 
                            ORDER BY p.tanggal_pinjam DESC";
                    $result = $conn->query($sql);
                    
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            $badgeClass = '';
                            switch($row['status']) {
                                case 'Dipinjam': $badgeClass = 'badge-info'; break;
                                case 'Dikembalikan': $badgeClass = 'badge-success'; break;
                                case 'Terlambat': $badgeClass = 'badge-danger'; break;
                            }
                            
                            echo "<tr>
                                <td>{$row['id']}</td>
                                <td>{$row['nama_barang']} ({$row['kode_barang']})</td>
                                <td>{$row['peminjam']}</td>
                                <td>{$row['tanggal_pinjam']}</td>
                                <td>{$row['tanggal_kembali']}</td>
                                <td><span class='badge {$badgeClass}'>{$row['status']}</span></td>
                                <td>{$row['keterangan']}</td>
                                <td class='actions'>";
                            
                            if ($row['status'] == 'Dipinjam') {
                                echo "<a href='kembali.php?id={$row['id']}' class='btn btn-success'>Kembalikan</a>";
                            }
                            
                            echo "</td></tr>";
                        }
                    } else {
                        echo "<tr><td colspan='8' class='text-center'>Tidak ada data peminjaman</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>