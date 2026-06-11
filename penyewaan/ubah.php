<?php

require 'functions.php';

$id = $_GET["id"];

$data = query(
    "SELECT * FROM penyewaan WHERE id = $id"
)[0];

if(isset($_POST["submit"])) {

    if(ubah($_POST) > 0) {

        echo "
        <script>

            alert('Data penyewaan berhasil diubah!');
            document.location.href='index.php';

        </script>
        ";

    } else {

        echo "
        <script>

            alert('Data penyewaan gagal diubah!');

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

<title>Ubah Penyewaan</title>

<link rel="stylesheet" href="../style.css">

</head>
<body>

<div class="dashboard">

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

        <a href="../buku/index.php">
            📖 Data Buku
        </a>

        <a href="index.php" class="active">
            📝 Penyewaan
        </a>

        <a href="../users/logout.php">
            🚪 Logout
        </a>

    </div>

    <div class="content">

        <div class="page-header">

            <div>

                <h1>Ubah Penyewaan</h1>

                <p>
                    Perbarui data penyewaan buku
                </p>

            </div>

        </div>

        <div class="table-wrapper" style="padding:25px;">

            <form action="" method="post">

                <input
                type="hidden"
                name="id"
                value="<?= $data['id']; ?>">

                <p>Nama Pengguna</p>

                <input
                type="text"
                name="pengguna"
                value="<?= $data['pengguna']; ?>"
                class="auth-input"
                required>

                <p>Judul Buku</p>

                <input
                type="text"
                name="buku"
                value="<?= $data['buku']; ?>"
                class="auth-input"
                required>

                <p>Tanggal Pinjam</p>

                <input
                type="date"
                name="tanggal_pinjam"
                value="<?= $data['tanggal_pinjam']; ?>"
                class="auth-input"
                required>

                <p>Lama Pinjam (Hari)</p>

                <input
                type="number"
                name="lama_pinjam"
                value="<?= $data['lama_pinjam']; ?>"
                class="auth-input"
                required>

                <p>Status</p>

                <input
                type="text"
                name="status"
                value="<?= $data['status']; ?>"
                class="auth-input"
                required>

                <br>

                <button
                type="submit"
                name="submit"
                class="btn-add">

                    Update Penyewaan

                </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>