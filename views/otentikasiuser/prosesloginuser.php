<?php
// =========================================================
// File: views/otentikasiuser/prosesloginuser.php
// Deskripsi: Proses backend login user pemesan gedung
// =========================================================

// Session sudah dijalankan di index.php
$ROOT = realpath(__DIR__ . '/../../') . DIRECTORY_SEPARATOR;

require_once $ROOT . 'includes/konfig.php';
require_once $ROOT . 'includes/koneksi.php';
require_once $ROOT . 'includes/fungsivalidasi.php';

// Ambil input & sanitasi
$username = bersihkan($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($username) || empty($password)) {
    header("Location: " . BASE_URL . "views/otentikasiuser/login.php?pesan=" . urlencode("Isi semua kolom"));
    exit;
}

// =========================================================
// Ambil data user dari database
// =========================================================
$stmt = $koneksi->prepare("SELECT * FROM user WHERE username = ? LIMIT 1");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

// =========================================================
// Validasi user
// =========================================================
if ($result->num_rows === 1) {

    $user = $result->fetch_assoc();

    // Cek status akun (pending belum boleh login)
    if ($user['status'] === 'pending') {
        header("Location: " . BASE_URL . "views/otentikasiuser/login.php?pesan=" . urlencode("Akun belum disetujui admin"));
        exit;
    }

    // Verifikasi password
    if (password_verify($password, $user['password'])) {

        // SET SESSION
        $_SESSION['login']    = true;
        $_SESSION['iduser']   = $user['iduser'];
        $_SESSION['nama']     = $user['nama'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['foto']     = $user['foto'] ?? '';
        $_SESSION['role']     = $user['role'];

        // =====================================================
        // Routing berdasarkan role
        // =====================================================
        if ($user['role'] === 'admin') {
            $hal = 'dashboardadmin';
        } else {
            $hal = 'dashboardpeminjam';  // untuk pemesan gedung
        }

        header("Location: " . BASE_URL . "dashboard.php?hal={$hal}");
        exit;
    }
}

// =========================================================
// Jika login gagal
// =========================================================
header("Location: " . BASE_URL . "views/otentikasiuser/login.php?pesan=" . urlencode("Username atau password salah"));
exit;
