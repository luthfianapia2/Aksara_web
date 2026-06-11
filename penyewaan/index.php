<?php
session_start();
require 'functions.php';

// ==========================================================================
// LOGIKA EKSKUSI AKSI LANGSUNG (MURNI PHP - ANTI REFRESH BERULANG)
// ==========================================================================

// 1. Jika ada kiriman perintah HAPUS
if (isset($_GET["aksi"]) && $_GET["aksi"] == "hapus") {
    $id_target = intval($_GET["id"]); // Dipaksa jadi angka biar aman
    if ($id_target > 0) {
        hapus($id_target);
        header("Location: index.php");
        exit;
    }
}

// 2. Jika ada kiriman perintah KONFIRMASI
if (isset($_GET["aksi"]) && $_GET["aksi"] == "konfirmasi") {
    $id_target = intval($_GET["id"]);
    if ($id_target > 0) {
        konfirmasi($id_target);
        header("Location: index.php");
        exit;
    }
}

// 3. Jika ada kiriman perintah SELESAI
if (isset($_GET["aksi"]) && $_GET["aksi"] == "selesai") {
    $id_target = intval($_GET["id"]);
    if ($id_target > 0) {
        selesai($id_target);
        header("Location: index.php");
        exit;
    }
}

// Ambil data untuk tabel
$sewa = query("SELECT * FROM penyewaan");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Penyewaan</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="dashboard">
    <div class="sidebar">
        <div class="brand">
            <div class="brand-logo">📚</div>
            <h2>AKSARA</h2>
            <span>Library System</span>
        </div>
        <div class="sb-lbl">Menu</div>
        <a href="../admin.php">🏠 Dashboard</a>
        <a href="../buku/index.php">📖 Data Buku</a>
        <a href="index.php" class="active">📝 Penyewaan</a>
        <a href="../users/logout.php">🚪 Logout</a>
    </div>

    <div class="content">
        <div class="page-header">
            <div>
                <h1>Data Penyewaan</h1>
                <p>Kelola seluruh transaksi penyewaan buku</p>
            </div>
            <a href="tambah.php" class="btn-add">+ Tambah Penyewaan</a>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Pengguna</th>
                        <th>Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Status</th>
                        <th>Denda</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $nomor = 1; ?>
                    <?php foreach($sewa as $row) : ?>
                    <tr>
                        <td><?= $nomor++; ?></td>
                        <td><?= $row["pengguna"]; ?></td>
                        <td><?= $row["buku"]; ?></td>
                        <td><?= $row["tanggal_pinjam"]; ?></td>
                        <td>
                            <?php if($row["status"] == "Dipinjam") : ?>
                                <span class="badge badge-warning">Dipinjam</span>
                            <?php elseif($row["status"] == "Dikembalikan" || $row["status"] == "Selesai") : ?>
                                <span class="badge badge-success">Selesai</span>
                            <?php else : ?>
                                <span class="badge badge-danger">Menunggu</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            Rp <?= number_format($row["denda"], 0, ',', '.'); ?>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <?php if($row["status"] == "Menunggu") : ?>
                                    <a href="index.php?aksi=konfirmasi&id=<?= $row['id']; ?>" class="btn-edit">Konfirmasi</a>
                                <?php endif; ?>

                                <?php if($row["status"] == "Dipinjam") : ?>
                                    <a href="index.php?aksi=selesai&id=<?= $row['id']; ?>" class="btn-edit" style="background-color: #2e7d32;">Selesai</a>
                                <?php endif; ?>

                                <a href="index.php?aksi=hapus&id=<?= $row['id']; ?>" class="btn-delete" onclick="return confirm('Yakin ingin menghapus data ini?');">Hapus</a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>