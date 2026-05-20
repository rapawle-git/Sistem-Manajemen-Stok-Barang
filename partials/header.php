<?php
// Deteksi path otomatis agar tidak error saat di sub-folder
$current_path = $_SERVER['PHP_SELF'];
$is_subfolder = (strpos($current_path, '/barang/') !== false || 
                 strpos($current_path, '/transaksi/') !== false || 
                 strpos($current_path, '/laporan/') !== false || 
                 strpos($current_path, '/admin/') !== false);

$base = $is_subfolder ? '..' : '.';

// Perbaikan Include Koneksi (Ini yang bikin error)
if ($is_subfolder) {
    include_once "../config/koneksi.php";
} else {
    include_once "config/koneksi.php";
}

$q_header = mysqli_query($conn, "SELECT username FROM admin LIMIT 1");
$d_header = mysqli_fetch_assoc($q_header);

$title = $title ?? 'Dashboard';
?>

<header class="bg-white border-b border-gray-200 w-full sticky top-0 z-30">
  <div class="flex justify-between items-center px-6 h-20"> <div class="flex items-center gap-4">
      <button onclick="toggleSidebar()" class="md:hidden text-gray-700 focus:outline-none">☰</button>
      <div>
        <h1 class="text-xl font-bold text-gray-800 leading-tight"><?= $title ?></h1>
        <p class="text-[10px] text-gray-400 hidden sm:block">Sistem Manajemen Stok Barang</p>
      </div>
    </div>

    <div class="flex items-center">
      <div class="relative group">
        <button class="flex items-center gap-3 focus:outline-none cursor-pointer">
          <div class="text-right hidden sm:block leading-tight">
            <p class="text-sm font-bold text-gray-700">Aqilla Cell</p>
            <p class="text-[10px] text-gray-400 uppercase font-semibold"><?= htmlspecialchars($d_header['username'] ?? 'Admin') ?></p>
          </div>
          
          <div class="w-10 h-10 rounded-full bg-blue-50 border-2 border-blue-500 flex items-center justify-center text-blue-600 font-bold shadow-sm group-hover:bg-blue-100 transition">
            A
          </div>

          <svg class="w-4 h-4 text-gray-300 group-hover:rotate-180 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
          </svg>
        </button>

        <div class="absolute right-0 mt-2 w-52 bg-white rounded-xl shadow-xl border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50 p-2">
          <a href="<?= $base ?>/admin/profil.php" class="flex items-center gap-2 px-4 py-2.5 text-sm text-gray-600 hover:bg-gray-50 rounded-lg transition">Pengaturan Profil</a>
          <hr class="my-1 border-gray-50">
          <a href="<?= $base ?>/logout.php" onclick="return confirm('Yakin ingin keluar?')" class="flex items-center gap-2 px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 rounded-lg transition font-medium">Keluar</a>
        </div>
      </div>
    </div>
  </div>
</header>