<?php
/*
|--------------------------------------------------------------------------
| ACTIVE MENU & BASE PATH FIX
|--------------------------------------------------------------------------
*/
$path   = $_SERVER['PHP_SELF'];
$active = basename($path);

// Deteksi menu aktif
$isDashboard  = ($active === 'dashboard.php');
$isBarang     = strpos($path, '/barang/') !== false;
$isMasuk      = ($active === 'barang_masuk.php');
$isKeluar     = ($active === 'barang_keluar.php');
$isLaporan    = strpos($path, '/laporan/') !== false;
$isAdmin      = strpos($path, '/admin/') !== false;

/* | Jalur folder (Base Path) agar logo dan link tidak pecah */
$base = (
    $isBarang || $isMasuk || $isKeluar || $isLaporan || $isAdmin
) ? '..' : '.';
?>

<div id="sidebarOverlay" onclick="toggleSidebar()" class="fixed inset-0 bg-black/40 z-40 hidden md:hidden"></div>

<aside id="sidebar"
       class="fixed md:relative z-50 md:z-auto
              w-64 bg-slate-900 text-white
              min-h-screen
              transform -translate-x-full md:translate-x-0
              transition-transform duration-300
              flex flex-col">

  <div class="h-20 flex items-center justify-center border-b border-slate-700 px-4">
     <a href="<?= $base ?>/dashboard.php">
        <img src="<?= $base ?>/assets/logo.png" alt="Logo" class="h-12 object-contain">
     </a>
  </div>

  <div class="flex-1 flex flex-col justify-between px-4 py-6">
    
    <nav class="space-y-2 text-sm">
        <a href="<?= $base ?>/dashboard.php"
           class="flex items-center gap-3 px-4 py-3 rounded-lg transition
           <?= $isDashboard ? 'bg-blue-700' : 'hover:bg-slate-700' ?>">
          <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M3 12l9-9 9 9M4 10v10a1 1 0 001 1h5m4 0h5a1 1 0 001-1V10"/>
          </svg>
          <span>Dashboard</span>
        </a>

        <a href="<?= $base ?>/barang/index.php"
           class="flex items-center gap-3 px-4 py-3 rounded-lg transition
           <?= $isBarang ? 'bg-blue-700' : 'hover:bg-slate-700' ?>">
          <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M20 13V7a2 2 0 00-2-2H6a2 2 0 00-2 2v6m16 0v6a2 2 0 01-2 2H6a2 2 0 01-2-2v-6m16 0H4"/>
          </svg>
          <span>Data Barang</span>
        </a>

        <a href="<?= $base ?>/transaksi/barang_masuk.php"
           class="flex items-center gap-3 px-4 py-3 rounded-lg transition
           <?= ($active === 'barang_masuk.php') ? 'bg-blue-700' : 'hover:bg-slate-700' ?>">
          <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M12 4v16m0 0l-6-6m6 6l6-6"/>
          </svg>
          <span>Barang Masuk</span>
        </a>

        <a href="<?= $base ?>/transaksi/barang_keluar.php"
           class="flex items-center gap-3 px-4 py-3 rounded-lg transition
           <?= ($active === 'barang_keluar.php') ? 'bg-blue-700' : 'hover:bg-slate-700' ?>">
          <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M12 20V4m0 0l6 6m-6-6l-6 6"/>
          </svg>
          <span>Barang Keluar</span>
        </a>

        <a href="<?= $base ?>/laporan/index.php"
           class="flex items-center gap-3 px-4 py-3 rounded-lg transition
           <?= $isLaporan ? 'bg-blue-700' : 'hover:bg-slate-700' ?>">
          <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M9 12h6m-6 4h6M7 4h8l4 4v12a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2z"/>
          </svg>
          <span>Laporan</span>
        </a>
    </nav>

    <nav class="text-sm">
        <a href="<?= $base ?>/logout.php"
           onclick="return confirm('Yakin ingin logout?')"
           class="flex items-center gap-3 px-4 py-3 rounded-lg transition hover:bg-red-600/20 text-red-400 group">
          <svg class="w-5 h-5 shrink-0 transition group-hover:scale-110" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
          </svg>
          <span class="font-medium">Logout</span>
        </a>
    </nav>

  </div>
</aside>