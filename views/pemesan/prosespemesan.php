<?php
// ============================================================
// File: views/pemesanan/prosespemesanan.php
// Deskripsi: Proses tambah pemesanan gedung
// ============================================================

session_start();
require_once __DIR__ . '/../../includes/path.php';
require_once INCLUDES_PATH . 'koneksi.php';

// Cek login user
if (!isset($_SESSION['iduser'])) {
    header("Location: ?hal=loginpemesan");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $iduser        = $_SESSION['iduser'];
    $idgedung      = $_POST['idgedung'] ?? null;
    $tanggalsewa   = $_POST['tanggalsewa'] ?? null;
    $waktumulai    = $_POST['waktumulai'] ?? null;
    $waktuselesai  = $_POST['waktuselesai'] ?? null;
    $keperluan     = $_POST['keperluan'] ?? null;
    $harga         = $_POST['harga'] ?? 0;
    $totalharga    = $_POST['totalharga'] ?? 0;
    $jumlahbayar   = $_POST['jumlahbayar'] ?? 0;
    $metodebayar   = $_POST['metodebayar'] ?? null;

    // Validasi
    if (empty($idgedung) || empty($tanggalsewa) || empty($waktumulai) || empty($waktuselesai)) {
        $_SESSION['error'] = "Semua field wajib diisi!";
        header("Location: ?hal=pemesanan/tambahpemesan");
        exit;
    }

    // Upload bukti pembayaran jika ada (opsional)
    $bukti_filename = null;

    if (isset($_FILES['bukti']) && $_FILES['bukti']['error'] === 0) {
        $ext = pathinfo($_FILES['bukti']['name'], PATHINFO_EXTENSION);
        $bukti_filename = 'bukti_' . time() . '.' . $ext;
        move_uploaded_file(
            $_FILES['bukti']['tmp_name'],
            __DIR__ . '/uploads/' . $bukti_filename
        );
    }

    try {
        $koneksi->begin_transaction();

        // ============================================================
        // 1. Insert ke tabel pemesanan
        // ============================================================
        $sql = "INSERT INTO pemesanan 
                (idpemesanan, idadmin, totalpembayaran, statuspembayaran, metodepembayaran, buktipembayaran, tanggalbuat)
                VALUES (?, NULL, ?, 'belum bayar', ?, ?, NOW())";

        $stmt = $koneksi->prepare($sql);
        $stmt->bind_param("idss", $iduser, $totalharga, $metodebayar, $bukti_filename);
        $stmt->execute();

        $id_new_pemesanan = $stmt->insert_id;
        $stmt->close();

        // ============================================================
        // 2. Insert ke tabel detailpemesanan
        // ============================================================
        $sql2 = "INSERT INTO detailpemesanan
                (idpemesanan, idgedung, tanggalsewa, waktumulai, waktuselesai, keperluan, harga, totalharga, jumlahbayar, tanggalbayar, metodebayar, buktipembayaran, statuspembayaran)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), ?, ?, 'belum bayar')";

        $stmt2 = $koneksi->prepare($sql2);
        $stmt2->bind_param(
            "iissssddsss",
            $id_new_pemesanan,
            $idgedung,
            $tanggalsewa,
            $waktumulai,
            $waktuselesai,
            $keperluan,
            $harga,
            $totalharga,
            $jumlahbayar,
            $metodebayar,
            $bukti_filename
        );
        $stmt2->execute();
        $stmt2->close();

        // ============================================================
        // SELESAI
        // ============================================================
        $koneksi->commit();

        $_SESSION['success'] = "Pemesanan gedung berhasil dibuat!";
        header("Location: ?hal=dashboardpemesan");
        exit;

    } catch (Exception $e) {
        $koneksi->rollback();
        $_SESSION['error'] = "Terjadi kesalahan: " . $e->getMessage();
        header("Location: ?hal=pemesanan/tambahpemesan");
        exit;
    }

} else {
    header("Location: ?hal=dashboardpemesan");
    exit;
}
