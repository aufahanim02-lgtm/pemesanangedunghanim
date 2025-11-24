<?php
// ===============================================
// File: views/landing/home.php
// Deskripsi: Halaman utama landing pemesanan gedung
// ===============================================

// Ambil 12 gedung terbaru
$query = "
  SELECT g.*, k.namakategori
  FROM gedung g
  LEFT JOIN kategori k ON g.idkategori = k.idkategori
  ORDER BY g.tanggalbuat DESC
  LIMIT 12
";
$gedung = $koneksi->query($query);

// Include Hero Section (hanya sekali)
$heroFile = PAGES_PATH . 'landing/hero.php';
if (file_exists($heroFile)) {
  include_once $heroFile;
}
?>

<div class="container-fluid my-4 px-4">
  <div class="row justify-content-center">
    <div class="col-lg-10">
      <h3 class="mb-4 border-bottom pb-2">Daftar Gedung Terbaru</h3>

      <?php if ($gedung && $gedung->num_rows > 0): ?>
        <?php while ($g = $gedung->fetch_assoc()): ?>
          <div class="card mb-3 shadow-sm">
            <div class="row g-0 align-items-center">

              <!-- Foto -->
              <div class="col-md-3">
                <?php
                $fotoPath = __DIR__ . '/../../uploads/gedung/' . ($g['foto'] ?? '');
                if (!empty($g['foto']) && file_exists($fotoPath)): ?>
                  <img src="<?= $base_url . 'uploads/gedung/' . $g['foto']; ?>"
                    class="img-fluid rounded-start"
                    alt="<?= htmlspecialchars($g['namagedung']); ?>">
                <?php else: ?>
                  <img src="<?= $base_url . 'assets/dist/img/placeholder.png'; ?>"
                    class="img-fluid rounded-start"
                    alt="No Image">
                <?php endif; ?>
              </div>

              <!-- Detail Gedung -->
              <div class="col-md-9">
                <div class="card-body">
                  <h5 class="card-title mb-1"><?= htmlspecialchars($g['namagedung']); ?></h5>

                  <p class="text-muted small mb-2">
                    <?php if (!empty($g['namakategori'])): ?>
                      [Kategori: <?= htmlspecialchars($g['namakategori']); ?>]
                    <?php endif; ?>
                    [Ditambahkan: <?= date('d M Y', strtotime($g['tanggalbuat'])); ?>]
                  </p>

                  <p class="card-text mb-3">
                    <?= substr(strip_tags($g['fasilitas'] ?? ''), 0, 120); ?>...
                  </p>

                  <a href="<?= $base_url . '?hal=detilgedung&id=' . $g['idgedung']; ?>"
                    class="btn btn-sm btn-primary">Lihat Detail Gedung</a>
                </div>
              </div>

            </div>
          </div>
        <?php endwhile; ?>

      <?php else: ?>
        <p class="text-muted">Belum ada gedung yang tersedia.</p>
      <?php endif; ?>

    </div>

    <!-- Sidebar kanan -->
    <div class="col-lg-2">
      <?php
      $sidebarFile = PAGES_PATH . 'landing/sidebar-right.php';
      if (file_exists($sidebarFile)) {
        include_once $sidebarFile;
      } else {
        echo '<div class="text-muted small">Sidebar kanan belum tersedia.</div>';
      }
      ?>
    </div>
  </div>
</div>