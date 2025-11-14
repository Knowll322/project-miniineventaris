<?php
include 'config.php';
include 'auth.php';

requireLogin(); // Wajib login untuk mengakses halaman ini
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventaris Sekolah</title>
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
                <?php if (hasRole('admin')): ?>
                    <a href="tambah.php" class="btn btn-success">+ Tambah Barang</a>
                    <a href="peminjaman.php" class="btn btn-info">Kelola Peminjaman</a>
                <?php endif; ?>
                <?php if (hasRole('siswa')): ?>
                    <a href="pinjam.php" class="btn btn-info">Pinjam Barang</a>
                    <a href="riwayat.php" class="btn btn-warning">Riwayat Peminjaman</a>
                <?php endif; ?>
                <a href="logout.php" class="btn btn-danger">Logout</a>
            </div>
        </div>
    </header>

    <div class="container">
        <div class="card">
            <h2>Daftar Barang Inventaris</h2>
            
            <table class="table">
                <thead>
                    <tr>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Jumlah</th>
                        <th>Kondisi</th>
                        <th>Keterangan</th>
                        <?php if (hasRole('admin')): ?>
                            <th>Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT b.*, u.nama_lengkap as creator 
                            FROM barang b 
                            LEFT JOIN users u ON b.created_by = u.id 
                            ORDER BY b.id DESC";
                    $result = $conn->query($sql);
                    
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            $badgeClass = '';
                            switch($row['kondisi']) {
                                case 'Baik': $badgeClass = 'badge-baik'; break;
                                case 'Rusak Ringan': $badgeClass = 'badge-rusak-ringan'; break;
                                case 'Rusak Berat': $badgeClass = 'badge-rusak-berat'; break;
                            }
                            
                            echo "<tr>
                                <td>{$row['kode_barang']}</td>
                                <td>{$row['nama_barang']}</td>
                                <td>{$row['jumlah']}</td>
                                <td><span class='badge {$badgeClass}'>{$row['kondisi']}</span></td>
                                <td>{$row['keterangan']}</td>";
                            if (hasRole('admin')) {
                                echo "<td class='actions'>
                                    <a href='edit.php?id={$row['id']}' class='btn btn-warning'>Edit</a>
                                    <a href='hapus.php?id={$row['id']}' class='btn btn-danger' onclick='return confirm(\"Yakin ingin menghapus?\")'>Hapus</a>
                                </td>";
                            }
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6' class='text-center'>Tidak ada data barang</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <footer>
        <p>&copy; <?= date('Y') ?> </p>
    </footer>
</body>
</html>