<?php
require_once __DIR__ . '/../../../includes/path.php';
require_once INCLUDES_PATH . 'koneksi.php';
require_once INCLUDES_PATH . 'ceksession.php';

/* ============================
   AMBIL DATA GEDUNG + RELASI
=============================== */

$sql = "SELECT g.*, 
        k.namakategori
        FROM gedung g
        LEFT JOIN kategori k ON g.idkategori = k.idkategori
        ORDER BY g.idgedung DESC";

$result = mysqli_query($koneksi, $sql);
$gedungs = mysqli_fetch_all($result, MYSQLI_ASSOC);

include PAGES_PATH . 'user/header.php';
include PAGES_PATH . 'user/navbar.php';
include PAGES_PATH . 'user/sidebar.php';
?>

<div class="content">

    <!-- Header Card -->
    <div class="card mb-3 w-100">
        <div class="card-header" style="background-color:#1B03A3; color:white;">
            <div class="d-flex justify-content-between align-items-center">

                <!-- Judul kiri -->
                <h4 class="mb-0">Daftar Gedung</h4>

                <!-- Tombol kanan -->
                <a href="<?= BASE_URL ?>dashboard.php?hal=gedung/tambahgedung"
                    class="btn btn-light btn-sm">
                    <i class="fas fa-plus"></i> Tambah Gedung
                </a>

            </div>
        </div>
    </div>

    <section class="content">

        <div class="card shadow-sm">
            <div class="card-body table-responsive">

                <table class="table table-bordered table-striped" id="datatable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Gedung</th>
                            <th>Kategori</th>
                            <th>Kapasitas</th>
                            <th>Harga</th>
                            <th>Fasilitas</th>
                            <th>Foto</th>
                            <th>Tanggal Input</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($gedungs as $i => $g): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>

                                <td><?= htmlspecialchars($g['namagedung']) ?></td>
                                <td><?= htmlspecialchars($g['namakategori'] ?? '-') ?></td>

                                <td><?= htmlspecialchars($g['kapasitas'] ?? '-') ?></td>

                                <td>
                                    Rp <?= number_format($g['harga'], 0, ',', '.') ?>
                                </td>

                                <td><?= nl2br(htmlspecialchars($g['fasilitas'] ?? '-')) ?></td>

                                <td class="text-center">
                                    <?php
                                    $foto = $g['foto'] ?? '';
                                    $fotoPath = __DIR__ . "/../../../uploads/gedung/" . $foto;
                                    ?>

                                    <?php if (!empty($foto) && file_exists($fotoPath)): ?>
                                        <img src="<?= BASE_URL ?>uploads/gedung/<?= htmlspecialchars($foto) ?>"
                                            width="50" class="img-thumbnail">
                                    <?php else: ?>
                                        <span class="text-muted">No foto</span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?= $g['tanggalbuat']
                                        ? date('d M Y', strtotime($g['tanggalbuat']))
                                        : '-' ?>
                                </td>

                                <td class="text-center">

                                    <!-- Lihat -->
                                    <a href="<?= BASE_URL ?>dashboard.php?hal=gedung/tampilgedung&id=<?= intval($g['idgedung']) ?>"
                                        class="btn btn-info btn-sm">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <!-- Edit -->
                                    <a href="<?= BASE_URL ?>dashboard.php?hal=gedung/editgedung&id=<?= intval($g['idgedung']) ?>"
                                        class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <!-- Hapus -->
                                    <form action="<?= BASE_URL ?>views/user/gedung/prosesgedung.php?aksi=hapus&id=<?= intval($g['idgedung']) ?>"
                                        method="POST" class="d-inline"
                                        onsubmit="return confirm('Yakin hapus gedung ini?')">

                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash"></i>
                                        </button>

                                    </form>

                                </td>

                            </tr>
                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>
        </div>

    </section>
</div>

<?php include PAGES_PATH . 'user/footer.php'; ?>