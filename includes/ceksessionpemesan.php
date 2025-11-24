<?php
// ============================================================
// File: includes/ceksessionpemesan.php
// Deskripsi: Mengecek session login khusus pemesan
// Aplikasi: Pemesanan Gedung
// ============================================================

// Pastikan session sudah dimulai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ============================================================
// 1. Cek apakah pemesan sudah login
// ============================================================
if (!isset($_SESSION['login']) 
    || $_SESSION['login'] !== true 
    || ($_SESSION['role'] ?? '') !== 'pemesan') {

    // Belum login atau bukan pemesan → redirect ke halaman login pemesan
    header("Location: " . BASE_URL . "?hal=loginpemesan");
    exit;
}

// ============================================================
// 2. (Opsional) Set variabel global pemesan
// ============================================================
$idpemesan   = $_SESSION['idpemesan']   ?? null;
$namapemesan = $_SESSION['namapemesan'] ?? null;
$username    = $_SESSION['username']     ?? null;
$foto        = $_SESSION['foto']         ?? null;
$role        = $_SESSION['role']         ?? 'pemesan';

// ============================================================
// Session valid → halaman aman untuk pemesan
// ============================================================
