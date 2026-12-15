<?php
$koneksi = mysqli_connect("localhost", "root", "", "db_smkm3_rpl");


if (!$koneksi) {
    die("Koneksi Database Gagal: " . mysqli_connect_error());
}
?>