<?php
// ===============================================
// SIDEBAR KANAN FINAL – Aplikasi Pemesanan Gedung
// ===============================================

// Aktifkan koneksi database

// Ambil kategori dari tabel kategori
$kategori = [];
$query = mysqli_query($koneksi, "SELECT namakategori FROM kategori ORDER BY namakategori ASC");

if ($query && mysqli_num_rows($query) > 0) {
    while ($row = mysqli_fetch_assoc($query)) {
        $kategori[] = $row['namakategori'];
    }
}

?>

<div class="sidebar-right p-3 bg-white shadow-sm rounded">

    <!-- INFORMASI APLIKASI -->
    <h5 class="fw-bold">Informasi</h5>
    <p class="text-muted small">
        Sistem pemesanan gedung.<br>
        Pastikan gedung dipakai tepat waktu.
    </p>

    <hr>

    <!-- KATEGORI GEDUNG -->
    <h6 class="fw-bold mt-3">Kategori Gedung</h6>
    <div class="tag-cloud">
        <?php if (!empty($kategori)) : ?>
            <?php foreach ($kategori as $kat): ?>
                <span class="badge bg-primary mb-1"><?= htmlspecialchars($kat) ?></span>
            <?php endforeach; ?>
        <?php else: ?>
            <span class="badge bg-secondary mb-1">Tidak ada kategori</span>
        <?php endif; ?>
    </div>

    <hr>

    <!-- INFORMASI STATUS -->
    <h6 class="fw-bold mt-3">Status Layanan</h6>
    <p class="small">
        <span class="badge bg-success">Aktif</span> Layanan pemesanan gedung buka.
    </p>

    <p class="small text-muted">
        Jam operasional: 07.00 – 16.00 WIB
    </p>

</div>
