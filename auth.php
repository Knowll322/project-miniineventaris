<?php
session_start();

// Fungsi untuk memeriksa apakah user sudah login
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Fungsi untuk memeriksa role
function hasRole($role) {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === $role;
}

// Jika user belum login dan mengakses halaman yang memerlukan login, redirect ke login
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit();
    }
}

// Jika user bukan admin dan mengakses halaman admin, redirect ke index
function requireAdmin() {
    if (!hasRole('admin')) {
        header("Location: index.php");
        exit();
    }
}

// Jika user sudah login, redirect ke index
function requireGuest() {
    if (isLoggedIn()) {
        header("Location: index.php");
        exit();
    }
}
?>