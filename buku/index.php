<?php

require 'functions.php';

$buku = query("SELECT * FROM buku");

?>

<!DOCTYPE html>

<html lang="id">
<head>

```
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Data Buku AKSARA</title>

<link rel="stylesheet" href="../style.css">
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

            <h1>Data Buku</h1>

            <p>
                Kelola seluruh koleksi buku AKSARA
            </p>

        </div>

        <a href="tambah.php" class="btn-add">
            + Tambah Buku
        </a>

    </div>

    <div class="table-wrapper">

        <table>

            <thead>

                <tr>

                    <th>No</th>
                    <th>Cover</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Harga Sewa</th>
                    <th>Aksi</th>

                </tr>

            </thead>

            <tbody>

                <?php $no = 1; ?>

                <?php foreach($buku as $row) : ?>

                <tr>

                    <td><?= $no++; ?></td>

                    <td>

                        <img
                        src="../gambar/<?= $row['gambar']; ?>"
                        width="70">

                    </td>

                    <td><?= $row['judul']; ?></td>

                    <td><?= $row['penulis']; ?></td>

                    <td><?= $row['kategori']; ?></td>

                    <td><?= $row['stok']; ?></td>

                    <td>
                        Rp <?= number_format($row['harga_sewa']); ?>
                    </td>

                    <td>

                        <div class="action-buttons">

                            <a
                            href="ubah.php?id=<?= $row['id']; ?>"
                            class="btn-edit">

                                Ubah

                            </a>

                            <a
                            href="hapus.php?id=<?= $row['id']; ?>"
                            class="btn-delete"
                            onclick="return confirm('Yakin ingin menghapus buku ini?');">

                                Hapus

                            </a>

                        </div>

                    </td>

                </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</div>
```

</div>

</body>
</html>
