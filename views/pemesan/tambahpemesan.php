<?php
// ============================================================
// File: views/pemesanan/tambahpemesanan.php
// Deskripsi: Form tambah pemesanan gedung
// ============================================================

session_start();
require_once __DIR__ . '/../../includes/path.php';
require_once INCLUDES_PATH . 'koneksi.php';

// Cek login user
if (!isset($_SESSION['iduser'])) {
    header("Location: ?hal=login");
    exit;
}

$iduser = $_SESSION['iduser'];

// Ambil daftar gedung
$sql = "SELECT g.idgedung, g.namagedung, g.kapasitas, g.harga, g.fasilitas, g.foto, k.namakategori
        FROM gedung g
        JOIN kategori k ON g.idkategori = k.idkategori
        ORDER BY g.namagedung ASC";

$stmt = $koneksi->prepare($sql);
$stmt->execute();
$gedung_list = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

?>

<?php include PAGES_PATH . 'peminjam/header.php'; ?>

<div class="container mt-4">
    <h2>Tambah Pemesanan Gedung</h2>

    <form action="?hal=prosespemesanan" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="iduser" value="<?= htmlspecialchars($iduser) ?>">

        <!-- Pilih Gedung -->
        <div class="mb-3">
            <label class="form-label">Pilih Gedung</label>
            <select name="idgedung" id="idgedung" class="form-select" required>
                <option value="" disabled selected>-- Pilih Gedung --</option>
                <?php foreach($gedung_list as $g): ?>
                    <option value="<?= $g['idgedung'] ?>" data-harga="<?= $g['harga'] ?>">
                        <?= htmlspecialchars($g['namagedung']) ?> 
                        (Kategori: <?= htmlspecialchars($g['namakategori']) ?> - Kapasitas: <?= $g['kapasitas'] ?> orang)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Tanggal Sewa -->
        <div class="mb-3">
            <label for="tanggalsewa" class="form-label">Tanggal Sewa</label>
            <input type="date" name="tanggalsewa" id="tanggalsewa" 
                   class="form-control" required value="<?= date('Y-m-d') ?>">
        </div>

        <!-- Waktu -->
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Waktu Mulai</label>
                <input type="time" name="waktumulai" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Waktu Selesai</label>
                <input type="time" name="waktuselesai" class="form-control" required>
            </div>
        </div>

        <!-- Keperluan -->
        <div class="mb-3">
            <label class="form-label">Keperluan / Acara</label>
            <input type="text" name="keperluan" class="form-control" placeholder="Contoh: Pernikahan, Seminar, Wisuda" required>
        </div>

        <!-- Harga Gedung -->
        <div class="mb-3">
            <label class="form-label">Harga Gedung</label>
            <input type="text" id="harga" name="harga" class="form-control" readonly placeholder="Pilih gedung terlebih dahulu">
        </div>

        <!-- Total Harga -->
        <div class="mb-3">
            <label class="form-label">Total Harga</label>
            <input type="text" id="totalharga" name="totalharga" class="form-control" readonly>
            <small>Otomatis sama seperti harga gedung (1 hari sewa)</small>
        </div>

        <!-- Jumlah Bayar -->
        <div class="mb-3">
            <label class="form-label">Jumlah Bayar</label>
            <input type="number" class="form-control" name="jumlahbayar" placeholder="Masukkan jumlah bayar jika ada" min="0">
        </div>

        <!-- Metode Bayar -->
        <div class="mb-3">
            <label class="form-label">Metode Pembayaran</label>
            <select name="metodebayar" class="form-select" required>
                <option value="" disabled selected>-- Pilih Metode --</option>
                <option value="transfer">Transfer Bank</option>
                <option value="cash">Cash</option>
                <option value="qris">QRIS</option>
            </select>
        </div>

        <!-- Bukti Pembayaran (Opsional) -->
        <div class="mb-3">
            <label class="form-label">Upload Bukti Pembayaran (Opsional)</label>
            <input type="file" name="bukti" class="form-control" accept="image/*">
        </div>

        <!-- Tombol -->
        <button type="submit" class="btn btn-primary">Pesan Sekarang</button>
        <a href="?hal=dashboard" class="btn btn-secondary">Batal</a>
    </form>
</div>

<script>
// Auto isi harga dari gedung yang dipilih
document.getElementById('idgedung').addEventListener('change', function () {
    let harga = this.options[this.selectedIndex].getAttribute('data-harga');
    document.getElementById('harga').value = harga;
    document.getElementById('totalharga').value = harga;
});
</script>

<?php include PAGES_PATH . 'peminjam/footer.php'; ?>
