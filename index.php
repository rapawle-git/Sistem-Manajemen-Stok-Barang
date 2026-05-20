<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | Aqilla Cell</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <style>
    body {
      background: radial-gradient(circle at top right, #1e293b, #0f172a);
    }
  </style>
</head>

<body class="min-h-screen flex items-center justify-center p-4">

  <div class="w-full max-w-md bg-white rounded-3xl shadow-2xl overflow-hidden">
    
    <div class="w-full p-8 md:p-10">
      
      <div class="flex justify-center mb-6">
        <div class="relative">
          <div class="absolute inset-0 bg-slate-100 rounded-full scale-110 animate-pulse"></div>
          <img src="assets/aqilla.png"
               alt="Aqilla Cell"
               class="relative w-20 h-20 object-contain bg-white rounded-full shadow-md p-3 border border-slate-50">
        </div>
      </div>

      <div class="text-center mb-8">
        <h2 class="text-3xl font-extrabold text-slate-800 tracking-tight">Selamat Datang</h2>
        <p class="text-slate-500 mt-2 text-sm">Akses Masuk Sistem Manajemen Stok Barang <span class="font-semibold text-slate-700">Aqilla Cell</span></p>
      </div>

      <?php if(isset($_GET['pesan']) && $_GET['pesan'] == 'gagal'): ?>
        <div class="flex items-center gap-3 bg-red-50 border-l-4 border-red-500 p-3 rounded-r-lg mb-6 animate-bounce">
          <i data-lucide="alert-circle" class="w-5 h-5 text-red-500"></i>
          <p class="text-xs text-red-700 font-medium">Username atau Password salah!</p>
        </div>
      <?php endif; ?>

      <form method="POST" action="auth/login.php" class="space-y-5">

        <div>
          <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2 ml-1">Username</label>
          <div class="relative group">
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none group-focus-within:text-blue-500">
              <i data-lucide="user" class="w-5 h-5 text-slate-400"></i>
            </div>
            <input type="text" name="username" placeholder="Masukkan Username" required
              class="w-full pl-12 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-slate-900 focus:bg-white transition-all duration-300">
          </div>
        </div>

        <div>
          <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2 ml-1">Password</label>
          <div class="relative group">
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none group-focus-within:text-blue-500">
              <i data-lucide="lock" class="w-5 h-5 text-slate-400"></i>
            </div>
            <input type="password" id="passwordInput" name="password" placeholder="Masukkan Password" required
              class="w-full pl-12 pr-12 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-slate-900 focus:bg-white transition-all duration-300">
            
            <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer">
              <i id="eyeIcon" data-lucide="eye" class="w-5 h-5"></i>
            </button>
          </div>
        </div>

        <button type="submit"
          class="w-full bg-slate-900 text-white py-3.5 rounded-xl font-bold hover:bg-slate-800 active:scale-[0.98] transition-all duration-200 shadow-lg shadow-slate-900/20 flex items-center justify-center gap-2 mt-4">
          Masuk Sekarang
          <i data-lucide="arrow-right" class="w-4 h-4"></i>
        </button>

      </form>

      <div class="mt-10 pt-6 border-t border-slate-100 text-center">
        <p class="text-[10px] text-slate-400 uppercase tracking-widest">&copy; <?= date('Y') ?> Aqilla Cell &bull; Internal System</p>
      </div>

    </div>
  </div>

  <script>
    // Inisialisasi Lucide Icons
    lucide.createIcons();

    // Fungsi Toggle Password
    function togglePassword() {
      const passwordInput = document.getElementById('passwordInput');
      const eyeIcon = document.getElementById('eyeIcon');
      
      if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        eyeIcon.setAttribute('data-lucide', 'eye-off');
      } else {
        passwordInput.type = 'password';
        eyeIcon.setAttribute('data-lucide', 'eye');
      }
      
      // Render ulang icon setelah atribut berubah
      lucide.createIcons();
    }
  </script>
</body>
</html>