<?php
// =======================================
// File: views/otentikasipemesan/logoutpemesan.php
// Deskripsi: Logout pemesan & redirect ke halaman login
// =======================================

// Mulai session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Load konfigurasi & path
require_once __DIR__ . '/../../includes/path.php';
require_once __DIR__ . '/../../includes/koneksi.php';

// Hapus semua session
$_SESSION = [];
session_destroy();

// Redirect ke halaman login pemesan
header("Location: " . BASE_URL . "?hal=loginpemesan");
exit;
