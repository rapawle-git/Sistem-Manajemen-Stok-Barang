<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../index.php");
    exit;
}

include "../config/koneksi.php";

$title = "Tambah Barang"; 

if (isset($_POST['simpan'])) {
    $nama     = mysqli_real_escape_string($conn, $_POST['nama_barang']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $harga    = $_POST['harga'];
    $stok     = $_POST['stok'];

    mysqli_query($conn,
        "INSERT INTO barang (nama_barang, kategori, harga, stok)
         VALUES ('$nama', '$kategori', '$harga', '$stok')"
    );

    echo "<script>
            alert('Barang berhasil ditambahkan');
            window.location='index.php';
          </script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?> | Aqilla Cell</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 h-screen overflow-hidden font-sans">

<div class="md:grid md:grid-cols-[16rem_1fr] h-screen overflow-hidden">

    <?php include "../partials/sidebar.php"; ?>

    <div class="flex flex-col h-screen overflow-hidden">

        <?php include "../partials/header.php"; ?>

        <main class="p-6 flex-1 overflow-y-auto flex justify-center items-start">

            <div class="w-full max-w-xl bg-white rounded-2xl shadow-lg overflow-hidden">

                <div class="bg-gradient-to-r from-green-600 to-green-500 px-6 py-4 text-white">
                    <div class="flex items-center gap-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m0 0l-6-6m6 6l6-6" transform="rotate(180 12 12)"/>
                        </svg>
                        <h2 class="text-lg font-semibold">
                            Tambah Data Barang Baru
                        </h2>
                    </div>
                    <p class="text-sm text-green-100 mt-1">
                        Masukkan detail barang baru ke dalam katalog sistem
                    </p>
                </div>

                <form method="POST" class="p-6 space-y-5">

                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">Nama Barang</label>
                        <input type="text" name="nama_barang" required
                               placeholder="Contoh: Casing Samsung A14"
                               class="w-full border rounded-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">Kategori</label>
                        <select name="kategori" required
                                class="w-full border rounded-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-green-500">
                            <option value="">-- Pilih Kategori --</option>
                            <option value="Casing">Casing</option>
                            <option value="Casing Samsung">Casing Samsung</option>
                            <option value="TG Samsung">TG Samsung</option>
                            <option value="Kabel USB">Kabel Data</option>
                            <option value="Charger">Charger</option>
                            <option value="Headset">Headset</option>
                            <option value="Tempered Glass">Tempered Glass</option>
                            <option value="Aksesoris Lainnya">Aksesoris Lainnya</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">Harga Jual</label>
                        <input type="number" name="harga" required min="0"
                               placeholder="Contoh: 25000"
                               class="w-full border rounded-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">Stok Awal</label>
                        <input type="number" name="stok" required min="0"
                               placeholder="Contoh: 10"
                               class="w-full border rounded-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>

                    <div class="flex gap-3 pt-2">
                        <button type="submit" name="simpan"
                                class="flex-1 bg-green-600 text-white py-2.5 rounded-lg font-medium hover:bg-green-700 transition">
                            Simpan Barang
                        </button>

                        <a href="index.php"
                           class="flex-1 text-center py-2.5 rounded-lg border border-gray-300 hover:bg-gray-100 transition">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
            
            <div class="h-10"></div>
        </main>

        <?php include "../partials/footer.php"; ?>
    </div>
</div>

</body>
</html>