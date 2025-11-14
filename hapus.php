<?php
include 'config.php';
include 'auth.php';

requireLogin();
requireAdmin(); // Hanya admin yang bisa hapus

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    $sql = "DELETE FROM barang WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error deleting record: " . $stmt->error;
    }
} else {
    header("Location: index.php");
    exit();
}
?>