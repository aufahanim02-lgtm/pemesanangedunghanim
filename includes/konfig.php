<?php
// =======================================================
// File: includes/konfig.php
// Deskripsi: Variabel global & pengaturan aplikasi Pemesanan Gedung
// =======================================================

// Base URL (menyesuaikan nama folder project Anda)
if (!defined('BASE_URL')) {
    define('BASE_URL', 'http://localhost/pemesanangedughanim/'); 
    // Ganti sesuai folder aplikasi Anda
}

// Variabel Global Aplikasi
$base_url     = BASE_URL;
$site_name    = "Aplikasi Pemesanan Gedung";
$site_desc    = "Sistem pemesanan gedung & manajemen jadwal penggunaan gedung";
$site_version = "1.0.0";
$penulis      = "Aufa Maulidina Hanim";

// Timezone Indonesia
date_default_timezone_set('Asia/Jakarta');

// =======================================================
// Fungsi Helper
// =======================================================

// Generate URL dengan path tambahan
function url($path = '') {
    return BASE_URL . ltrim($path, '/');
}
?>
