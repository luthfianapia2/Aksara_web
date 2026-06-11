<?php

require 'functions.php';

if(isset($_POST["submit"])) {

    if(tambah($_POST) > 0) {

        echo "
        <script>
            alert('Data buku berhasil ditambahkan!');
            document.location.href='index.php';
        </script>
        ";

    } else {

        echo "
        <script>
            alert('Data buku gagal ditambahkan!');
        </script>
        ";
    }
}

?>

<!DOCTYPE html>

<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Tambah Buku</title>

<link rel="stylesheet" href="../style.css">

</head>
<body>

<div class="dashboard">

```
<div class="sidebar">

    <div class="brand">

        <div class="brand-logo">📚</div>

        <h2>AKSARA</h2>

        <span>Library System</span>

    </div>

    <div class="sb-lbl">
        Menu
    </div>

    <a href="../admin.php">
        🏠 Dashboard
    </a>

    <a href="index.php" class="active">
        📖 Data Buku
    </a>

    <a href="../penyewaan/index.php">
        📝 Penyewaan
    </a>

    <a href="../users/logout.php">
        🚪 Logout
    </a>

</div>

<div class="content">

    <div class="page-header">

        <div>

            <h1>Tambah Buku</h1>

            <p>
                Tambahkan koleksi buku baru ke sistem
            </p>

        </div>

    </div>

    <div class="table-wrapper" style="padding:25px;">

        <form
        action=""
        method="post"
        enctype="multipart/form-data">

            <p>Judul Buku</p>
            <input type="text" name="judul" required class="auth-input">

            <p>Penulis</p>
            <input type="text" name="penulis" required class="auth-input">

            <p>Penerbit</p>
            <input type="text" name="penerbit" required class="auth-input">

            <p>Tahun Terbit</p>
            <input type="number" name="tahun_terbit" required class="auth-input">

            <p>Kategori</p>
            <input type="text" name="kategori" required class="auth-input">

            <p>Stok</p>
            <input type="number" name="stok" required class="auth-input">

            <p>Harga Sewa</p>
            <input type="number" name="harga_sewa" required class="auth-input">

            <p>Gambar Buku</p>
            <input type="file" name="gambar" required>

            <br><br>

            <button
            type="submit"
            name="submit"
            class="btn-add">

                Simpan Buku

            </button>

        </form>

    </div>

</div>
```

</div>

</body>
</html>
