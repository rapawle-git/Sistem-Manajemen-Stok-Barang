<?php
session_start();
include "../config/koneksi.php";

// Ambil input dan amankan dari SQL Injection
$user = mysqli_real_escape_string($conn, $_POST['username']);
// Enkripsi input password ke MD5 untuk dicocokkan dengan database
$pass = md5($_POST['password']);

// Cari admin berdasarkan username DAN password MD5
$q = mysqli_query($conn, "SELECT * FROM admin WHERE username='$user' AND password='$pass'");

if (mysqli_num_rows($q) > 0) {
    $data = mysqli_fetch_assoc($q);
    
    // Set session login
    $_SESSION['login'] = true;
    $_SESSION['username'] = $data['username'];
    
    header("Location: ../dashboard.php");
} else {
    // Jika gagal, kembali ke halaman login dengan pesan error
    header("Location: ../index.php?pesan=gagal");
}
?>