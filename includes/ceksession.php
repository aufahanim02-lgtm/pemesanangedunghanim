<?php
// ============================================================
// File: includes/ceksession.php
// Deskripsi: Validasi session untuk backend Admin & Petugas 
// Aplikasi Pemesanan Gedung
// ============================================================

// Pastikan session aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ============================================================
// 1. Cek apakah sudah login
// ============================================================
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {

    // Jika belum login → redirect ke login user/admin
    header("Location: " . BASE_URL . "views/otentikasi/login.php");
    exit;
}

// ============================================================
// 2. Cek role: hanya admin & petugas yang boleh ke backend
// ============================================================
$role = $_SESSION['role'] ?? '';

if ($role !== 'admin' && $role !== 'petugas') {

    // Jika role adalah user → arahkan ke dashboard pemesanan gedung user
    if ($role === 'user') {
        header("Location: " . BASE_URL . "views/user/dashboard.php");
        exit;
    }

    // Jika role tidak dikenal → logout paksa
    session_destroy();
    header("Location: " . BASE_URL . "views/otentikasi/login.php");
    exit;
}

// ============================================================
// 3. Mengambil data penting dari session (opsional untuk backend)
// ============================================================
$iduser     = $_SESSION['iduser'] ?? null;
$namauser   = $_SESSION['namauser'] ?? null;
$username   = $_SESSION['username'] ?? null;
$foto       = $_SESSION['foto'] ?? 'default.png';

// ============================================================
// Backend aman untuk admin & petugas
// ============================================================
?>
