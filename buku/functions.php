<?php

require '../koneksi.php';

// ambil data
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

// upload gambar
function upload()
{
    $namaFile = $_FILES['gambar']['name'];
    $tmpName = $_FILES['gambar']['tmp_name'];

    if($namaFile == '')
    {
        return false;
    }

    move_uploaded_file(
        $tmpName,
        '../gambar/' . $namaFile
    );

    return $namaFile;
}

// tambah buku
function tambah($data)
{
    global $conn;

    $judul = htmlspecialchars($data['judul']);
    $penulis = htmlspecialchars($data['penulis']);
    $penerbit = htmlspecialchars($data['penerbit']);
    $tahun_terbit = htmlspecialchars($data['tahun_terbit']);
    $kategori = htmlspecialchars($data['kategori']);
    $stok = htmlspecialchars($data['stok']);
    $harga_sewa = htmlspecialchars($data['harga_sewa']);

    $gambar = upload();

    $query = "INSERT INTO buku
    VALUES(
    '',
    '$judul',
    '$penulis',
    '$penerbit',
    '$tahun_terbit',
    '$kategori',
    '$stok',
    '$harga_sewa',
    '$gambar'
    )";

    mysqli_query($conn,$query);

    return mysqli_affected_rows($conn);
}

// hapus buku
function hapus($id)
{
    global $conn;

    mysqli_query(
        $conn,
        "DELETE FROM buku WHERE id = $id"
    );

    return mysqli_affected_rows($conn);
}

// ubah buku
function ubah($data)
{
    global $conn;

    $id = $data['id'];

    $judul = htmlspecialchars($data['judul']);
    $penulis = htmlspecialchars($data['penulis']);
    $penerbit = htmlspecialchars($data['penerbit']);
    $tahun_terbit = htmlspecialchars($data['tahun_terbit']);
    $kategori = htmlspecialchars($data['kategori']);
    $stok = htmlspecialchars($data['stok']);
    $harga_sewa = htmlspecialchars($data['harga_sewa']);

    $gambarLama = $data['gambarLama'];

    if($_FILES['gambar']['error'] === 4)
    {
        $gambar = $gambarLama;
    }
    else
    {
        $gambar = upload();
    }

    $query = "UPDATE buku SET

    judul = '$judul',
    penulis = '$penulis',
    penerbit = '$penerbit',
    tahun_terbit = '$tahun_terbit',
    kategori = '$kategori',
    stok = '$stok',
    harga_sewa = '$harga_sewa',
    gambar = '$gambar'

    WHERE id = $id
    ";

    mysqli_query($conn,$query);

    return mysqli_affected_rows($conn);
}

?>