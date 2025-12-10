<?php
require_once 'Inventaris.php';

$toko = new Inventaris();
$pesanError = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validasi sederhana
    if (empty($_POST['nama_barang']) || empty($_POST['kategori']) || empty($_POST['harga']) || empty($_POST['stok']) || empty($_POST['gambar'])) {
        $pesanError = "⚠️ Semua kolom wajib diisi.";
    } else {
        $nama_barang = htmlspecialchars($_POST['nama_barang']);
        $kategori = htmlspecialchars($_POST['kategori']);
        $harga = (int)$_POST['harga'];
        $stok = (int)$_POST['stok'];
        $gambar = filter_var($_POST['gambar'], FILTER_SANITIZE_URL);
        
        if ($toko->tambahData($nama_barang, $kategori, $harga, $stok, $gambar)) {
            // Set pesan sukses dan redirect
            $_SESSION['pesan'] = "✅ Berhasil menambahkan produk **{$nama_barang}**.";
            header("Location: index.php");
            exit;
        } else {
            $pesanError = "❌ Gagal menambahkan data.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Tambah Inventaris</title>
</head>
<body>
    <div class="container">
        <h1>➕ Tambah Produk Baru</h1>
        <a href="index.php" class="btn btn-kembali">← Kembali ke Inventaris</a>
        <hr>

        <?php if ($pesanError): ?>
            <div class="notifikasi error"><?= $pesanError ?></div>
        <?php endif; ?>

        <form method="POST" action="tambah.php">
            <div class="form-group">
                <label for="nama_barang">Nama Barang:</label>
                <input type="text" id="nama_barang" name="nama_barang" required value="<?= $_POST['nama_barang'] ?? '' ?>">
            </div>
            
            <div class="form-group">
                <label for="kategori">Kategori:</label>
                <input type="text" id="kategori" name="kategori" required value="<?= $_POST['kategori'] ?? '' ?>">
            </div>
            
            <div class="form-group">
                <label for="harga">Harga (Rp):</label>
                <input type="number" id="harga" name="harga" required min="1" value="<?= $_POST['harga'] ?? '' ?>">
            </div>
            
            <div class="form-group">
                <label for="stok">Stok:</label>
                <input type="number" id="stok" name="stok" required min="0" value="<?= $_POST['stok'] ?? '' ?>">
            </div>
            
            <div class="form-group">
                <label for="gambar">URL Gambar:</label>
                <input type="url" id="gambar" name="gambar" required value="<?= $_POST['gambar'] ?? '' ?>">
            </div>
            
            <button type="submit" class="btn btn-submit">Simpan Produk</button>
        </form>
    </div>
</body>
</html>