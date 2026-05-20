<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../index.php");
    exit;
}

include "../config/koneksi.php";
$title = "Laporan Barang";

$bulan = $_GET['bulan'] ?? '';
$tahun = $_GET['tahun'] ?? date('Y');
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $title ?> | Aqilla Cell</title>

<script src="https://cdn.tailwindcss.com"></script>

<style>
@media print {
  aside, header, .no-print { display: none !important; }
  /* Reset layout saat print agar tabel memenuhi kertas */
  .md\:grid { display: block !important; }
  body, .h-screen { height: auto !important; overflow: visible !important; }
}
</style>
</head>

<body class="bg-gray-100 h-screen overflow-hidden font-sans">

<div class="md:grid md:grid-cols-[16rem_1fr] h-screen overflow-hidden">

  <?php include "../partials/sidebar.php"; ?>

  <div class="flex flex-col h-screen overflow-hidden">

    <?php include "../partials/header.php"; ?>

    <main class="flex-1 p-4 md:p-6 overflow-y-auto bg-gray-100">

      <div class="bg-white p-4 rounded-xl shadow mb-4
                  flex flex-col md:flex-row md:items-center gap-3 no-print">

        <div class="flex flex-wrap gap-2">
          <a href="?filter=all" class="px-4 py-2 rounded-lg bg-slate-700 text-white text-sm">Semua</a>
          <a href="?filter=masuk" class="px-4 py-2 rounded-lg bg-green-600 text-white text-sm">Masuk</a>
          <a href="?filter=keluar" class="px-4 py-2 rounded-lg bg-red-600 text-white text-sm">Keluar</a>
        </div>

        <form method="GET" class="flex flex-wrap gap-2 md:ml-4">
          <input type="hidden" name="filter" value="<?= $_GET['filter'] ?? 'all' ?>">

          <select name="bulan" class="px-3 py-2 border rounded-lg text-sm bg-white">
            <option value="">Semua Bulan</option>
            <?php for ($i=1;$i<=12;$i++): ?>
              <option value="<?= $i ?>" <?= $bulan==$i?'selected':'' ?>>
                <?= date('F', mktime(0,0,0,$i,1)) ?>
              </option>
            <?php endfor; ?>
          </select>

          <select name="tahun" class="px-3 py-2 border rounded-lg text-sm bg-white">
            <?php for ($y=date('Y');$y>=2020;$y--): ?>
              <option value="<?= $y ?>" <?= $tahun==$y?'selected':'' ?>><?= $y ?></option>
            <?php endfor; ?>
          </select>

          <button class="px-4 py-2 rounded-lg bg-blue-500 text-white text-sm font-bold shadow-sm">
            Terapkan
          </button>
        </form>

        <button onclick="window.print()"
          class="md:ml-auto px-4 py-2 rounded-lg bg-blue-600 text-white text-sm font-bold shadow-sm">
          Print
        </button>
      </div>

      <div class="bg-white rounded-xl shadow overflow-hidden">
        <div class="overflow-x-auto">
          <table class="min-w-full text-sm text-left">
            <thead class="bg-slate-800 text-white sticky top-0">
              <tr>
                <th class="px-4 py-3">No</th>
                <th class="px-4 py-3">Tanggal</th>
                <th class="px-4 py-3">Nama Barang</th>
                <th class="px-4 py-3">Kategori</th>
                <th class="px-4 py-3 text-center">Jumlah</th>
                <th class="px-4 py-3">Keterangan</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
<?php
$filter = $_GET['filter'] ?? 'all';
$where = [];

if ($filter=='masuk')  $where[]="jenis='masuk'";
if ($filter=='keluar') $where[]="jenis='keluar'";
if ($bulan!='') $where[]="MONTH(tanggal)='$bulan' AND YEAR(tanggal)='$tahun'";

$whereSql = $where ? 'WHERE '.implode(' AND ',$where) : '';

$query = mysqli_query($conn,"
  SELECT tanggal,nama_barang,kategori,jumlah,jenis FROM (
    SELECT bm.tanggal,b.nama_barang,b.kategori,bm.jumlah,'masuk' jenis
    FROM barang_masuk bm JOIN barang b ON bm.id_barang=b.id
    UNION ALL
    SELECT bk.tanggal,b.nama_barang,b.kategori,bk.jumlah,'keluar'
    FROM barang_keluar bk JOIN barang b ON bk.id_barang=b.id
  ) data $whereSql ORDER BY tanggal DESC
");

$no=1;
while($row=mysqli_fetch_assoc($query)):
?>
<tr class="hover:bg-gray-50 transition-colors">
  <td class="px-4 py-2 text-center text-gray-500"><?= $no++ ?></td>
  <td class="px-4 py-2 text-gray-600"><?= $row['tanggal'] ?></td>
  <td class="px-4 py-2 font-medium text-gray-800"><?= htmlspecialchars($row['nama_barang']) ?></td>
  <td class="px-4 py-2 text-gray-500"><?= htmlspecialchars($row['kategori']) ?></td>
  <td class="px-4 py-2 text-center font-bold text-gray-700"><?= $row['jumlah'] ?></td>
  <td class="px-4 py-2 font-semibold <?= $row['jenis']=='masuk'?'text-green-600':'text-red-600' ?>">
    <?= ucfirst($row['jenis']) ?>
  </td>
</tr>
<?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>

      <div class="h-20"></div>

    </main>

    <?php include "../partials/footer.php"; ?>

  </div>
</div>

</body>
</html>