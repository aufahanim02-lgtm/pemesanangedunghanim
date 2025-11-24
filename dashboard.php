<?php
// ========================================================
// File : dashboard.php (FINAL untuk aplikasi pemesanangedung)
// ========================================================

require_once __DIR__ . '/includes/path.php';
require_once INCLUDES_PATH . 'konfig.php';
require_once INCLUDES_PATH . 'koneksi.php';

session_start();

// ========================================================
// 1️⃣ Ambil role user yang sedang login
// ========================================================
$role = $_SESSION['role'] ?? '';
$loggedIn = isset($_SESSION['iduser']) || isset($_SESSION['idpemesan']);

// Jika belum login, arahkan ke login pemesan
if (!$loggedIn) {
    header("Location: index.php?hal=otentikasipemesan/loginpemesan");
    exit;
}

// ========================================================
// 2️⃣ Tentukan folder view sesuai role
// ========================================================
switch ($role) {

    case 'pemesan':
        $viewFolder = 'views/pemesan';
        $defaultPage = 'dashboardpemesan';
        break;

    case 'petugas':
        $viewFolder = 'views/user';
        $defaultPage = 'dashboardpetugas';
        break;

    case 'admin': // admin (superuser)
    default:
        $viewFolder = 'views/user';
        $defaultPage = 'dashboardadmin';
        break;
}

// ========================================================
// 3️⃣ Halaman yang diminta
// ========================================================
$hal = $_GET['hal'] ?? $defaultPage;
$halPath = explode('/', $hal);

// ========================================================
// 4️⃣ Proteksi Akses Petugas
// ========================================================
$blockedForPetugas = [
    'user',
    'kategori',
    'asal',
    'gedung',
    'pemesanan',
    'detailpemesanan',
    'laporan'
];

if ($role === 'petugas') {
    $module = $halPath[0] ?? '';
    if (in_array($module, $blockedForPetugas)) {
        header("Location: dashboard.php?hal=notfound");
        exit;
    }
}

// ========================================================
// 5️⃣ Membangun Path File
// ========================================================
if (count($halPath) > 1) {

    $module = $halPath[0];
    $page   = $halPath[1];

    // File target
    $fileCandidate = BASE_PATH . "/{$viewFolder}/{$module}/{$page}.php";

    if (file_exists($fileCandidate)) {
        $file = $fileCandidate;
    } else {

        // fallback module → default list file
        $fallbacks = [
            'user'               => 'user/daftaruser',
            'pemesan'            => 'pemesan/daftarpemesan',
            'gedung'             => 'gedung/daftargedung',
            'kategori'           => 'kategori/daftarkategori',
            'asal'               => 'asal/daftarasal',
            'pemesanan'          => 'pemesanan/daftarpemesanan',
            'detailpemesanan'    => 'detailpemesanan/daftardetail',
            'komentar'           => 'komentar/daftarkomentar',
            'laporan'            => 'laporan/daftarlaporan'
        ];

        if (isset($fallbacks[$module])) {
            $file = BASE_PATH . "/{$viewFolder}/" . $fallbacks[$module] . ".php";
        } else {
            $file = BASE_PATH . "/views/notfound.php";
        }
    }

} else {

    // hal = dashboardadmin / dashboardpemesan / dashboardpetugas
    $simpleFile = BASE_PATH . "/{$viewFolder}/{$hal}.php";

    $file = file_exists($simpleFile)
        ? $simpleFile
        : BASE_PATH . "/views/notfound.php";
}

// ========================================================
// 6️⃣ Jika file view tidak ditemukan
// ========================================================
if (!file_exists($file)) {
    $file = BASE_PATH . "/views/notfound.php";
}

// ========================================================
// 7️⃣ Load View
// ========================================================
include $file;

?>
