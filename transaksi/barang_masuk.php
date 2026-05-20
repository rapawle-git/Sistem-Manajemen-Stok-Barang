<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../index.php");
    exit;
}

include "../config/koneksi.php";

/* ================= PROSES SIMPAN ================= */
if (isset($_POST['simpan'])) {

    if (empty($_POST['id_barang']) || empty($_POST['jumlah'])) {
        echo "<script>alert('Data belum lengkap');history.back();</script>";
        exit;
    }

    $id_barang = (int) $_POST['id_barang'];
    $jumlah    = (int) $_POST['jumlah'];

    if ($jumlah <= 0) {
        echo "<script>alert('Jumlah harus lebih dari 0');history.back();</script>";
        exit;
    }

    mysqli_query($conn,
        "INSERT INTO barang_masuk (id_barang, jumlah, tanggal)
         VALUES ($id_barang, $jumlah, CURDATE())"
    );

    mysqli_query($conn,
        "UPDATE barang SET stok = stok + $jumlah WHERE id = $id_barang"
    );

    echo "<script>
            alert('Barang masuk berhasil disimpan');
            window.location='../barang/index.php';
          </script>";
    exit;
}

/* ================= DATA BARANG ================= */
$barang = mysqli_query($conn, "SELECT * FROM barang");

$title = "Barang Masuk";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Barang Masuk | Aqilla Cell</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gray-100 min-h-screen flex">

<!-- SIDEBAR -->
<?php include "../partials/sidebar.php"; ?>

<!-- MAIN -->
<div class="flex-1 flex flex-col min-h-screen">

    <!-- HEADER -->
    <?php include "../partials/header.php"; ?>

    <!-- CONTENT -->
    <main class="p-6 flex justify-center items-start">

        <div class="w-full max-w-xl bg-white rounded-2xl shadow-lg overflow-hidden">

            <!-- CARD HEADER -->
            <div class="bg-gradient-to-r from-green-600 to-green-500 px-6 py-4 text-white">
                <div class="flex items-center gap-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M12 4v16m0 0l-6-6m6 6l6-6"/>
                    </svg>
                    <h2 class="text-lg font-semibold">
                        Transaksi Barang Masuk
                    </h2>
                </div>
                <p class="text-sm text-green-100 mt-1">
                    Tambahkan stok barang ke sistem
                </p>
            </div>

            <!-- CARD BODY -->
            <form method="POST" class="p-6 space-y-5">

                <!-- PILIH BARANG -->
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">
                        Nama Barang
                    </label>
                    <select name="id_barang" required
                            class="w-full border rounded-lg px-3 py-2.5
                                   focus:outline-none focus:ring-2 focus:ring-green-500">
                        <option value="">-- Pilih Barang --</option>
                        <?php while ($b = mysqli_fetch_assoc($barang)) { ?>
                            <option value="<?= $b['id'] ?>">
                                <?= htmlspecialchars($b['nama_barang']) ?>
                                (stok: <?= $b['stok'] ?>)
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <!-- JUMLAH -->
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">
                        Jumlah Masuk
                    </label>
                    <input type="number" name="jumlah" min="1" required
                           placeholder="Masukkan jumlah barang"
                           class="w-full border rounded-lg px-3 py-2.5
                                  focus:outline-none focus:ring-2 focus:ring-green-500">
                </div>

                <!-- TOMBOL -->
                <div class="flex gap-3 pt-2">
                    <button type="submit" name="simpan"
                            class="flex-1 bg-green-600 text-white py-2.5 rounded-lg
                                   font-medium hover:bg-green-700 transition">
                        Simpan
                    </button>

                    <a href="../barang/index.php"
                       class="flex-1 text-center py-2.5 rounded-lg
                              border border-gray-300
                              hover:bg-gray-100 transition">
                        Batal
                    </a>
                </div>

            </form>

        </div>

    </main>

    <?php include "../partials/footer.php"; ?>

</div>

</body>
</html>
