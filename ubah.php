<?php
require_once 'Inventaris.php';

$toko = new Inventaris();
$pesanError = '';
$barang = null;
$id = 0;

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $barang = $toko->getDataById($id);

    if (!$barang) {
        // Jika ID tidak ditemukan, redirect kembali
        $_SESSION['pesan'] = "❌ Data dengan ID **{$id}** tidak ditemukan.";
        header("Location: index.php");
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = (int)$_POST['id'];
    
    // Validasi sederhana
    if (empty($_POST['nama_barang']) || empty($_POST['kategori']) || empty($_POST['harga']) || empty($_POST['stok']) || empty($_POST['gambar'])) {
        $pesanError = "⚠️ Semua kolom wajib diisi.";
    } else {
        $nama_barang = htmlspecialchars($_POST['nama_barang']);
        $kategori = htmlspecialchars($_POST['kategori']);
        $harga = (int)$_POST['harga'];
        $stok = (int)$_POST['stok'];
        $gambar = filter_var($_POST['gambar'], FILTER_SANITIZE_URL);
        
        if ($toko->ubahData($id, $nama_barang, $kategori, $harga, $stok, $gambar)) {
            // Set pesan sukses dan redirect
            $_SESSION['pesan'] = "✅ Berhasil mengubah data produk **{$nama_barang}**.";
            header("Location: index.php");
            exit;
        } else {
            $pesanError = "❌ Gagal mengubah data.";
            // Muat ulang data barang setelah gagal submit untuk mengisi ulang form
            $barang = $toko->getDataById($id);
        }
    }
}

// Data yang akan digunakan untuk mengisi form (dari GET atau setelah gagal POST)
$form_data = $barang;
if (isset($_POST) && !empty($pesanError)) {
    // Jika ada error, gunakan data POST untuk form
    $form_data = array_merge($barang, $_POST);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Ubah Inventaris</title>
</head>
<body>
    <div class="container">
        <h1>✏️ Ubah Produk: <?= $form_data['nama_barang'] ?? 'ID Tidak Ditemukan' ?></h1>
        <a href="index.php" class="btn btn-kembali">← Kembali ke Inventaris</a>
        <hr>

        <?php if ($pesanError): ?>
            <div class="notifikasi error"><?= $pesanError ?></div>
        <?php endif; ?>

        <?php if ($form_data): ?>
        <form method="POST" action="ubah.php">
            <input type="hidden" name="id" value="<?= $form_data['id'] ?>">
            
            <div class="form-group">
                <label for="nama_barang">Nama Barang:</label>
                <input type="text" id="nama_barang" name="nama_barang" required value="<?= htmlspecialchars($form_data['nama_barang']) ?>">
            </div>
            
            <div class="form-group">
                <label for="kategori">Kategori:</label>
                <input type="text" id="kategori" name="kategori" required value="<?= htmlspecialchars($form_data['kategori']) ?>">
            </div>
            
            <div class="form-group">
                <label for="harga">Harga (Rp):</label>
                <input type="number" id="harga" name="harga" required min="1" value="<?= htmlspecialchars($form_data['harga']) ?>">
            </div>
            
            <div class="form-group">
                <label for="stok">Stok:</label>
                <input type="number" id="stok" name="stok" required min="0" value="<?= htmlspecialchars($form_data['stok']) ?>">
            </div>
            
            <div class="form-group">
                <label for="gambar">URL Gambar:</label>
                <input type="url" id="gambar" name="gambar" required value="<?= htmlspecialchars($form_data['gambar']) ?>">
            </div>
            
            <button type="submit" class="btn btn-submit">Simpan Perubahan</button>
        </form>
        <?php endif; ?>
    </div>
</body>
</html>