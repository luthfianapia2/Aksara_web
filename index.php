<?php
require 'koneksi.php';
$result = mysqli_query($conn, "SELECT * FROM buku");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AKSARA</title>
    <link rel="stylesheet" href="style.css?v=1">
</head>
<body>

    <div class="landing">
        <div class="landing-badge">
            Sewa Buku Digital
        </div>

        <h1>
            Temukan <span>Cerita</span><br>
            Yang Menunggu
        </h1>

        <p>
            Aksara merupakan aplikasi penyewaan buku yang memudahkan pengguna
            dalam mencari, melihat, dan menyewa buku secara online.
        </p>

        <div class="landing-buttons">
            <a href="users/loginuser.php" class="btn-primary">
                Login User
            </a>
            <a href="users/loginadmin.php" class="btn-secondary">
                Login Admin
            </a>
        </div>
    </div>

    <section class="katalog">
        <div class="container" style="padding: 40px 20px 10px 20px;">
            <h2 style="font-family:'Playfair Display', serif; font-size: 28px; color: #2C1A0E;">Koleksi Buku</h2>
            <p style="font-size: 13px; color: #7C6248; font-style: italic; margin-top: 4px;">Pilih buku yang ingin kamu sewa</p>
        </div>

        <div class="katalog-container">
            <?php while($row = mysqli_fetch_assoc($result)) : ?>
                <div class="book-card">
                    <div class="book-cover">
                        <img src="gambar/<?= $row['gambar']; ?>" alt="<?= $row['judul']; ?>">
                    </div> 
                    
                    <div class="book-info">
                        <h3><?= $row['judul']; ?></h3>
                        <p><?= $row['penulis']; ?></p>
                        <span class="harga harga-text">
                            Rp <?= number_format($row['harga_sewa'], 0, ',', '.'); ?> 
                            <span style="font-size: 0.8rem; color: #ccc5b9; font-weight: normal;">/ sewa</span>
                        </span>
                        
                        <a href="proses_sewa.php?id=<?= $row['id']; ?>" class="btn-sewa">Sewa Buku</a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div> 
    </section>

</body>
</html>