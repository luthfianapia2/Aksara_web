<?php

session_start();

require '../koneksi.php';

if(isset($_POST["login"])) {

    $email = $_POST["email"];
    $password = $_POST["password"];

    $result = mysqli_query(
        $conn,
        "SELECT * FROM users
        WHERE email = '$email'
        AND role = 'user'"
    );

    if(mysqli_num_rows($result) === 1) {

        $row = mysqli_fetch_assoc($result);

        if(password_verify(
            $password,
            $row["password"]
        )) {

            $_SESSION["login"] = true;
            $_SESSION["role"] = "user";

            header("Location: ../user/user.php");
            exit;
        }
    }

    $error = true;
}

?>

<!DOCTYPE html>

<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Login User</title>

<link rel="stylesheet" href="../style.css">

</head>
<body>

<div class="auth-container">

<div class="auth-card">

    <div class="auth-header">

        <div class="auth-logo">
            📖
        </div>

        <h2>Login User</h2>

        <p>
            Masuk dan mulai menyewa buku
        </p>

    </div>

    <form method="post">

        <input
            type="email"
            name="email"
            class="auth-input"
            placeholder="Masukkan Email"
            required>

        <input
            type="password"
            name="password"
            class="auth-input"
            placeholder="Masukkan Password"
            required>

        <button
            type="submit"
            name="login"
            class="auth-btn">

            Login

        </button>

    </form>

    <?php if(isset($error)) : ?>

        <p style="color:red; margin-top:10px; text-align:center;">
            Email atau Password salah!
        </p>

    <?php endif; ?>

    <div class="auth-footer">

        Belum punya akun?

        <a href="register.php">
            Register
        </a>

        <br><br>

        Admin?

        <a href="loginadmin.php">
            Login Admin
        </a>

    </div>

</div>

</div>

</body>
</html>
