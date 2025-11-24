<?php
// ============================================================
// File: views/otentikasi/prosesregisteruser.php
// Proses registrasi user pemesan gedung baru
// ============================================================

require_once __DIR__ . '/../../includes/path.php';
require_once INCLUDES_PATH . 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: " . BASE_URL . "?hal=register");
    exit;
}

// Ambil input
$nama = trim($_POST['nama']);
$username = trim($_POST['username']);
$password = $_POST['password'];
$idasal = $_POST['idasal'] ?: null;

// ===========================
// Validasi username unik
// ===========================
$stmt = $koneksi->prepare("SELECT iduser FROM user WHERE username=? LIMIT 1");
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    header("Location: " . BASE_URL . "?hal=register&error=Username sudah digunakan");
    exit;
}
$stmt->close();

// ===========================
// Hash password
// ===========================
$hashPassword = password_hash($password, PASSWORD_DEFAULT);

// ===========================
// Upload foto (opsional)
// ===========================
$fotoFile = null;
if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
    $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
    $fotoFile = 'user_' . time() . '.' . $ext;
    move_uploaded_file($_FILES['foto']['tmp_name'], __DIR__ . '/../../uploads/user/' . $fotoFile);
}

// ===========================
// Insert ke database (tabel user)
// ===========================
$stmt = $koneksi->prepare("
    INSERT INTO user (idasal, nama, username, password, foto, role, status) 
    VALUES (?, ?, ?, ?, ?, 'peminjam', 'pending')
");
$stmt->bind_param("issss", $idasal, $nama, $username, $hashPassword, $fotoFile);
$success = $stmt->execute();
$stmt->close();

// ===========================
// Redirect hasil
// ===========================
if ($success) {
    header("Location: " . BASE_URL . "?hal=login&success=Registrasi berhasil! Silakan login.");
} else {
    header("Location: " . BASE_URL . "?hal=register&error=Terjadi kesalahan, coba lagi.");
}
exit;
