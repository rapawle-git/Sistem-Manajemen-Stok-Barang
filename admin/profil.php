<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: ../index.php"); exit; }
include "../config/koneksi.php";

$query = mysqli_query($conn, "SELECT * FROM admin LIMIT 1");
$admin = mysqli_fetch_assoc($query);
$title = "Pengaturan Profil";

if (isset($_POST['update_profil'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password_baru = $_POST['password_baru'];

    if (!empty($password_baru)) {
        $password_fix = md5($password_baru);
        $sql = "UPDATE admin SET username = '$username', password = '$password_fix' WHERE id = " . $admin['id'];
    } else {
        $sql = "UPDATE admin SET username = '$username' WHERE id = " . $admin['id'];
    }

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Profil berhasil diperbarui!'); window.location='profil.php';</script>";
    }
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
<body class="bg-gray-100 h-screen overflow-hidden">
<div class="md:grid md:grid-cols-[16rem_1fr] h-screen overflow-hidden">
    <?php include "../partials/sidebar.php"; ?>
    <div class="flex flex-col h-screen overflow-hidden">
        <?php include "../partials/header.php"; ?>
        
        <main class="flex-1 p-4 overflow-y-auto flex justify-center items-start">
            
            <div class="w-full max-w-md bg-white rounded-2xl shadow-lg border border-gray-100 mt-2 overflow-hidden">
                
                <div class="bg-slate-800 px-6 py-4 text-white text-center">
                    <div class="w-14 h-14 rounded-full bg-blue-500 mx-auto mb-2 flex items-center justify-center text-xl font-bold border-2 border-slate-700">
                        A
                    </div>
                    <h2 class="text-lg font-bold">Aqilla Cell</h2>
                    <p class="text-[10px] text-slate-400 uppercase tracking-widest"><?= htmlspecialchars($admin['username']) ?></p>
                </div>

                <form method="POST" class="p-5 space-y-7">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Username</label>
                        <input type="text" name="username" value="<?= htmlspecialchars($admin['username']) ?>" required
                               class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-blue-500">
                    </div>

                    <div class="bg-blue-50 p-2 rounded-lg border border-blue-100 text-center">
                        <p class="text-[10px] text-blue-600">Kosongkan password jika tidak ingin diubah.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Password Baru</label>
                        <input type="password" name="password_baru" placeholder="Masukkan password baru"
                               class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-blue-500">
                    </div>

                    <div class="pt-2">
                        <button type="submit" name="update_profil" class="w-full bg-slate-900 text-white py-2.5 rounded-xl font-bold hover:bg-slate-800 transition text-sm shadow-md active:scale-95">
                            Simpan Perubahan
                        </button>
                        <a href="../dashboard.php" class="block text-center mt-3 text-[10px] text-gray-400 hover:text-gray-600 transition font-medium">
                            Kembali ke Dashboard
                        </a>
                    </div>
                </form>
            </div>
        </main>
        <?php include "../partials/footer.php"; ?>
    </div>
</div>
</body>
</html>