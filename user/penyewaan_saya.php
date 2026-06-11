<?php
session_start();

if(!isset($_SESSION["login"])) {
    header("Location: ../users/loginuser.php");
    exit;
}

require '../penyewaan/functions.php';

// Catatan: Nanti kalau mau tiap user cuma liat sewaannya sendiri, 
// query-nya tinggal diganti pake WHERE id_user = $_SESSION['id_user'] yaa!
$sewa = query("SELECT * FROM penyewaan");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Penyewaan Saya</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="navbar-user">
    <div>
        <h1>📚 AKSARA</h1>
        <p>Status Penyewaan Buku Kamu</p>
    </div>
    <div class="nav-links">
        <a href="user.php" class="btn-daftar">Daftar Buku</a>
        <a href="../users/logout.php" class="btn-logout">Logout</a>
    </div>
</div>

<div class="container-rentals">
    <h2 class="judul-user">Penyewaan Saya</h2>

    <table class="table-rentals">
        <thead>
            <tr>
                <th>No</th>
                <th>Buku</th>
                <th>Tanggal Pinjam</th>
                <th>Status</th>
                <th>Denda</th>
                <th>Aksi</th> </tr>
        </thead>
        <tbody>
            <?php $no = 1; ?>
            <?php foreach($sewa as $row) : ?>
            <tr>
                <td><?= $no++; ?></td>
                <td class="book-title-cell"><strong><?= $row["buku"]; ?></strong></td>
                <td><?= $row["tanggal_pinjam"]; ?></td>
                <td>
                    <?php
                    if($row["status"] == "Menunggu"){
                        echo "<span class='badge status-menunggu'>Menunggu</span>";
                    }
                    elseif($row["status"] == "Dipinjam"){
                        echo "<span class='badge status-dipinjam'>Dipinjam</span>";
                    }
                    else{
                        echo "<span class='badge status-selesai'>Selesai</span>";
                    }
                    ?>
                </td>
                <td class="denda-cell">
                    Rp <?= number_format($row["denda"], 0, ',', '.'); ?>
                </td>
                <td>
                    <?php if($row["status"] == "Dipinjam") : ?>
                        <a href="baca.php?buku=<?= urlencode($row["buku"]); ?>" class="btn-baca">Mulai Baca 📖</a>
                    <?php else : ?>
                        <span class="text-locked">-</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>