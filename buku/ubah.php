<?php

require 'functions.php';

$id = $_GET["id"];

$data = query(
    "SELECT * FROM buku WHERE id = $id"
)[0];

if(isset($_POST["submit"])) {

    if(ubah($_POST) > 0) {

        echo "
        <script>

            alert('Data buku berhasil diubah!');
            document.location.href='index.php';

        </script>
        ";

    } else {

        echo "
        <script>

            alert('Data buku gagal diubah!');

        </script>
        ";
    }
}

?>

<!DOCTYPE html>

<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Ubah Buku</title>

<link rel="stylesheet" href="../style.css">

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

            <h1>Ubah Buku</h1>

            <p>
                Perbarui data buku yang tersedia
            </p>

        </div>

    </div>

    <div class="table-wrapper" style="padding:25px;">

        <form
        action=""
        method="post"
        enctype="multipart/form-data">

            <input
            type="hidden"
            name="id"
            value="<?= $data['id']; ?>">

            <input
            type="hidden"
            name="gambarLama"
            value="<?= $data['gambar']; ?>">

            <p>Judul Buku</p>

            <input
            type="text"
            name="judul"
            value="<?= $data['judul']; ?>"
            class="auth-input"
            required>

            <p>Penulis</p>

            <input
            type="text"
            name="penulis"
            value="<?= $data['penulis']; ?>"
            class="auth-input"
            required>

            <p>Penerbit</p>

            <input
            type="text"
            name="penerbit"
            value="<?= $data['penerbit']; ?>"
            class="auth-input"
            required>

            <p>Tahun Terbit</p>

            <input
            type="number"
            name="tahun_terbit"
            value="<?= $data['tahun_terbit']; ?>"
            class="auth-input"
            required>

            <p>Kategori</p>

            <input
            type="text"
            name="kategori"
            value="<?= $data['kategori']; ?>"
            class="auth-input"
            required>

            <p>Stok</p>

            <input
            type="number"
            name="stok"
            value="<?= $data['stok']; ?>"
            class="auth-input"
            required>

            <p>Harga Sewa</p>

            <input
            type="number"
            name="harga_sewa"
            value="<?= $data['harga_sewa']; ?>"
            class="auth-input"
            required>

            <p>Cover Saat Ini</p>

            <br>

            <img
            src="../gambar/<?= $data['gambar']; ?>"
            width="120">

            <br><br>

            <p>Ganti Cover</p>

            <input
            type="file"
            name="gambar">

            <br><br>

            <button
            type="submit"
            name="submit"
            class="btn-add">

                Update Buku

            </button>

        </form>

    </div>

</div>
```

</div>

</body>
</html>
