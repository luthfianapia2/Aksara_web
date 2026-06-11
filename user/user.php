<?php
session_start();

if(!isset($_SESSION["login"])) {
    header("Location: ../users/loginuser.php");
    exit;
}

require '../buku/functions.php';

$buku = query("SELECT * FROM buku");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AKSARA - Daftar Buku</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="navbar-user">
    <div>
        <h1>📚 AKSARA</h1>
        <p>Temukan buku favoritmu hari ini</p>
    </div>

    <div class="user-info">
        <div class="user-badge">Pengguna</div>
        <a href="penyewaan_saya.php" class="btn-daftar">Penyewaan Saya</a>
        <a href="../users/logout.php" class="btn-logout">Logout</a>
    </div>
</div>

<section class="katalog"> <div class="book-header">
        <h2>Daftar Buku</h2>
        <p>Pilih buku yang ingin kamu sewa</p>
    </div>

    <div class="katalog-container">

        <?php foreach($buku as $row) : ?>
        <div class="book-card">

            <div class="book-cover">
                <?php if(!empty($row['gambar'])) : ?>
                    <img src="../gambar/<?= $row['gambar']; ?>" alt="<?= $row['judul']; ?>">
                <?php else : ?>
                    <div style="font-size: 3rem; text-align: center; line-height: 320px;">📖</div>
                <?php endif; ?>
            </div>

            <div class="book-info">
                <div class="book-category"><?= $row['kategori']; ?></div>
                <h3><?= $row['judul']; ?></h3>
                <p class="book-author"><?= $row['penulis']; ?></p>
                <p>Stok: <?= $row['stok']; ?></p>
                
                <div class="book-price harga-text">
                    Rp <?= number_format($row['harga_sewa']); ?> <span>/ sewa</span>
                </div>

                <?php if($row['stok'] > 0) : ?>
                    <a href="../penyewaan/tambah.php?id=<?= $row['id']; ?>" class="btn-sewa">Sewa Buku</a>
                <?php else : ?>
                    <span class="badge badge-danger" style="display:block; text-align:center; margin-top:12px; background-color: #dc3545; color: white; padding: 8px; border-radius: 6px;">
                        Stok Habis
                    </span>
                <?php endif; ?>
            </div>

        </div>
        <?php endforeach; ?>

    </div>
</section>

</body>
</html>