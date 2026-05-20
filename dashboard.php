<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

include "config/koneksi.php";

/* ================= STATISTIK ================= */
$total_barang = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM barang"))['total'];
$total_stok = mysqli_fetch_assoc(mysqli_query($conn, "SELECT IFNULL(SUM(stok),0) AS total FROM barang"))['total'];
$barang_masuk_hari_ini = mysqli_fetch_assoc(mysqli_query($conn, "SELECT IFNULL(SUM(jumlah),0) AS total FROM barang_masuk WHERE tanggal = CURDATE()"))['total'];
$barang_keluar_hari_ini = mysqli_fetch_assoc(mysqli_query($conn, "SELECT IFNULL(SUM(jumlah),0) AS total FROM barang_keluar WHERE tanggal = CURDATE()"))['total'];

/* ================= DATA GRAFIK ================= */
$nama_barang = [];
$stok_barang = [];
$q = mysqli_query($conn, "SELECT nama_barang, stok FROM barang");
while ($row = mysqli_fetch_assoc($q)) {
    $nama_barang[] = $row['nama_barang'];
    $stok_barang[] = $row['stok'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Aqilla Cell</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-100 h-screen overflow-hidden">

<div class="md:grid md:grid-cols-[16rem_1fr] h-screen w-full">

    <?php include "partials/sidebar.php"; ?>

    <div class="flex flex-col h-screen overflow-hidden">
        
        <?php include "partials/header.php"; ?>

        <main class="flex-1 overflow-y-auto p-4 md:p-6 shadow-inner">

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white p-5 rounded-xl shadow border-l-4 border-blue-500">
                    <p class="text-sm text-gray-500 font-semibold uppercase">Total Jenis Barang</p>
                    <h2 class="text-3xl font-bold text-gray-800"><?= $total_barang ?></h2>
                </div>

                <div class="bg-white p-5 rounded-xl shadow border-l-4 border-green-500">
                    <p class="text-sm text-gray-500 font-semibold uppercase">Total Stok</p>
                    <h2 class="text-3xl font-bold text-gray-800"><?= $total_stok ?></h2>
                </div>

                <div class="bg-white p-5 rounded-xl shadow border-l-4 border-indigo-500">
                    <p class="text-sm text-gray-500 font-semibold uppercase">Masuk Hari Ini</p>
                    <h2 class="text-3xl font-bold text-gray-800"><?= $barang_masuk_hari_ini ?></h2>
                </div>

                <div class="bg-white p-5 rounded-xl shadow border-l-4 border-red-500">
                    <p class="text-sm text-gray-500 font-semibold uppercase">Keluar Hari Ini</p>
                    <h2 class="text-3xl font-bold text-gray-800"><?= $barang_keluar_hari_ini ?></h2>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <div class="bg-white p-6 rounded-xl shadow">
                    <h3 class="font-bold text-gray-700 mb-4">Grafik Stok Barang</h3>
                    <div class="h-64">
                        <canvas id="stokChart"></canvas>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-xl shadow flex flex-col items-center">
                    <h3 class="font-bold text-gray-700 mb-4 w-full">Transaksi Hari Ini</h3>
                    <div class="w-full max-w-[280px]">
                        <canvas id="transaksiChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="h-10"></div>

        </main>

        <?php include "partials/footer.php"; ?>
    </div>
</div>

<script>
// Logic Chart JS
new Chart(document.getElementById('stokChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($nama_barang) ?>,
        datasets: [{
            data: <?= json_encode($stok_barang) ?>,
            backgroundColor: '#3b82f6',
            borderRadius: 5
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            x: { ticks: { display: false }, grid: { display: false } },
            y: { beginAtZero: true, grid: { color: '#f3f4f6' } }
        }
    }
});

new Chart(document.getElementById('transaksiChart'), {
    type: 'doughnut',
    data: {
        labels: ['Masuk', 'Keluar'],
        datasets: [{
            data: [<?= $barang_masuk_hari_ini ?>, <?= $barang_keluar_hari_ini ?>],
            backgroundColor: ['#22c55e', '#ef4444'],
            borderWidth: 0
        }]
    },
    options: {
        responsive: true,
        cutout: '75%',
        plugins: { 
            legend: { position: 'bottom', labels: { padding: 20, usePointStyle: true } } 
        }
    }
});
</script>

</body>
</html>