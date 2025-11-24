<?php
// =====================================================
// File: views/landing/tentang.php
// Deskripsi: Halaman tentang sistem pemesanan gedung
// =====================================================
?>

<div class="container-fluid my-4 px-4">
  <div class="row justify-content-center">

    <!-- Konten utama -->
    <div class="col-lg-10">
      <h3 class="mb-4 border-bottom pb-2">Tentang Sistem Pemesanan Gedung</h3>

      <div class="card shadow-sm mb-3">
        <div class="card-body">
          <p>
            Selamat datang di portal <strong>Pemesanan Gedung</strong>.  
            Aplikasi ini dirancang untuk memudahkan proses pemesanan, pengelolaan jadwal,
            dan pencatatan penggunaan gedung di lingkungan instansi atau lembaga.
          </p>

          <p>
            Dengan sistem ini, pengguna dapat melakukan pemesanan gedung secara online,
            mengecek ketersediaan jadwal, serta memantau status pemesanan dengan mudah.
          </p>

          <p><strong>Fitur Utama:</strong></p>
          <ul>
            <li>Daftar gedung lengkap beserta fasilitasnya</li>
            <li>Pemesanan gedung dengan pengecekan jadwal otomatis</li>
            <li>Riwayat pemesanan dan status persetujuan</li>
            <li>Halaman publik untuk melihat informasi gedung dan agenda</li>
            <li>Sistem login untuk pemesan dan admin</li>
            <li>Manajemen data gedung, fasilitas, jadwal, dan pemesan</li>
          </ul>

          <p>
            Sistem ini terus dikembangkan untuk memberikan kemudahan dan efisiensi
            dalam pengelolaan fasilitas gedung.
          </p>
        </div>
      </div>
    </div>

    <!-- Sidebar kanan -->
    <div class="col-lg-2">
      <?php 
      $sidebarFile = PAGES_PATH . 'landing/sidebar-right.php';
      if (file_exists($sidebarFile)) {
          include $sidebarFile;
      } else {
          echo '<div class="text-muted small">Sidebar kanan belum tersedia.</div>';
      }
      ?>
    </div>

  </div>
</div>
