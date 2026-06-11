<?php
require 'functions.php';

$id = $_GET["id"];

if (selesai($id) > 0) {
    echo "<script>
            alert('Buku telah berhasil dikembalikan!');
            document.location.href = 'index.php';
          </script>";
} else {
    echo "<script>
            alert('Gagal memproses pengembalian!');
            document.location.href = 'index.php';
          </script>";
}
?>