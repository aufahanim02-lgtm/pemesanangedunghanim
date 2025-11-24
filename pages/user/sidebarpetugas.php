<?php
// =======================================
// File: pages/user/sidebarpetugas.php
// Sidebar untuk PETUGAS (sama seperti admin, TAPI tanpa menu kelola user)
// =======================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../includes/path.php';
require_once __DIR__ . '/../../includes/koneksi.php';

// DATA USER LOGIN
$iduser = $_SESSION['iduser'] ?? 0;
$dataUser = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM user WHERE iduser='$iduser'"));
$namaUser = $dataUser['namauser'] ?? 'Petugas';
$fotoUser = $dataUser['foto'] ?? 'default.png';
?>

<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <a href="dashboard.php?hal=dashboardpetugas" class="brand-link text-center">
    <span class="brand-text font-weight-bold">pemesanan gedung</span>
  </a>

  <div class="sidebar">

    <!-- Panel User -->
    <div class="user-panel mt-3 pb-3 mb-3 d-flex">
      <div class="image">
        <img src="<?= BASE_URL ?>uploads/user/<?= htmlspecialchars($fotoUser) ?>" 
             class="img-circle elevation-2" alt="User Image">
      </div>
      <div class="info">
        <a href="#" class="d-block"><?= htmlspecialchars($namaUser) ?> (Petugas)</a>
      </div>
    </div>

    <!-- MENU -->
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview">

        <li class="nav-item">
          <a href="dashboard.php?hal=dashboardpetugas" class="nav-link">
            <i class="nav-icon fas fa-home"></i>
            <p>Dashboard</p>
          </a>
        </li>

        <!-- ASAL -->
        <li class="nav-item">
          <a href="dashboard.php?hal=asal/daftarasal" class="nav-link">
            <i class="nav-icon fas fa-map"></i>
            <p>Kelola Asal</p>
          </a>
        </li>

        <!-- KATEGORI -->
        <li class="nav-item">
          <a href="dashboard.php?hal=kategori/daftarkategori" class="nav-link">
            <i class="nav-icon fas fa-folder"></i>
            <p>Kelola Kategori</p>
          </a>
        </li>

        <!-- gedung -->
        <li class="nav-item">
          <a href="dashboard.php?hal=gedung/daftargedung" class="nav-link">
            <i class="nav-icon fas fa-toolbox"></i>
            <p>Kelola gedung</p>
          </a>
        </li>

        <!-- pemesan -->
        <li class="nav-item">
          <a href="dashboard.php?hal=pemesan/daftarpemesan" class="nav-link">
            <i class="nav-icon fas fa-users"></i>
            <p>Kelola pemesan</p>
          </a>
        </li>

        <!-- pemesanAN -->
        <li class="nav-item">
          <a href="dashboard.php?hal=pemesanan/daftarpemesanan" class="nav-link">
            <i class="nav-icon fas fa-handshake"></i>
            <p>Kelola pemesanan</p>
          </a>
        </li>
        
        <!-- LAPORAN -->
        <li class="nav-item">
          <a href="dashboard.php?hal=laporan/daftarlaporan" class="nav-link">
            <i class="nav-icon fas fa-file-alt"></i>
            <p>Laporan</p>
          </a>
        </li>

      </ul>
    </nav>

  </div>
</aside>
