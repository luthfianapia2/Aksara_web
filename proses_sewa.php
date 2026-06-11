<?php
session_start();

// 1. Ambil ID buku yang diklik user dari URL
$id_buku = $_GET['id'];

// 2. Cek apakah session login user SUDAH ADA atau BELUM
if (!isset($_SESSION['username'])) { 
    // ^ Ganti 'username' dengan nama session yang kamu pakai saat login user berhasil.
    
    // Jika BELUM login, munculkan alert PHP/JavaScript dan oper ke halaman login
    echo "<script>
            alert('Astaga! Login dulu yuk beb sebelum sewa buku~ 📚');
            window.location.href = 'users/loginuser.php';
          </script>";
    exit;

} else {
    // Jika SUDAH login, langsung loloskan ke halaman transaksi/form sewa
    // (Misalnya diarahkan ke halaman form_transaksi.php)
    header("Location: form_transaksi.php?id=" . $id_buku);
    exit;
}
?>