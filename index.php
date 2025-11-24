<?php
// =======================================================
// File: index.php (root)
// Deskripsi: Routing utama tampilan publik pemesananagedung
// Meniru pola CMSMAHDI namun disesuaikan dengan struktur proyek ini
// =======================================================

// Load config, koneksi, path
require_once __DIR__ . '/includes/path.php';
require_once INCLUDES_PATH . 'konfig.php';
require_once INCLUDES_PATH . 'koneksi.php';

// Mulai session
session_start();

// Ambil parameter ?hal (default = home)
$halaman = isset($_GET['hal']) ? trim($_GET['hal']) : 'home';

// Sanitasi agar tidak bisa traversal file
$halaman = basename(str_replace('.php', '', $halaman));


// =======================================================
//                  ROUTING LANDING
// =======================================================
switch ($halaman) {

    // -----------------------
    // Halaman utama publik
    // -----------------------
    case '':
    case 'home':
        $file_view = VIEWS_PATH . 'landing/home.php';
        break;

    case 'kategori':
        $file_view = VIEWS_PATH . 'landing/kategori.php';
        break;

    case 'detailgedung':
        $file_view = VIEWS_PATH . 'landing/detilgedung.php';
        break;

    case 'tentang':
        $file_view = VIEWS_PATH . 'landing/tentang.php';
        break;

    case 'kontak':
        $file_view = VIEWS_PATH . 'landing/kontak.php';
        break;

    case 'hashbycrypt':
        $file_view = VIEWS_PATH . 'landing/hashbycrypt.php';
        break;


    // ====================================================
    //        FORM LOGIN USER (dari tabel user)
    // ====================================================
    case 'loginuser':
        $file_view = VIEWS_PATH . 'otentikasiuser/loginuser.php';
        break;

    case 'prosesloginuser':
        $file_view = VIEWS_PATH . 'otentikasiuser/prosesloginuser.php';
        break;

    case 'logoutuser':
        $file_view = VIEWS_PATH . 'otentikasiuser/logoutuser.php';
        break;


    // ====================================================
    //      FORM LOGIN pemesan (tabel pemesan)
    // ====================================================
    case 'loginpemesan':
        $file_view = VIEWS_PATH . 'otentikasipemesan/loginpemesan.php';
        break;

    case 'registerpemesan':
        $file_view = VIEWS_PATH . 'otentikasipemesan/registerpemesan.php';
        break;

    case 'prosesregisterpemesan':
        $file_view = VIEWS_PATH . 'otentikasipemesan/prosesregisterpemesan.php';
        break;

    case 'prosesloginpemesan':
        $file_view = VIEWS_PATH . 'otentikasipemesan/prosesloginpemesan.php';
        break;

    case 'logoutpemesan':
        $file_view = VIEWS_PATH . 'otentikasipemesan/logoutpemesan.php';
        break;



    // ====================================================
    // Komentar publik
    // ====================================================
    case 'proseskomentar':
        $file_view = VIEWS_PATH . 'landing/proseskomentar.php';
        break;


    // ====================================================
    // 404 jika tidak ditemukan
    // ====================================================
    default:
        $file_view = VIEWS_PATH . 'landing/404.php';
        break;
}


// =======================================================
//        TEMPLATE LANDING (header → navbar → content)
// =======================================================
include PAGES_PATH . 'landing/header.php';
include PAGES_PATH . 'landing/navbar.php';

// Hero hanya muncul di home
if ($halaman === 'home') {
    include PAGES_PATH . 'landing/hero.php';
}

// Muat konten
if (file_exists($file_view)) {
    include $file_view;
} else {
    include VIEWS_PATH . 'landing/404.php';
}

include PAGES_PATH . 'landing/footer.php';
