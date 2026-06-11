<?php
require 'functions.php';

// Menangkap ID dari URL secara spesifik
$id = $_GET["id"];

if (konfirmasi($id) > 0) {
    echo "<script>
            alert('Penyewaan berhasil dikonfirmasi!');
            document.location.href = 'index.php';
          </script>";
} else {
    echo "<script>
            alert('Gagal mengonfirmasi!');
            document.location.href = 'index.php';
          </script>";
}
?>