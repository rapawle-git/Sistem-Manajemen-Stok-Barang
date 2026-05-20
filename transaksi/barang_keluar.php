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

    $cek = mysqli_query($conn, "SELECT stok FROM barang WHERE id = $id_barang");
    $data = mysqli_fetch_assoc($cek);

    if (!$data || $jumlah > $data['stok']) {
        echo "<script>alert('Stok tidak mencukupi');history.back();</script>";
        exit;
    }

    mysqli_query($conn,
        "INSERT INTO barang_keluar (id_barang, jumlah, tanggal)
         VALUES ($id_barang, $jumlah, CURDATE())"
    );

    mysqli_query($conn,
        "UPDATE barang SET stok = stok - $jumlah WHERE id = $id_barang"
    );

    echo "<script>
            alert('Barang keluar berhasil disimpan');
            window.location='../barang/index.php';
          </script>";
    exit;
}

/* ================= DATA BARANG ================= */
$barang = mysqli_query($conn, "SELECT * FROM barang");

$title = "Barang Keluar";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Barang Keluar | Aqilla Cell</title>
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
            <div class="bg-gradient-to-r from-red-600 to-red-500 px-6 py-4 text-white">
                <div class="flex items-center gap-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M12 20V4m0 0l6 6m-6-6l-6 6"/>
                    </svg>
                    <h2 class="text-lg font-semibold">
                        Transaksi Barang Keluar
                    </h2>
                </div>
                <p class="text-sm text-red-100 mt-1">
                    Mengurangi stok barang dari sistem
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
                                   focus:outline-none focus:ring-2 focus:ring-red-500">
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
                        Jumlah Keluar
                    </label>
                    <input type="number" name="jumlah" min="1" required
                           placeholder="Masukkan jumlah barang"
                           class="w-full border rounded-lg px-3 py-2.5
                                  focus:outline-none focus:ring-2 focus:ring-red-500">
                </div>

                <!-- TOMBOL -->
                <div class="flex gap-3 pt-2">
                    <button type="submit" name="simpan"
                            class="flex-1 bg-red-600 text-white py-2.5 rounded-lg
                                   font-medium hover:bg-red-700 transition">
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
