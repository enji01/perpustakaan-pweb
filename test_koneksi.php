<?php
// Menguji koneksi ke database db_perpustakaan
require_once "koneksi.php";

echo "Koneksi ke database db_perpustakaan berhasil!";
mysqli_close($koneksi);
