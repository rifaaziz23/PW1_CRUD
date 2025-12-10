<?php

class Inventaris {
    private $sessionKey = 'dataProduk_inventaris'; // Kunci untuk session

    public function __construct() {
        // Cek jika data sudah ada di session
        if (!isset($_SESSION[$this->sessionKey])) {
            // Data awal jika belum ada di session
            $dataAwal = [
                [
                    "id" => 1,
                    "nama_barang" => "NVIDIA RTX 4060",
                    "kategori" => "GPU",
                    "harga" => 5500000,
                    "stok" => 5,
                    "gambar" => "https://asset.msi.com/resize/image/global/product/product_1689728820bee4166c12b53c656c39ab1b81888843.png62405b38c58fe0f07fcef2367d8a9ba1/1024.png"
                ],
                [
                    "id" => 2,
                    "nama_barang" => "Intel Core i5-13600K",
                    "kategori" => "CPU",
                    "harga" => 4800000,
                    "stok" => 10,
                    "gambar" => "https://kkomputer.com/7079/intel-core-i5-13600k-51-ghz-14c20t-lga-1700-rl.jpg"
                ],
                [
                    "id" => 3,
                    "nama_barang" => "Logitech G Pro X",
                    "kategori" => "Peripheral",
                    "harga" => 1800000,
                    "stok" => 15,
                    "gambar" => "https://resource.logitechg.com/w_692,c_lpad,ar_4:3,q_auto,f_auto,dpr_1.0/d_transparent.gif/content/dam/gaming/en/products/pro-x-2-lightspeed/gallery/gallery-1-pro-x-2-lightspeed-gaming-headset-black.png?v=1"
                ],
                [
                    "id" => 4,
                    "nama_barang" => "Samsung 980 Pro 1TB",
                    "kategori" => "Storage",
                    "harga" => 1500000,
                    "stok" => 20,
                    "gambar" => "https://www.static-src.com/wcsstore/Indraprastha/images/catalog/full//catalog-image/107/MTA-97691237/samsung_ssd-samsung-980-pro-1tb-pcie-4-0-nvme_full02.jpg"
                ],
                [
                    "id" => 5,
                    "nama_barang" => "Corsair Vengeance 32GB",
                    "kategori" => "RAM",
                    "harga" => 1200000,
                    "stok" => 8,
                    "gambar" => "https://assets.corsair.com/image/upload/c_pad,q_auto,h_1024,w_1024,f_auto/products/Memory/vengeance-rgb-ddr5-blk-config/Gallery/Vengeance-RGB-DDR5-2UP-BLACK_01.webp"
                ]
            ];
            $_SESSION[$this->sessionKey] = $dataAwal;
        }
    }
    
    // Metode untuk mendapatkan seluruh data produk
    public function tampilData() {
        return $_SESSION[$this->sessionKey];
    }
    
    // Metode untuk mencari data berdasarkan ID
    public function getDataById($id) {
        $data = $this->tampilData();
        foreach ($data as $barang) {
            if ($barang['id'] == $id) {
                return $barang;
            }
        }
        return null;
    }

    // Metode untuk menambah data
    public function tambahData($nama_barang, $kategori, $harga, $stok, $gambar) {
        $data = $this->tampilData();
        // Mencari ID terbesar untuk ID baru
        $newId = empty($data) ? 1 : max(array_column($data, 'id')) + 1;

        $newData = [
            "id" => $newId,
            "nama_barang" => $nama_barang,
            "kategori" => $kategori,
            "harga" => (int)$harga,
            "stok" => (int)$stok,
            "gambar" => $gambar
        ];

        $data[] = $newData;
        $_SESSION[$this->sessionKey] = $data;
        return true;
    }

    // Metode untuk mengubah data
    public function ubahData($id, $nama_barang, $kategori, $harga, $stok, $gambar) {
        $data = $this->tampilData();
        foreach ($data as $key => $barang) {
            if ($barang['id'] == $id) {
                $data[$key]['nama_barang'] = $nama_barang;
                $data[$key]['kategori'] = $kategori;
                $data[$key]['harga'] = (int)$harga;
                $data[$key]['stok'] = (int)$stok;
                $data[$key]['gambar'] = $gambar;
                $_SESSION[$this->sessionKey] = $data;
                return true;
            }
        }
        return false;
    }

    // Metode untuk menghapus data
    public function hapusData($id) {
        $data = $this->tampilData();
        foreach ($data as $key => $barang) {
            if ($barang['id'] == $id) {
                unset($data[$key]); // Hapus elemen dari array
                $_SESSION[$this->sessionKey] = array_values($data); // Atur ulang kunci array
                return true;
            }
        }
        return false;
    }
}

// Mulai sesi
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>