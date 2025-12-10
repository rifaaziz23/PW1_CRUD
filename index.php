<?php
require_once 'Inventaris.php';

$toko = new Inventaris();

// Logika Hapus Data
if (isset($_GET['action']) && $_GET['action'] == 'hapus' && isset($_GET['id'])) {
    $id_hapus = (int)$_GET['id'];
    $nama_barang = $toko->getDataById($id_hapus)['nama_barang'] ?? 'Barang';
    if ($toko->hapusData($id_hapus)) {
        // Set pesan sukses
        $_SESSION['pesan'] = "✅ Berhasil menghapus **{$nama_barang}**.";
    } else {
        // Set pesan gagal
        $_SESSION['pesan'] = "❌ Gagal menghapus data. ID tidak ditemukan.";
    }
    // Redirect untuk menghilangkan parameter GET dan menghindari resubmission
    header("Location: index.php");
    exit;
}

$listBarang = $toko->tampilData();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Inventaris Hardware</title>
    <script>
        // Fungsi untuk konfirmasi hapus dengan pop-up
        function konfirmasiHapus(id, nama) {
            if (confirm(`⚠️ Apakah Anda yakin ingin menghapus produk:\n"${nama}"?`)) {
                window.location.href = `index.php?action=hapus&id=${id}`;
            }
        }
        
        // Menghilangkan pesan setelah beberapa detik
        document.addEventListener('DOMContentLoaded', () => {
            const pesan = document.getElementById('pesan');
            if (pesan) {
                setTimeout(() => {
                    pesan.style.display = 'none';
                }, 5000);
            }
        });
    </script>
</head>
<body>
    <div class="container">
        <h1>Data Inventaris Hardware 🖥️</h1>
        
        <div class="header-aksi">
            <a href="tambah.php" class="btn btn-tambah">➕ Tambah Data Baru</a>
        </div>

        <?php
        // Menampilkan pesan dari session
        if (isset($_SESSION['pesan'])) {
            $pesan = $_SESSION['pesan'];
            echo "<div id='pesan' class='notifikasi'>{$pesan}</div>";
            unset($_SESSION['pesan']); // Hapus pesan dari session setelah ditampilkan
        }
        ?>

        <div class="grid-container">
            <?php
            if (empty($listBarang)) {
                echo "<p style='grid-column: 1 / -1; text-align: center;'>Inventaris kosong. Silakan tambahkan data baru.</p>";
            } else {
                foreach ($listBarang as $barang) {
            ?>
                    <div class="card">
                        <img src="<?= $barang['gambar']; ?>" alt="<?= $barang['nama_barang']; ?>">
                        <div class="card-body">
                            <div>
                                <span class="card-category"><?= $barang['kategori']; ?></span>
                                <h3 class="card-title"><?= $barang['nama_barang']; ?></h3>
                            </div>
                            
                            <div class="card-footer">
                                <span class="price">Rp <?= number_format($barang['harga'], 0, ',', '.'); ?></span>
                                <span class="stock">Stok: <?= $barang['stok']; ?></span>
                            </div>

                            <div class="card-aksi">
                                <a href="ubah.php?id=<?= $barang['id']; ?>" class="btn btn-ubah">✏️ Ubah</a>
                                <button onclick="konfirmasiHapus(<?= $barang['id']; ?>, '<?= addslashes($barang['nama_barang']); ?>')" class="btn btn-hapus">🗑️ Hapus</button>
                            </div>
                        </div>
                    </div>
            <?php 
                }
            }
            ?>
        </div>
    </div>
</body>
</html>