<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../index.php");
    exit;
}

include "../config/koneksi.php";

/* PAGINATION */
$limit = 10;
$page  = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page  = ($page < 1) ? 1 : $page;
$offset = ($page - 1) * $limit;

/* FILTER KATEGORI & PENCARIAN */
$kategori = isset($_GET['kategori']) ? $_GET['kategori'] : "";
$keyword  = isset($_GET['cari']) ? $_GET['cari'] : "";

$kategoriList = mysqli_query($conn, "SELECT DISTINCT kategori FROM barang ORDER BY kategori ASC");

/* LOGIKA WHERE */
$whereClause = [];
if ($kategori != "") {
    $kategori_safe = mysqli_real_escape_string($conn, $kategori);
    $whereClause[] = "kategori = '$kategori_safe'";
}
if ($keyword != "") {
    $keyword_safe = mysqli_real_escape_string($conn, $keyword);
    $whereClause[] = "nama_barang LIKE '%$keyword_safe%'";
}

$where = "";
if (count($whereClause) > 0) {
    $where = "WHERE " . implode(" AND ", $whereClause);
}

/* TOTAL DATA */
$totalDataQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM barang $where");
$totalData = mysqli_fetch_assoc($totalDataQuery)['total'];
$totalPage = ceil($totalData / $limit);

/* DATA BARANG */
$data = mysqli_query($conn, "SELECT * FROM barang $where ORDER BY kategori ASC, nama_barang ASC LIMIT $limit OFFSET $offset");

$title = "Data Barang";
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Barang | Aqilla Cell</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 h-screen overflow-hidden">

<div class="md:grid md:grid-cols-[16rem_1fr] h-screen">

  <?php include "../partials/sidebar.php"; ?>

  <div class="flex flex-col h-screen overflow-hidden">

    <?php include "../partials/header.php"; ?>

    <main class="flex-1 p-6 overflow-y-auto">

      <div class="flex flex-wrap gap-4 mb-4 items-center justify-between">

        <a href="tambah.php"
           class="inline-flex items-center gap-2 bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
          ➕ Tambah Barang
        </a>

        <form method="GET" class="flex flex-wrap gap-2 items-center">
          
          <div class="relative flex items-center">
            <input type="text" name="cari" value="<?= htmlspecialchars($keyword) ?>" 
                   placeholder="Cari nama barang" 
                   class="pl-4 pr-10 py-2 border rounded-lg text-sm focus:outline-none focus:ring focus:ring-blue-300 w-64">
            <button type="submit" class="absolute right-0 top-0 bottom-0 px-3 text-gray-400 hover:text-blue-600">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
              </svg>
            </button>
          </div>

          <select name="kategori"
                  onchange="this.form.submit()"
                  class="px-4 py-2 pr-10 border rounded-lg text-sm
                         focus:outline-none focus:ring">
            <option value="">Kategori</option>

            <?php while ($k = mysqli_fetch_assoc($kategoriList)) { ?>
              <option value="<?= htmlspecialchars($k['kategori']) ?>"
                <?= ($kategori == $k['kategori']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($k['kategori']) ?>
              </option>
            <?php } ?>
          </select>

          <?php if ($kategori != "" || $keyword != "") { ?>
            <a href="index.php"
               class="bg-gray-400 text-white px-4 py-2 rounded-lg
                      hover:bg-gray-500 text-sm">
              Reset
            </a>
          <?php } ?>

        </form>
      </div>

      <div class="bg-white rounded-xl shadow overflow-x-auto">
        <table class="w-full text-sm">
          <thead class="bg-slate-800 text-white">
            <tr>
              <th class="px-4 py-3 text-center w-12">No</th>
              <th class="px-4 py-3 text-left">Nama Barang</th>
              <th class="px-4 py-3 text-left">Kategori</th>
              <th class="px-4 py-3 text-left">Harga</th>
              <th class="px-4 py-3 text-left">Stok</th>
              <th class="px-4 py-3 text-center">Aksi</th>
            </tr>
          </thead>

          <tbody>
          <?php if (mysqli_num_rows($data) > 0) { ?>
            <?php $no = $offset + 1; ?>
            <?php while ($b = mysqli_fetch_assoc($data)) { ?>
              <tr class="border-t hover:bg-gray-50">

                <td class="px-4 py-2 text-center font-medium text-gray-400"><?= $no++; ?></td>

                <td class="px-4 py-2 text-gray-700 font-bold">
                  <?= htmlspecialchars($b['nama_barang']) ?>
                </td>

                <td class="px-4 py-2 text-gray-600">
                  <?= htmlspecialchars($b['kategori']) ?>
                </td>

                <td class="px-4 py-2 text-gray-600 font-medium">
                  Rp <?= number_format($b['harga'], 0, ',', '.') ?>
                </td>

                <td class="px-4 py-2 text-gray-700 font-bold">
                  <?php if ($b['stok'] <= 5) { ?>
                    <span class="text-red-600"><?= $b['stok'] ?></span>
                  <?php } else { ?>
                    <?= $b['stok'] ?>
                  <?php } ?>
                </td>

                <td class="px-4 py-2 text-center space-x-2">
                  <a href="edit.php?id=<?= $b['id'] ?>"
                     class="inline-block bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600 text-xs font-bold">
                    Edit
                  </a>

                  <a href="hapus.php?id=<?= $b['id'] ?>"
                     onclick="return confirm('Yakin ingin menghapus barang ini?')"
                     class="inline-block bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700 text-xs font-bold">
                    Hapus
                  </a>
                </td>

              </tr>
            <?php } ?>
          <?php } else { ?>
            <tr>
              <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                Data barang tidak ditemukan
              </td>
            </tr>
          <?php } ?>
          </tbody>

        </table>
      </div>

      <?php if ($totalPage > 1) { ?>
        <div class="flex justify-center gap-2 mt-6 mb-8">
          <?php for ($i = 1; $i <= $totalPage; $i++) { ?>
            <a href="?page=<?= $i ?>&kategori=<?= urlencode($kategori) ?>&cari=<?= urlencode($keyword) ?>"
               class="px-4 py-2 rounded-lg text-sm
               <?= ($page == $i)
                   ? 'bg-blue-600 text-white font-bold shadow-md'
                   : 'bg-white border text-gray-600 hover:bg-gray-100' ?>">
              <?= $i ?>
            </a>
          <?php } ?>
        </div>
      <?php } ?>

    </main>

    <?php include "../partials/footer.php"; ?>

  </div>
</div>
</body>
</html>