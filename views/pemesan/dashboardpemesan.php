<?php
// ============================================================
// Dashboard User Pemesan Gedung
// ============================================================

require_once __DIR__ . '/../../includes/path.php';
require_once INCLUDES_PATH . 'konfig.php';
require_once INCLUDES_PATH . 'koneksi.php';

// ===============================
// Cek login user
// ===============================
if (!isset($_SESSION['iduser'])) {
    header("Location: " . BASE_URL . "?hal=otentikasi/login");
    exit;
}

$iduser = $_SESSION['iduser'];

// ===============================
// Ambil data user
// ===============================
$stmt = $koneksi->prepare("SELECT * FROM user WHERE iduser = ? LIMIT 1");
$stmt->bind_param("i", $iduser);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();


// ===============================
// Statistik pemesanan
// ===============================

// Total pemesanan
$q1 = $koneksi->prepare("
    SELECT COUNT(*) AS total_pesan 
    FROM pemesanan 
    WHERE idpemesanan = ?
");
$q1->bind_param("i", $iduser);
$q1->execute();
$totalPesan = $q1->get_result()->fetch_assoc()['total_pesan'] ?? 0;
$q1->close();

// Menunggu konfirmasi
$q2 = $koneksi->prepare("
    SELECT COUNT(*) AS menunggu 
    FROM pemesanan 
    WHERE idpemesanan = ? AND statuspembayaran = 'menunggu konfirmasi'
");
$q2->bind_param("i", $iduser);
$q2->execute();
$menunggu = $q2->get_result()->fetch_assoc()['menunggu'] ?? 0;
$q2->close();

// Pesanan berhasil (dibayar/lunas)
$q3 = $koneksi->prepare("
    SELECT COUNT(*) AS sukses 
    FROM detailpemesanan dp
    JOIN pemesanan p ON dp.idpemesanan = p.idpemesanan
    WHERE p.idpemesanan = ? 
    AND dp.statuspembayaran IN ('lunas','dibayar')
");
$q3->bind_param("i", $iduser);
$q3->execute();
$sukses = $q3->get_result()->fetch_assoc()['sukses'] ?? 0;
$q3->close();


// ===============================
// 5 pemesanan terbaru
// ===============================
$q4 = $koneksi->prepare("
    SELECT 
        dp.iddetailpemesanan,
        g.namagedung,
        dp.tanggalsewa,
        dp.waktumulai,
        dp.waktuselesai,
        dp.statuspembayaran
    FROM detailpemesanan dp
    JOIN pemesanan p ON dp.idpemesanan = p.idpemesanan
    JOIN gedung g ON dp.idgedung = g.idgedung
    WHERE p.idpemesanan = ?
    ORDER BY dp.tanggalsewa DESC
    LIMIT 5
");
$q4->bind_param("i", $iduser);
$q4->execute();
$latest = $q4->get_result();
$q4->close();


// ===============================
// Include layout
// ===============================
include PAGES_PATH . 'peminjam/header.php';
include PAGES_PATH . 'peminjam/navbar.php';
?>

<div class="container mt-4">
    <h2>Selamat Datang, <?= htmlspecialchars($user['namauser']) ?>!</h2>
    <p>Role akun: <strong><?= htmlspecialchars($user['role']) ?></strong></p>

    <div class="row mt-3">
        <div class="col-md-4">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h5>Total Pemesanan</h5>
                    <p class="display-4"><?= $totalPesan ?></p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h5>Menunggu Konfirmasi</h5>
                    <p class="display-4"><?= $menunggu ?></p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h5>Pemesanan Berhasil</h5>
                    <p class="display-4"><?= $sukses ?></p>
                </div>
            </div>
        </div>
    </div>


    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h5>Pemesanan Baru</h5>
                    <a href="<?= BASE_URL ?>dashboard.php?hal=pemesanan/tambah" class="btn btn-success mt-2">
                        + Pesan Gedung
                    </a>
                </div>
            </div>
        </div>
    </div>


    <!-- Pemesanan terbaru -->
    <div class="row mt-4">
        <div class="col-md-12">
            <h4>Pemesanan Terbaru</h4>

            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Gedung</th>
                            <th>Tanggal Sewa</th>
                            <th>Mulai</th>
                            <th>Selesai</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if ($latest && $latest->num_rows > 0): ?>
                            <?php $no = 1;
                            while ($row = $latest->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= htmlspecialchars($row['namagedung']) ?></td>
                                    <td><?= htmlspecialchars($row['tanggalsewa']) ?></td>
                                    <td><?= htmlspecialchars($row['waktumulai']) ?></td>
                                    <td><?= htmlspecialchars($row['waktuselesai']) ?></td>
                                    <td><?= htmlspecialchars($row['statuspembayaran']) ?></td>
                                </tr>
                            <?php endwhile; ?>

                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center">Belum ada pemesanan</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<?php include PAGES_PATH . 'peminjam/footer.php'; ?>