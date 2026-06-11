<?php

require 'functions.php';

if(isset($_POST["submit"])) {

    if(tambah($_POST) > 0) {

        echo "
        <script>

            alert('Data penyewaan berhasil ditambahkan!');
            document.location.href = '../user/penyewaan_saya.php';

        </script>
        ";

    } else {

        echo "
        <script>

            alert('Data penyewaan gagal ditambahkan!');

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

<title>Tambah Penyewaan</title>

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

                <h1>Tambah Penyewaan</h1>

                <p>
                    Tambahkan data penyewaan buku baru
                </p>

            </div>

        </div>

        <div class="table-wrapper" style="padding:25px;">

            <form action="" method="post">

                <p>Nama Pengguna</p>

                <input
                type="text"
                name="pengguna"
                class="auth-input"
                required>

                <p>Judul Buku</p>

                <input
                type="text"
                name="buku"
                class="auth-input"
                required>

                <p>Tanggal Pinjam</p>

                <input
                type="date"
                name="tanggal_pinjam"
                class="auth-input"
                required>

                <p>Lama Pinjam (Hari)</p>

                <input
                type="number"
                name="lama_pinjam"
                class="auth-input"
                required>

                <br>

                <button
                type="submit"
                name="submit"
                class="btn-add">

                    Simpan Penyewaan

                </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>