<?php
// ==============================================
// File: views/otentikasi/prosesloginpemesan.php
// Login pemesan versi FIX sesuai database Anda
// ==============================================

$ROOT = realpath(__DIR__ . '/../../') . DIRECTORY_SEPARATOR;
require_once $ROOT . 'includes/konfig.php';
require_once $ROOT . 'includes/koneksi.php';
require_once $ROOT . 'includes/fungsivalidasi.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Ambil input
$username = bersihkan($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

// Cek input kosong
if (empty($username) || empty($password)) {
    header("Location: " . BASE_URL . "?hal=loginpemesan&pesan=" . urlencode("Isi semua kolom"));
    exit;
}

// Cek username di tabel PEMESAN (sesuai database)
$stmt = $koneksi->prepare("SELECT * FROM pemesan WHERE username = ? LIMIT 1");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

// Username ditemukan?
if ($result->num_rows === 1) {
    $pemesan = $result->fetch_assoc();

    // Cek password HASH
    if (password_verify($password, $pemesan['password'])) {

        // Set session
        $_SESSION['login']       = true;
        $_SESSION['idpemesan']   = $pemesan['idpemesan'];
        $_SESSION['namapemesan'] = $pemesan['namapemesan'];
        $_SESSION['username']    = $pemesan['username'];
        $_SESSION['foto']        = $pemesan['foto'] ?? '';
        $_SESSION['role']        = 'pemesan';

        // Redirect ke dashboard
        header("Location: " . BASE_URL . "dashboard.php?hal=dashboardpemesan");
        exit;
    }
}

// Jika gagal login
header("Location: " . BASE_URL . "?hal=loginpemesan&pesan=" . urlencode("Username atau password salah"));
exit;
