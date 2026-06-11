<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "aksara"
);

if(!$conn) {

    die(
        "Koneksi gagal : " .
        mysqli_connect_error()
    );
}

?>