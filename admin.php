<?php

session_start();

if(!isset($_SESSION["login"])) {

    header("Location: users/loginadmin.php");
    exit;
}

?>

<!DOCTYPE html>

<html lang="id">
<head>

```
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard Admin</title>

<link rel="stylesheet" href="style.css">
```

</head>
<body>

<div class="dashboard">

```
<div class="sidebar">

    <div class="brand">

        <div class="brand-logo">
            📚
        </div>

        <h2>AKSARA</h2>

        <span>Library System</span>

    </div>

    <div class="sb-lbl">
        Menu
    </div>

    <a href="admin.php" class="active">
        🏠 Dashboard
    </a>

    <a href="buku/index.php">
        📖 Data Buku
    </a>

    <a href="penyewaan/index.php">
        📝 Penyewaan
    </a>

    <a href="users/logout.php">
        🚪 Logout
    </a>

</div>

<div class="content">

    <div class="page-header">

        <div>

            <h1>Dashboard Admin</h1>

            <p>
                Selamat datang di sistem penyewaan buku AKSARA
            </p>

        </div>

    </div>

    <div class="stats-grid">

        <div class="stat-card">

            <div class="stat-label">
                Kelola Buku
            </div>

            <div class="stat-value">
                📚
            </div>

            <br>

            <p>
                Tambah, ubah, dan hapus data buku.
            </p>

            <br>

            <a href="buku/index.php" class="btn-add">
                Masuk
            </a>

        </div>

        <div class="stat-card">

            <div class="stat-label">
                Penyewaan
            </div>

            <div class="stat-value">
                📝
            </div>

            <br>

            <p>
                Kelola seluruh data penyewaan buku.
            </p>

            <br>

            <a href="penyewaan/index.php" class="btn-add">
                Masuk
            </a>

        </div>

        <div class="stat-card">

            <div class="stat-label">
                Sistem
            </div>

            <div class="stat-value">
                ⚙️
            </div>

            <br>

            <p>
                Pantau aktivitas dan pengelolaan data.
            </p>

        </div>

    </div>

</div>
```

</div>

</body>
</html>
