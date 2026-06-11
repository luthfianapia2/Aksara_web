<?php
session_start();

include '../koneksi.php'; 

if (isset($_POST['login'])) {

    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE username = '$username'";
    $result = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);

        
        if (password_verify($password, $row['password']) || $password === $row['password']) {
            
            // 5. JIKA COCOK, SIMPAN SESSION!
            $_SESSION['login_user'] = true;
            $_SESSION['username']   = $row['username'];
            $_SESSION['id_user']    = $row['id_user']; // Penting untuk riwayat transaksi nanti

            // 6. Lempar kembali ke landing page utama
            echo "<script>
                    alert('Selamat datang kembali! Login berhasil.');
                    window.location.href = '../index.php';
                  </script>";
            exit;
        }
    }

    // 7. Jika salah username/password, kembalikan ke halaman login lagi
    echo "<script>
            alert('Aduh, username atau password kamu salah tuh, cek lagi yuk!');
            window.location.href = 'loginuser.php';
          </script>";
    exit;
}
?>