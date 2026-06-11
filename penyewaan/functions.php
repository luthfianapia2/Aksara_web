<?php

require '../koneksi.php';

function query($query)
{
    global $conn;

    $result = mysqli_query($conn, $query);

    $rows = [];

    while($row = mysqli_fetch_assoc($result))
    {
        $rows[] = $row;
    }

    return $rows;
}

function tambah($data)
{
    global $conn;

    $pengguna = htmlspecialchars($data["pengguna"]);
    $buku = htmlspecialchars($data["buku"]);
    $tanggal_pinjam = htmlspecialchars($data["tanggal_pinjam"]);
    $lama_pinjam = htmlspecialchars($data["lama_pinjam"]);

    $batas_kembali = date(
        "Y-m-d",
        strtotime($tanggal_pinjam . " +$lama_pinjam days")
    );

    $status = "Menunggu";

    // Menyebutkan nama kolom spesifik agar ID otomatis terisi Auto Increment dari database
    $query = "INSERT INTO penyewaan 
              (pengguna, buku, tanggal_pinjam, lama_pinjam, batas_kembali, status, denda)
              VALUES 
              ('$pengguna', '$buku', '$tanggal_pinjam', '$lama_pinjam', '$batas_kembali', '$status', '0')";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

function hapus($id)
{
    global $conn;

    mysqli_query(
        $conn,
        "DELETE FROM penyewaan WHERE id = $id"
    );

    return mysqli_affected_rows($conn);
}

function ubah($data)
{
    global $conn;

    $id = $data["id"];

    $pengguna = htmlspecialchars($data["pengguna"]);
    $buku = htmlspecialchars($data["buku"]);
    $tanggal_pinjam = htmlspecialchars($data["tanggal_pinjam"]);
    $lama_pinjam = htmlspecialchars($data["lama_pinjam"]);
    $status = htmlspecialchars($data["status"]);

    $batas_kembali = date(
        "Y-m-d",
        strtotime($tanggal_pinjam . " +$lama_pinjam days")
    );

    $query = "UPDATE penyewaan SET
                pengguna = '$pengguna',
                buku = '$buku',
                tanggal_pinjam = '$tanggal_pinjam',
                lama_pinjam = '$lama_pinjam',
                batas_kembali = '$batas_kembali',
                status = '$status'
              WHERE id = $id";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

function konfirmasi($id)
{
    global $conn;

    mysqli_query(
        $conn,
        "UPDATE penyewaan SET status='Dipinjam' WHERE id=$id"
    );

    return mysqli_affected_rows($conn);
}

function selesai($id)
{
    global $conn;

    $data = query("SELECT * FROM penyewaan WHERE id = $id")[0];

    $tanggal_kembali = date("Y-m-d");

    $terlambat = (strtotime($tanggal_kembali) - strtotime($data["batas_kembali"])) / 86400;

    $denda = 0;

    if($terlambat > 0)
    {
        $denda = $terlambat * 2000;
    }

    // Tanda petik pada $denda dibuang agar format INT database aman
    mysqli_query($conn,"
        UPDATE penyewaan SET
            tanggal_kembali='$tanggal_kembali',
            status='Dikembalikan',
            denda=$denda
        WHERE id=$id
    ");

    return mysqli_affected_rows($conn);
}

?>