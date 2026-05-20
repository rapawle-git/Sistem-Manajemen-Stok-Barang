<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../index.php");
    exit;
}

include "../config/koneksi.php";

/* ================= VALIDASI ID ================= */
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<script>alert('ID barang tidak valid');window.location='index.php';</script>";
    exit;
}

$id = (int) $_GET['id'];

/* ================= AMBIL DATA ================= */
$data = mysqli_query($conn, "SELECT * FROM barang WHERE id = $id");
$b = mysqli_fetch_assoc($data);

if (!$b) {
    echo "<script>alert('Data barang tidak ditemukan');window.location='index.php';</script>";
    exit;
}

/* ================= PROSES UPDATE ================= */
if (isset($_POST['update'])) {

    $nama     = mysqli_real_escape_string($conn, $_POST['nama_barang']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $harga    = (int) $_POST['harga'];
    $stok     = (int) $_POST['stok'];

    if ($harga < 0 || $stok < 0) {
        echo "<script>alert('Harga dan stok tidak boleh negatif');history.back();</script>";
        exit;
    }

    mysqli_query($conn,
        "UPDATE barang SET
            nama_barang = '$nama',
            kategori    = '$kategori',
            harga       = $harga,
            stok        = $stok
         WHERE id = $id"
    );

    echo "<script>
            alert('Barang berhasil diupdate');
            window.location='index.php';
          </script>";
    exit;
}

// Judul header
$title = "Edit Barang";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?> | Aqilla Cell</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 h-screen overflow-hidden">

<div class="md:grid md:grid-cols-[16rem_1fr] h-screen overflow-hidden">

    <?php include "../partials/sidebar.php"; ?>

    <div class="flex flex-col h-screen overflow-hidden">

        <?php include "../partials/header.php"; ?>

        <main class="flex-1 p-6 overflow-y-auto flex justify-center items-start">

            <div class="w-full max-w-xl bg-white rounded-2xl shadow-lg overflow-hidden">
                
                <div class="bg-gradient-to-r from-yellow-500 to-orange-400 px-6 py-4 text-white">
                    <div class="flex items-center gap-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        <h2 class="text-lg font-semibold">
                            Edit Data Barang
                        </h2>
                    </div>
                    <p class="text-sm text-yellow-50 mt-1">
                        Perbarui informasi produk yang tersedia di katalog
                    </p>
                </div>

                <form method="POST" class="p-6 space-y-5">

                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">
                            Nama Barang
                        </label>
                        <input type="text" name="nama_barang"
                               value="<?= htmlspecialchars($b['nama_barang']) ?>"
                               required
                               class="w-full border rounded-lg px-3 py-2.5 
                                      focus:outline-none focus:ring-2 focus:ring-yellow-400">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">
                            Kategori
                        </label>
                        <select name="kategori"
                                class="w-full border rounded-lg px-3 py-2.5 
                                       focus:outline-none focus:ring-2 focus:ring-yellow-400">
                            <?php
                            $kategoriList = [
                                'Casing',
                                'Casing Samsung',
                                'Kabel USB',
                                'Charger',
                                'Headset',
                                'TG Samsung',
                                'Tempered Glass',
                                'Aksesoris Lainnya'
                            ];
                            foreach ($kategoriList as $k) {
                                $selected = ($b['kategori'] == $k) ? 'selected' : '';
                                echo "<option $selected>$k</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">
                            Harga Jual
                        </label>
                        <input type="number" name="harga" min="0"
                               value="<?= $b['harga'] ?>"
                               required
                               class="w-full border rounded-lg px-3 py-2.5 
                                      focus:outline-none focus:ring-2 focus:ring-yellow-400">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">
                            Stok Tersedia
                        </label>
                        <input type="number" name="stok" min="0"
                               value="<?= $b['stok'] ?>"
                               required
                               class="w-full border rounded-lg px-3 py-2.5 
                                      focus:outline-none focus:ring-2 focus:ring-yellow-400">
                    </div>

                    <div class="flex gap-3 pt-2">
                        <button type="submit" name="update"
                                class="flex-1 bg-yellow-500 text-white py-2.5 rounded-lg 
                                       font-semibold hover:bg-yellow-600 transition shadow-md">
                            Simpan Perubahan
                        </button>

                        <a href="index.php"
                           class="flex-1 text-center py-2.5 rounded-lg border border-gray-300 
                                  hover:bg-gray-100 transition font-medium text-gray-600">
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