<?php
require '../koneksi.php';

if(isset($_POST["register"])) {
    $username = htmlspecialchars($_POST["username"]);
    $email = htmlspecialchars($_POST["email"]);
    $no_hp = htmlspecialchars($_POST["no_hp"]);
    $password = mysqli_real_escape_string($conn, $_POST["password"]);
    $password2 = mysqli_real_escape_string($conn, $_POST["password2"]);

    // cek konfirmasi password
    if($password !== $password2) {
        echo "<script>alert('Konfirmasi password tidak sesuai!');</script>";
        header("Refresh:0");
        exit;
    }

    // enkripsi password
    $password = password_hash($password, PASSWORD_DEFAULT);

    // role otomatis user
    $role = "user";

    mysqli_query($conn,"INSERT INTO users (username, email, no_hp, password, role) VALUES('$username', '$email', '$no_hp', '$password', '$role')");

    echo "<script>alert('Register berhasil!'); document.location.href='loginuser.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - AKSARA</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="auth-container">
    <div class="auth-card-new">
        <div class="logo-buku-box">📖</div>

        <h1 class="auth-title-new">Register</h1>
        <p class="auth-subtitle-new">Masuk ke Dashboard AKSARA</p>

        <form method="post" action="">
            <div class="form-group-new">
                <input type="text" name="username" placeholder="Masukkan Username" required>
            </div>

            <div class="form-group-new">
                <input type="email" name="email" placeholder="Masukkan Email" required>
            </div>

            <div class="form-group-new">
                <input type="text" name="no_hp" placeholder="Masukkan No.Handphone" required>
            </div>

            <div class="form-group-new">
                <input type="password" name="password" id="pass1" placeholder="Masukkan Password" required>
            </div>

            <div class="form-group-new password-wrapper-new">
                <input type="password" name="password2" id="pass2" placeholder="Konfirmasi Password" required>
                <span class="eye-icon-new" onclick="togglePassword('pass2')">👁️‍🗨️</span>
            </div>

            <button type="submit" name="register" class="btn-register-new">Register</button>
        </form>

        <p class="redirect-link-new">
            Sudah punya Akun? <a href="loginuser.php">Login</a>
        </p>
    </div>
</div>

<script>
function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    if (input.type === "password") {
        input.type = "text";
    } else {
        input.type = "password";
    }
}
</script>

</body>
</html>