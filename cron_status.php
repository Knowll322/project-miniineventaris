<?php
include 'config.php';

// Update status menjadi "Terlambat" jika melewati tanggal kembali
 $sql = "UPDATE peminjaman SET status = 'Terlambat' 
        WHERE status = 'Dipinjam' AND tanggal_kembali < CURDATE()";
 $conn->query($sql);

echo "Status peminjaman diperbarui";
?>